<?php

namespace App\Http\Controllers;

use App\Models\Pme;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'pme' => redirect()->route('dashboard.pme'),
                default => redirect()->route('dashboard.client'),
            };
        }

        $pmeCount = Pme::whereHas('user', fn ($q) => $q->where('status', 'active'))->count();

        $recentServices = Service::with('pme')
            ->whereHas('pme.user', fn ($q) => $q->where('status', 'active'))
            ->latest()
            ->take(6)
            ->get();

        $pmesForMap = Pme::whereHas('user', fn ($q) => $q->where('status', 'active'))
            ->whereNotNull('lat')->whereNotNull('lng')
            ->get()
            ->map(fn ($pme) => [
                'lat' => $pme->lat,
                'lng' => $pme->lng,
                'name' => $pme->company_name,
                'url' => route('pme.show', $pme),
            ]);

        return view('home', compact('pmeCount', 'recentServices', 'pmesForMap'));
    }

    /**
     * Moteur de recherche avec filtres : mot-clé, note minimale, région, disponibilité et géolocalisation à proximité (GPS).
     */
    public function search(Request $request)
    {
        $search = $request->query('q');
        $minRating = (int) $request->query('min_rating', 0);
        $region = $request->query('region');
        $sector = $request->query('sector');
        $availableOnly = $request->boolean('available_only');
        $nearMe = $request->boolean('near_me');
        $userLat = $request->filled('lat') ? (float) $request->query('lat') : null;
        $userLng = $request->filled('lng') ? (float) $request->query('lng') : null;
        $radius = $request->filled('radius') ? (float) $request->query('radius') : null;

        $query = Pme::with(['user', 'services', 'reviews'])
            ->whereHas('user', fn ($q) => $q->where('status', 'active'));

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('sector', 'like', "%{$search}%")
                  ->orWhereHas('services', function ($sq) use ($search) {
                      $sq->where('title', 'like', "%{$search}%")
                         ->orWhere('description', 'like', "%{$search}%");
                  });
            });
        }

        if ($region) {
            $query->where('region', $region);
        }

        if ($sector) {
            $query->where('sector', $sector);
        }

        if ($availableOnly) {
            $query->whereHas('services', fn ($q) => $q->where('availability', 'available'));
        }

        $pmes = $query->get()->filter(function ($pme) use ($minRating) {
            return $pme->averageRating() >= $minRating;
        });

        // Calcul des distances si coordonnées fournies
        if ($userLat !== null && $userLng !== null) {
            $pmes = $pmes->map(function ($pme) use ($userLat, $userLng) {
                if ($pme->lat && $pme->lng) {
                    $distance = $this->calculateHaversineDistance($userLat, $userLng, $pme->lat, $pme->lng);
                    $pme->distance_raw = $distance;
                    $pme->distance_formatted = $distance < 1 
                        ? round($distance * 1000) . ' m' 
                        : number_format($distance, 1, ',', ' ') . ' km';
                } else {
                    $pme->distance_raw = 999999;
                    $pme->distance_formatted = null;
                }
                return $pme;
            });

            // Filtrage par rayon si demandé
            if ($radius && $radius > 0) {
                $pmes = $pmes->filter(fn ($pme) => $pme->distance_raw <= $radius);
            }

            // Tri par proximité
            $pmes = $pmes->sortBy('distance_raw')->values();
        }

        $pmesForMap = $pmes->map(fn ($pme) => [
            'lat' => $pme->lat,
            'lng' => $pme->lng,
            'name' => $pme->company_name,
            'sector' => $pme->sector,
            'distance' => $pme->distance_formatted ?? null,
            'url' => route('pme.show', $pme),
        ])->values();

        return view('recherche', compact(
            'pmes',
            'pmesForMap',
            'search',
            'minRating',
            'region',
            'sector',
            'availableOnly',
            'nearMe',
            'userLat',
            'userLng',
            'radius'
        ));
    }

    /**
     * Calcule la distance orthodromique entre deux points GPS (en km).
     */
    private function calculateHaversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371; // Rayon moyen de la Terre en km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
