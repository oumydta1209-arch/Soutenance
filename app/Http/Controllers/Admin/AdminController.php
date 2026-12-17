<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pme;
use App\Models\ProfileView;
use App\Models\Report;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Vue d'ensemble : statistiques globales et avancées de la plateforme modélisées par des courbes.
     */
    public function dashboard()
    {
        $totalPmes = User::where('role', 'pme')->count();
        $totalClients = User::where('role', 'client')->count();
        $pendingCount = User::where('status', 'pending')->count();
        $reviewsCount = Review::count();
        $pendingReportsCount = Report::where('status', 'pending')->count();
        $servicesCount = Service::count();
        $serviceRequestsCount = ServiceRequest::count();
        $totalVisits = ProfileView::count() + Visit::count();
        $globalConversionRate = $totalVisits > 0 ? round(($serviceRequestsCount / $totalVisits) * 100, 1) : 0;

        // Évolution mensuelle sur 6 mois pour les diagrammes en courbe
        $monthsLabels = [];
        $monthlyPmes = [];
        $monthlyClients = [];
        $monthlyRequests = [];
        $monthlyVisits = [];
        $monthlyCompleted = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthLabel = ucfirst($date->translatedFormat('M Y'));
            $monthsLabels[] = $monthLabel;

            // Inscriptions PME
            $monthlyPmes[] = User::where('role', 'pme')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            // Inscriptions Clients
            $monthlyClients[] = User::where('role', 'client')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            // Demandes de services
            $monthlyRequests[] = ServiceRequest::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            // Demandes terminées
            $monthlyCompleted[] = ServiceRequest::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            // Consultations / Vues de profil
            $v1 = ProfileView::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $v2 = Visit::whereYear('visited_at', $date->year)
                ->whereMonth('visited_at', $date->month)
                ->count();
            $monthlyVisits[] = $v1 + $v2;
        }

        // Répartition par statut des demandes
        $requestsByStatus = [
            'pending' => ServiceRequest::where('status', 'pending')->count(),
            'accepted' => ServiceRequest::where('status', 'accepted')->count(),
            'in_progress' => ServiceRequest::where('status', 'in_progress')->count(),
            'completed' => ServiceRequest::where('status', 'completed')->count(),
            'refused' => ServiceRequest::where('status', 'refused')->count(),
        ];

        // Répartition par région
        $topRegions = Pme::select('region', DB::raw('count(*) as total'))
            ->groupBy('region')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        // Répartition par secteur
        $topSectors = Pme::select('sector', DB::raw('count(*) as total'))
            ->groupBy('sector')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $recentUsers = User::where('role', '!=', 'admin')->latest()->take(6)->get();
        $recentRequests = ServiceRequest::with(['user', 'pme', 'service'])->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalPmes', 'totalClients', 'pendingCount', 'reviewsCount',
            'pendingReportsCount', 'servicesCount', 'serviceRequestsCount',
            'totalVisits', 'globalConversionRate',
            'monthsLabels', 'monthlyPmes', 'monthlyClients', 'monthlyRequests', 'monthlyVisits', 'monthlyCompleted',
            'requestsByStatus', 'topRegions', 'topSectors', 'recentUsers', 'recentRequests'
        ));
    }

    /**
     * Gestion des comptes PME (validation, suspension).
     */
    public function pmes()
    {
        $users = User::where('role', 'pme')
            ->orderByRaw("FIELD(status, 'pending', 'active', 'suspended')")
            ->with('pme')
            ->paginate(20);

        return view('admin.pmes', compact('users'));
    }

    /**
     * Gestion des comptes clients.
     */
    public function clients()
    {
        $users = User::where('role', 'client')->latest()->paginate(20);

        return view('admin.clients', compact('users'));
    }

    public function approve(User $user)
    {
        $user->update(['status' => 'active', 'admin_note' => null]);

        return back()->with('success', "Le compte de {$user->name} a été validé.");
    }

    /**
     * Refuse l'inscription d'une PME en attente avec motif.
     */
    public function reject(Request $request, User $user)
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $user->update(['status' => 'suspended', 'admin_note' => $request->reason]);

        return back()->with('success', "L'inscription de {$user->name} a été refusée.");
    }

    public function suspend(User $user)
    {
        $user->update(['status' => 'suspended']);

        return back()->with('success', "Le compte de {$user->name} a été suspendu.");
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'Compte supprimé.');
    }

    /**
     * Modération centralisée des services publiés.
     */
    public function services(Request $request)
    {
        $query = Service::with(['pme.user']);

        if ($request->filled('q')) {
            $q = $request->query('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('title', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%")
                   ->orWhereHas('pme', function ($pq) use ($q) {
                       $pq->where('company_name', 'like', "%{$q}%");
                   });
            });
        }

        if ($request->filled('sector')) {
            $query->whereHas('pme', function ($pq) use ($request) {
                $pq->where('sector', $request->query('sector'));
            });
        }

        if ($request->filled('availability')) {
            $query->where('availability', $request->query('availability'));
        }

        $services = $query->latest()->paginate(20);

        $counts = [
            'total' => Service::count(),
            'available' => Service::where('availability', 'available')->count(),
            'on_appointment' => Service::where('availability', 'on_appointment')->count(),
            'unavailable' => Service::where('availability', 'unavailable')->count(),
        ];

        return view('admin.services', compact('services', 'counts'));
    }

    public function deleteService(Service $service)
    {
        $service->delete();

        return back()->with('success', 'Le service a été supprimé par la modération.');
    }

    public function toggleServiceAvailability(Request $request, Service $service)
    {
        $data = $request->validate([
            'availability' => ['required', 'in:available,on_appointment,unavailable'],
        ]);

        $service->update(['availability' => $data['availability']]);

        return back()->with('success', 'Disponibilité du service mise à jour.');
    }

    /**
     * Modération avancée des avis reçus.
     */
    public function reviews(Request $request)
    {
        $query = Review::with(['client', 'pme']);

        if ($request->filled('rating')) {
            $query->where('rating', $request->integer('rating'));
        }

        if ($request->filled('q')) {
            $q = $request->query('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('comment', 'like', "%{$q}%")
                   ->orWhereHas('client', function ($cq) use ($q) {
                       $cq->where('name', 'like', "%{$q}%");
                   })
                   ->orWhereHas('pme', function ($pq) use ($q) {
                       $pq->where('company_name', 'like', "%{$q}%");
                   });
            });
        }

        if ($request->filled('replied')) {
            if ($request->query('replied') === 'yes') {
                $query->whereNotNull('reply');
            } elseif ($request->query('replied') === 'no') {
                $query->whereNull('reply');
            }
        }

        $reviews = $query->latest()->paginate(20);

        return view('admin.reviews', compact('reviews'));
    }

    public function deleteReview(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Avis supprimé par la modération.');
    }

    /**
     * Gestion des signalements et modération.
     */
    public function reports(Request $request)
    {
        $status = $request->query('status');
        $type = $request->query('type');

        $query = Report::with(['reporter', 'reportable', 'resolvedBy']);

        if ($status && in_array($status, ['pending', 'in_progress', 'resolved', 'dismissed'])) {
            $query->where('status', $status);
        }

        if ($type) {
            $typeClass = match ($type) {
                'pme' => Pme::class,
                'service' => Service::class,
                'review' => Review::class,
                default => null,
            };
            if ($typeClass) {
                $query->where('reportable_type', $typeClass);
            }
        }

        $reports = $query->latest()->paginate(20);

        $counts = [
            'all' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'in_progress' => Report::where('status', 'in_progress')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
        ];

        return view('admin.reports', compact('reports', 'status', 'type', 'counts'));
    }

    public function updateReportStatus(Request $request, Report $report)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,resolved,dismissed'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $updateData = [
            'status' => $data['status'],
            'admin_notes' => $data['admin_notes'] ?? $report->admin_notes,
        ];

        if (in_array($data['status'], ['resolved', 'dismissed'])) {
            $updateData['resolved_by'] = Auth::id();
            $updateData['resolved_at'] = now();
        }

        $report->update($updateData);

        return back()->with('success', 'Statut du signalement mis à jour.');
    }

    public function deleteReportedContent(Report $report)
    {
        if ($report->reportable) {
            if ($report->reportable instanceof Pme) {
                $report->reportable->user->update(['status' => 'suspended', 'admin_note' => 'Compte suspendu suite à un signalement validé par la modération.']);
            } else {
                $report->reportable->delete();
            }
        }

        $report->update([
            'status' => 'resolved',
            'admin_notes' => 'Contenu supprimé / désactivé par l’administrateur.',
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Le contenu signalé a été traité et supprimé/désactivé.');
    }

    public function suspendReportedUser(Report $report)
    {
        $userToSuspend = null;

        if ($report->reportable instanceof Pme) {
            $userToSuspend = $report->reportable->user;
        } elseif ($report->reportable instanceof Service) {
            $userToSuspend = $report->reportable->pme->user;
        } elseif ($report->reportable instanceof Review) {
            $userToSuspend = $report->reportable->client;
        }

        if ($userToSuspend) {
            $userToSuspend->update([
                'status' => 'suspended',
                'admin_note' => 'Compte suspendu pour infraction aux règles (signalement validé).',
            ]);
        }

        $report->update([
            'status' => 'resolved',
            'admin_notes' => 'Compte de l’auteur suspendu par l’administrateur.',
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Le compte associé au contenu a été suspendu.');
    }

    public function markNotificationsRead()
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();

        return back();
    }
}
