<?php

namespace App\Http\Controllers;

use App\Models\Pme;
use App\Models\ProfileView;
use App\Models\ServiceRequest;
use App\Models\Visit;
use App\Support\SectorTemplates;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PmeController extends Controller
{
    /**
     * Affiche le profil public d'une PME (services, avis, favoris).
     * Enregistre la consultation si l'utilisateur connecté est un client,
     * et enregistre la vue dans profile_views pour les statistiques.
     */
    public function show(Pme $pme)
    {
        $pme->load(['services', 'reviews.client']);
        $extraFields = SectorTemplates::fieldsForSector($pme->sector);

        $isFavorite = false;
        if (Auth::check() && Auth::user()->role === 'client') {
            $isFavorite = $pme->favoritedBy()->where('client_id', Auth::id())->exists();

            // Enregistrer/mettre à jour la consultation (une seule ligne par PME grâce à la contrainte unique)
            Visit::updateOrCreate(
                ['client_id' => Auth::id(), 'pme_id' => $pme->id],
                ['visited_at' => now()]
            );
        }

        // Enregistrer la vue statistique
        ProfileView::create([
            'pme_id' => $pme->id,
            'user_id' => Auth::id(),
            'ip_address' => request()->ip(),
        ]);

        return view('pme.show', compact('pme', 'isFavorite', 'extraFields'));
    }

    /**
     * Tableau de bord PME : vue d'ensemble avec statistiques complètes.
     */
    public function dashboard()
    {
        $pme = Auth::user()->pme;
        $pme->load(['services', 'reviews.client', 'serviceRequests.user', 'serviceRequests.service']);

        // --- Statistiques de base ---
        $visitsCount = $pme->profileViews()->count() + $pme->visits()->count();
        $thisMonthVisits = $pme->profileViews()->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $allVisitors = $pme->visits()->with('client')->latest('visited_at')->get();
        $allProfileViews = $pme->profileViews()->with('user')->latest()->take(50)->get();
        $uniqueClientsCount = $pme->visits()->distinct('client_id')->count('client_id');
        $recentVisitors = $allVisitors->take(5);

        // --- Statistiques des demandes de service ---
        $totalRequests = $pme->serviceRequests()->count();
        $pendingRequests = $pme->serviceRequests()->where('status', 'pending')->count();
        $acceptedRequests = $pme->serviceRequests()->where('status', 'accepted')->count();
        $inProgressRequests = $pme->serviceRequests()->where('status', 'in_progress')->count();
        $completedRequests = $pme->serviceRequests()->where('status', 'completed')->count();
        $refusedRequests = $pme->serviceRequests()->where('status', 'refused')->count();

        $resolvedCount = $acceptedRequests + $inProgressRequests + $completedRequests;
        $acceptanceRate = $totalRequests > 0 ? round(($resolvedCount / $totalRequests) * 100) : 0;

        $recentRequests = $pme->serviceRequests()->with(['user', 'service'])->latest()->take(5)->get();

        // --- Distribution des notes (Avis) ---
        $ratingDistribution = [
            5 => $pme->reviews()->where('rating', 5)->count(),
            4 => $pme->reviews()->where('rating', 4)->count(),
            3 => $pme->reviews()->where('rating', 3)->count(),
            2 => $pme->reviews()->where('rating', 2)->count(),
            1 => $pme->reviews()->where('rating', 1)->count(),
        ];

        // --- Évolution mensuelle (6 derniers mois) ---
        $monthsLabels = [];
        $monthlyVisits = [];
        $monthlyRequests = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->translatedFormat('M');
            $monthsLabels[] = ucfirst($monthName);

            $visitsInMonth = $pme->profileViews()
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            // On ajoute également les visites de la table visits
            $visitsInMonth += $pme->visits()
                ->whereYear('visited_at', $date->year)
                ->whereMonth('visited_at', $date->month)
                ->count();

            $monthlyVisits[] = $visitsInMonth;

            $requestsInMonth = $pme->serviceRequests()
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $monthlyRequests[] = $requestsInMonth;
        }

        // --- Top Services les plus demandés ---
        $topServices = $pme->services()
            ->withCount('serviceRequests')
            ->orderByDesc('service_requests_count')
            ->take(4)
            ->get();

        $stats = [
            'visitsCount' => $visitsCount,
            'thisMonthVisits' => $thisMonthVisits,
            'totalRequests' => $totalRequests,
            'pendingRequests' => $pendingRequests,
            'acceptedRequests' => $acceptedRequests,
            'inProgressRequests' => $inProgressRequests,
            'completedRequests' => $completedRequests,
            'refusedRequests' => $refusedRequests,
            'acceptanceRate' => $acceptanceRate,
            'conversionRate' => round(($totalRequests / max($visitsCount, 1)) * 100, 1),
            'ratingDistribution' => $ratingDistribution,
            'monthsLabels' => $monthsLabels,
            'monthlyVisits' => $monthlyVisits,
            'monthlyRequests' => $monthlyRequests,
        ];

        return view('dashboard.pme.index', compact('pme', 'stats', 'recentVisitors', 'allVisitors', 'allProfileViews', 'uniqueClientsCount', 'recentRequests', 'topServices'));
    }

    /**
     * Page "Mon Profil" du tableau de bord PME.
     */
    public function profilePage()
    {
        $pme = Auth::user()->pme;

        return view('dashboard.pme.profile', compact('pme'));
    }

    /**
     * Page d'édition du profil PME (mode dédié).
     */
    public function editProfile()
    {
        $pme = Auth::user()->pme;

        return view('dashboard.pme.profile', compact('pme'))->with('editing', true);
    }

    /**
     * Page d'édition des horaires d'ouverture.
     */
    public function editOpeningHours()
    {
        $pme = Auth::user()->pme;

        return view('dashboard.pme.edit-opening-hours', compact('pme'));
    }

    /**
     * Supprime une image de la galerie (par index dans le tableau).
     */
    public function removeGalleryImage(Request $request)
    {
        $request->validate(['index' => ['required', 'integer', 'min:0']]);

        $pme = Auth::user()->pme;
        $gallery = is_array($pme->gallery) ? $pme->gallery : [];

        if (isset($gallery[$request->integer('index')])) {
            unset($gallery[$request->integer('index')]);
            $pme->update(['gallery' => array_values($gallery)]);
        }

        return back()->with('success', 'Photo supprimée.');
    }

    /**
     * Page "Mes Services" du tableau de bord PME.
     */
    public function servicesPage()
    {
        $pme = Auth::user()->pme;
        $pme->load('services');
        $extraFields = SectorTemplates::fieldsForSector($pme->sector);

        return view('dashboard.pme.services', compact('pme', 'extraFields'));
    }

    /**
     * Page "Avis Reçus" du tableau de bord PME.
     */
    public function reviewsPage()
    {
        $pme = Auth::user()->pme;
        $pme->load('reviews.client');

        return view('dashboard.pme.reviews', compact('pme'));
    }

    /**
     * Page "Galerie de l'entreprise" du tableau de bord PME.
     */
    public function editGallery()
    {
        $pme = Auth::user()->pme;

        return view('dashboard.pme.edit-gallery', compact('pme'));
    }

    /**
     * Page "Réseaux sociaux" du tableau de bord PME.
     */
    public function editSocialLinks()
    {
        $pme = Auth::user()->pme;

        return view('dashboard.pme.edit-social-links', compact('pme'));
    }

    /**
     * Mise à jour du profil PME depuis le tableau de bord.
     */
    public function updateProfile(Request $request)
    {
        $pme = Auth::user()->pme;

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'sector' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'ninea' => ['nullable', 'digits:9', Rule::unique('pmes', 'ninea')->ignore($pme->id)],
            'whatsapp' => ['nullable', 'string'],
            'website' => ['nullable', 'url'],
            'facebook' => ['nullable', 'url'],
            'instagram' => ['nullable', 'url'],
            'tiktok' => ['nullable', 'url'],
            'linkedin' => ['nullable', 'url'],
            'x' => ['nullable', 'url'],
            'opening_hours' => ['nullable'],
            'opening_hours_open' => ['nullable', 'array'],
            'opening_hours_open.*' => ['nullable', 'boolean'],
            'opening_hours.*' => ['nullable', 'string'],
            'closed' => ['nullable', 'array'],
            'open_time' => ['nullable', 'array'],
            'close_time' => ['nullable', 'array'],
            'gallery' => ['nullable'],
            'gallery_images' => ['nullable', 'array'],
            'new_gallery_url' => ['nullable', 'url'],
            'new_gallery_image' => ['nullable', 'image', 'max:5120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'intervention_zone' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'logo_file' => ['nullable', 'image', 'max:5120'],
            'logo_url' => ['nullable', 'string'],
            'cover_file' => ['nullable', 'image', 'max:5120'],
            'cover_url' => ['nullable', 'string'],
        ]);

        // Handle logo / avatar de profil PME (fichier, URL longue ou base64)
        if ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store('pme/logos', 'public');
            $data['logo'] = asset('storage/' . $path);
            Auth::user()->update(['avatar' => $data['logo']]);
        } elseif ($request->filled('logo_url')) {
            $logoInput = trim($request->input('logo_url'));
            if (preg_match('/^data:image\/(\w+);base64,/', $logoInput, $type)) {
                $dataImg = substr($logoInput, strpos($logoInput, ',') + 1);
                $dataImg = base64_decode($dataImg);
                $fileName = 'pme/logos/logo_' . uniqid() . '.' . strtolower($type[1]);
                \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $dataImg);
                $data['logo'] = asset('storage/' . $fileName);
            } else {
                $data['logo'] = $logoInput;
            }
            Auth::user()->update(['avatar' => $data['logo']]);
        }

        // Handle bannière / image de couverture (fichier, URL longue ou base64)
        if ($request->hasFile('cover_file')) {
            $path = $request->file('cover_file')->store('pme/covers', 'public');
            $data['cover_image'] = asset('storage/' . $path);
        } elseif ($request->filled('cover_url')) {
            $coverInput = trim($request->input('cover_url'));
            if (preg_match('/^data:image\/(\w+);base64,/', $coverInput, $type)) {
                $dataImg = substr($coverInput, strpos($coverInput, ',') + 1);
                $dataImg = base64_decode($dataImg);
                $fileName = 'pme/covers/cover_' . uniqid() . '.' . strtolower($type[1]);
                \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $dataImg);
                $data['cover_image'] = asset('storage/' . $fileName);
            } else {
                $data['cover_image'] = $coverInput;
            }
        }

        // Handle gallery: URLs (array ou chaîne séparée par des virgules) + fichiers uploadés
        $galleryInput = $request->input('gallery');
        $galleryImages = $request->file('gallery_images');
        $gallery = is_array($pme->gallery) ? $pme->gallery : [];

        if ($request->has('gallery')) {
            $gallery = [];
            if (is_array($galleryInput)) {
                $gallery = array_values(array_filter(array_map('trim', $galleryInput)));
            } elseif (is_string($galleryInput) && trim($galleryInput) !== '') {
                $gallery = array_values(array_filter(array_map('trim', explode(',', $galleryInput))));
            }
        }

        if ($galleryImages && is_array($galleryImages)) {
            foreach ($galleryImages as $image) {
                if ($image->isValid()) {
                    $path = $image->store('pme/gallery', 'public');
                    $gallery[] = asset('storage/' . $path);
                }
            }
        }

        // Modale "Ajouter une photo" : ajoute une seule image (URL ou fichier ou base64) à la galerie existante
        if ($request->filled('new_gallery_url')) {
            $newUrl = trim($request->input('new_gallery_url'));
            if (preg_match('/^data:image\/(\w+);base64,/', $newUrl, $type)) {
                $dataImg = substr($newUrl, strpos($newUrl, ',') + 1);
                $dataImg = base64_decode($dataImg);
                $fileName = 'pme/gallery/gal_' . uniqid() . '.' . strtolower($type[1]);
                \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $dataImg);
                $gallery[] = asset('storage/' . $fileName);
            } else {
                $gallery[] = $newUrl;
            }
        } elseif ($request->hasFile('new_gallery_image')) {
            $newImage = $request->file('new_gallery_image');
            if ($newImage->isValid()) {
                $path = $newImage->store('pme/gallery', 'public');
                $gallery[] = asset('storage/' . $path);
            }
        }

        // Nettoyage final de toutes les URLs de galerie (extraction Bing/Google et suppression des doublons/vides)
        $cleanGallery = [];
        foreach ($gallery as $item) {
            if (!is_string($item) || empty(trim($item))) continue;
            $item = trim($item);
            if (str_contains($item, 'mediaurl=') || str_contains($item, 'imgurl=')) {
                $parsed = parse_url($item);
                if (!empty($parsed['query'])) {
                    parse_str($parsed['query'], $queryParams);
                    if (!empty($queryParams['mediaurl'])) {
                        $item = $queryParams['mediaurl'];
                    } elseif (!empty($queryParams['imgurl'])) {
                        $item = $queryParams['imgurl'];
                    }
                }
            }
            $cleanGallery[] = $item;
        }

        $data['gallery'] = array_values(array_unique($cleanGallery));

        // Handle opening hours with open/closed state
        // On ne reconstruit les horaires que si le formulaire soumis en contient
        // (sinon on garde les horaires déjà enregistrés, ex: si on modifie juste la galerie ou les réseaux sociaux)
        if ($request->has('closed') || $request->has('open_time')) {
            // Format modale du tableau de bord : case "Fermé" par jour + heures de début/fin
            $closedDays = $request->input('closed', []);
            $openTimes = $request->input('open_time', []);
            $closeTimes = $request->input('close_time', []);
            $openingHours = [];

            foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $day) {
                $isClosed = !empty($closedDays[$day]);
                if ($isClosed) {
                    continue;
                }
                $open = trim($openTimes[$day] ?? '');
                $close = trim($closeTimes[$day] ?? '');
                if ($open !== '' && $close !== '') {
                    $openingHours[$day] = $open . ' - ' . $close;
                }
            }
            $data['opening_hours'] = $openingHours;
        } elseif ($request->has('opening_hours_open') || $request->has('opening_hours')) {
            // Ancien format (page dédiée) : case "Ouvert" par jour + texte libre
            $openingHoursOpen = $request->input('opening_hours_open', []);
            $openingHours = [];

            foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $day) {
                $isOpen = isset($openingHoursOpen[$day]) ? $openingHoursOpen[$day] : false;
                $hours = trim($request->input("opening_hours.$day", ''));

                if ($isOpen && $hours !== '') {
                    $openingHours[$day] = $hours;
                } elseif ($isOpen && $hours === '') {
                    $openingHours[$day] = '08:00 - 18:00';
                }
            }
            $data['opening_hours'] = $openingHours;

            // Handle legacy opening_hours input (single string)
            $legacyHours = $request->input('opening_hours');
            if (!empty($legacyHours) && !is_array($legacyHours)) {
                $data['opening_hours'] = $legacyHours;
            }
        } else {
            $data['opening_hours'] = is_array($pme->opening_hours) ? $pme->opening_hours : [];
        }

        $pme->update($data);

        // On garde le nom de l'entreprise synchronisé avec le "name" du compte utilisateur
        Auth::user()->update(['name' => $data['company_name']]);

        return redirect()->route('pme.profile')->with('success', 'Profil mis à jour avec succès.');
    }
}
