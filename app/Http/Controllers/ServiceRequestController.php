<?php

namespace App\Http\Controllers;

use App\Models\Pme;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Notifications\ServiceRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceRequestController extends Controller
{
    /**
     * Envoie une nouvelle demande de service depuis la page d'une PME.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'pme_id' => ['required', 'exists:pmes,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'address' => ['required', 'string', 'max:255'],
            'requested_date' => ['required', 'date', 'after_or_equal:today'],
            'budget' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $pme = Pme::with('user')->findOrFail($data['pme_id']);

        if ($data['service_id']) {
            $service = Service::findOrFail($data['service_id']);
            if ($service->pme_id !== $pme->id) {
                return back()->with('error', "Le service sélectionné n'appartient pas à cette PME.");
            }
            if ($service->availability === 'unavailable') {
                return back()->with('error', "Ce service est actuellement indisponible temporairement.");
            }
            $data['title'] = $service->title;
        }

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        $serviceRequest = ServiceRequest::create($data);

        // Notifier la PME
        if ($pme->user) {
            $pme->user->notify(new ServiceRequestNotification(
                $serviceRequest,
                "Nouvelle demande de service reçue de la part de " . Auth::user()->name,
                'new_request'
            ));
        }

        return redirect()->route('client.requests')->with('success', 'Votre demande de service a bien été envoyée avec succès.');
    }

    /**
     * Liste des demandes de service pour l'espace Client.
     */
    public function clientIndex(Request $request)
    {
        $statusFilter = $request->query('status');

        $query = Auth::user()->serviceRequests()->with(['pme', 'service']);

        if ($statusFilter && in_array($statusFilter, ['pending', 'accepted', 'in_progress', 'completed', 'refused', 'cancelled'])) {
            $query->where('status', $statusFilter);
        }

        $serviceRequests = $query->latest()->paginate(10);
        $counts = [
            'all' => Auth::user()->serviceRequests()->count(),
            'pending' => Auth::user()->serviceRequests()->where('status', 'pending')->count(),
            'accepted' => Auth::user()->serviceRequests()->where('status', 'accepted')->count(),
            'in_progress' => Auth::user()->serviceRequests()->where('status', 'in_progress')->count(),
            'completed' => Auth::user()->serviceRequests()->where('status', 'completed')->count(),
            'refused' => Auth::user()->serviceRequests()->where('status', 'refused')->count(),
        ];

        return view('dashboard.client.requests', compact('serviceRequests', 'statusFilter', 'counts'));
    }

    /**
     * Liste des demandes de service reçues pour l'espace PME.
     */
    public function pmeIndex(Request $request)
    {
        $pme = Auth::user()->pme;
        $statusFilter = $request->query('status');

        $query = $pme->serviceRequests()->with(['user', 'service']);

        if ($statusFilter && in_array($statusFilter, ['pending', 'accepted', 'in_progress', 'completed', 'refused', 'cancelled'])) {
            $query->where('status', $statusFilter);
        }

        $serviceRequests = $query->latest()->paginate(10);
        $counts = [
            'all' => $pme->serviceRequests()->count(),
            'pending' => $pme->serviceRequests()->where('status', 'pending')->count(),
            'accepted' => $pme->serviceRequests()->where('status', 'accepted')->count(),
            'in_progress' => $pme->serviceRequests()->where('status', 'in_progress')->count(),
            'completed' => $pme->serviceRequests()->where('status', 'completed')->count(),
            'refused' => $pme->serviceRequests()->where('status', 'refused')->count(),
        ];

        return view('dashboard.pme.requests', compact('pme', 'serviceRequests', 'statusFilter', 'counts'));
    }

    /**
     * Mise à jour du statut d'une demande par la PME (Accepter, En cours, Terminer, Refuser).
     */
    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        $pme = Auth::user()->pme;

        if ($serviceRequest->pme_id !== $pme->id) {
            abort(403, "Action non autorisée.");
        }

        $data = $request->validate([
            'status' => ['required', 'in:accepted,in_progress,completed,refused'],
            'pme_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $serviceRequest->update($data);

        // Notifier le client
        $statusLabels = [
            'accepted' => 'acceptée 🔵',
            'in_progress' => 'en cours de traitement 🟠',
            'completed' => 'marquée comme terminée 🟢',
            'refused' => 'refusée 🔴',
        ];

        $serviceRequest->user->notify(new ServiceRequestNotification(
            $serviceRequest,
            "Votre demande de service auprès de {$pme->company_name} est désormais " . ($statusLabels[$data['status']] ?? $data['status']),
            'status_update'
        ));

        return back()->with('success', "Le statut de la demande a été mis à jour.");
    }

    /**
     * Annulation d'une demande par le client.
     */
    public function cancel(ServiceRequest $serviceRequest)
    {
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, "Action non autorisée.");
        }

        if ($serviceRequest->status !== 'pending') {
            return back()->with('error', "Seules les demandes en attente peuvent être annulées.");
        }

        $serviceRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Votre demande a été annulée.');
    }
}

