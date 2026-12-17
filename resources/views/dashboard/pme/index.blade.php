@extends('layouts.dashboard')

@section('title', 'Tableau de bord - SenPME')
@section('page-title', 'Bonjour, ' . $pme->company_name . ' 👋')

@section('sidebar')
    <a class="nav-link active" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
    <a class="nav-link" href="{{ route('pme.requests') }}">
        <i class="fa-solid fa-inbox"></i> Demandes de service
        @if ($stats['pendingRequests'] > 0)
            <span class="badge bg-warning text-dark ms-auto">{{ $stats['pendingRequests'] }}</span>
        @endif
    </a>
    <a class="nav-link" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
    <a class="nav-link" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
@endsection

@push('styles')
<style>
    .card-custom {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #eee;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .bg-primary-light { background: rgba(0, 139, 139, 0.1); color: var(--primary-color); }
    .bg-warning-light  { background: rgba(255, 193, 7, 0.1); color: #b45309; }
    .bg-success-light  { background: rgba(25, 135, 84, 0.1); color: #198754; }
    .bg-info-light     { background: rgba(13, 202, 240, 0.1); color: #0284c7; }

    .stat-icon {
        width: 54px; height: 54px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
    }

    .dash-welcome-banner {
        background: linear-gradient(135deg, var(--primary-color), #00a3a3);
        border: none; color: #fff; border-radius: 12px;
    }

    .bar-chart-container {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        height: 160px;
        gap: 12px;
        padding-top: 20px;
    }

    .bar-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
        justify-content: flex-end;
    }

    .bar-track {
        width: 100%;
        max-width: 38px;
        background: #f1f5f9;
        border-radius: 6px 6px 0 0;
        display: flex;
        align-items: flex-end;
        height: 120px;
        overflow: hidden;
    }

    .bar-fill {
        width: 100%;
        background: linear-gradient(to top, var(--primary-color), #20b2aa);
        border-radius: 6px 6px 0 0;
        transition: height 0.6s ease;
    }

    .bar-fill-requests {
        background: linear-gradient(to top, #f59e0b, #fbbf24);
    }

    .bar-label {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 6px;
        font-weight: 600;
    }

    .gallery-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 0.75rem;
    }

    .gallery-item {
        position: relative;
        border-radius: 10px; overflow: hidden; height: 90px;
        background: #f2f2f2; border: 1px solid #eee;
    }

    .gallery-item img { width: 100%; height: 100%; object-fit: cover; }
    .gallery-item.error { display: none; }

    .gallery-item .remove-btn {
        position: absolute; top: 4px; right: 4px;
        width: 22px; height: 22px; border-radius: 50%;
        background: rgba(220, 53, 69, 0.9); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.7rem; border: none; padding: 0; cursor: pointer;
    }

    .info-row {
        display: flex; justify-content: space-between; padding: 0.35rem 0;
        border-bottom: 1px solid #f2f2f2; font-size: 0.9rem;
    }
    .info-row:last-child { border-bottom: none; }
    .info-row .label { color: #6c757d; font-weight: 500; }
    .info-row .value { color: #1d2736; font-weight: 600; }

    .social-link a { text-decoration: none; font-weight: 500; }
    .modal-content { border-radius: 15px; }
</style>
@endpush

@section('content')
    @if (auth()->user()->status === 'pending')
        <div class="alert alert-warning">
            <i class="fa-solid fa-clock me-2"></i>
            Votre compte est en attente de validation par un administrateur. Votre profil ne sera visible publiquement qu'après validation.
        </div>
    @elseif (auth()->user()->status === 'suspended')
        <div class="alert alert-danger">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            Votre compte a été suspendu par un administrateur.
            @if (auth()->user()->admin_note)
                <br><strong>Motif :</strong> {{ auth()->user()->admin_note }}
            @endif
        </div>
    @endif

    @if ($stats['pendingRequests'] > 0)
        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 shadow-sm border-warning">
            <div>
                <i class="fa-solid fa-bell text-warning me-2 fs-5"></i>
                <strong>Demandes en attente :</strong> Vous avez <strong>{{ $stats['pendingRequests'] }} demande(s) de service</strong> en attente de réponse !
            </div>
            <a href="{{ route('pme.requests') }}" class="btn btn-warning text-dark fw-bold btn-sm">
                <i class="fa-solid fa-inbox me-1"></i> Traiter mes demandes
            </a>
        </div>
    @endif

    {{-- Stats Row (4 Cartes) --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card card-custom p-3 position-relative" style="cursor: pointer;" 
                 data-bs-toggle="modal" data-bs-target="#visitorsModal" 
                 title="Cliquez pour voir qui a consulté votre profil">
                <div class="stat-icon bg-primary-light"><i class="fa-solid fa-eye"></i></div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">Visites du profil</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-primary small opacity-75"></i>
                    </div>
                    <h3 class="mb-0 fw-bold">{{ $stats['visitsCount'] }}</h3>
                    <span class="badge bg-light text-success border small mt-1">+{{ $stats['thisMonthVisits'] }} ce mois</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card card-custom p-3">
                <div class="stat-icon bg-warning-light"><i class="fa-solid fa-star"></i></div>
                <div>
                    <span class="text-muted small d-block mb-1">Note moyenne</span>
                    <h3 class="mb-0 fw-bold">{{ $pme->averageRating() }} <small class="fs-6 text-muted">/ 5</small></h3>
                    <span class="text-muted small">{{ $pme->reviewsCount() }} avis clients</span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('pme.requests') }}" class="stat-link text-decoration-none">
                <div class="stat-card card-custom p-3">
                    <div class="stat-icon bg-info-light"><i class="fa-solid fa-inbox"></i></div>
                    <div>
                        <span class="text-muted small d-block mb-1">Demandes reçues</span>
                        <h3 class="mb-0 fw-bold">{{ $stats['totalRequests'] }}</h3>
                        <span class="badge bg-light text-primary border small mt-1">
                            {{ $stats['acceptanceRate'] }}% acceptées • {{ $stats['conversionRate'] }}% conv.
                        </span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('pme.services') }}" class="stat-link text-decoration-none">
                <div class="stat-card card-custom p-3">
                    <div class="stat-icon bg-success-light"><i class="fa-solid fa-briefcase"></i></div>
                    <div>
                        <span class="text-muted small d-block mb-1">Services publiés</span>
                        <h3 class="mb-0 fw-bold">{{ $pme->services->count() }}</h3>
                        <span class="text-muted small">Secteur {{ $pme->sector }}</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Graphique d'évolution mensuelle & Répartition des demandes --}}
    <div class="row g-4 mb-4">
        {{-- Graphique Évolution mensuelle --}}
        <div class="col-lg-8">
            <div class="card-custom p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-chart-column me-2" style="color: var(--primary-color);"></i>Évolution de votre visibilité (6 derniers mois)</h5>
                    <span class="badge bg-primary-light px-2 py-1 small"><i class="fa-solid fa-arrow-trend-up me-1"></i>Visites & Sollicitations</span>
                </div>
                <p class="text-muted small mb-3">Suivi mensuel des consultations de votre profil PME et des sollicitations de services reçues.</p>

                @php
                    $maxVisits = max(array_merge($stats['monthlyVisits'], [1]));
                @endphp

                <div class="bar-chart-container">
                    @foreach ($stats['monthsLabels'] as $index => $label)
                        @php
                            $vCount = $stats['monthlyVisits'][$index] ?? 0;
                            $rCount = $stats['monthlyRequests'][$index] ?? 0;
                            $heightPercent = round(($vCount / $maxVisits) * 100);
                            $heightPercent = max($heightPercent, 8); // Hauteur mini visible
                        @endphp
                        <div class="bar-col">
                            <div class="small fw-bold text-dark mb-1" style="font-size: 0.7rem;">{{ $vCount }}</div>
                            <div class="bar-track" title="{{ $vCount }} visites, {{ $rCount }} demandes en {{ $label }}">
                                <div class="bar-fill" style="height: {{ $heightPercent }}%;"></div>
                            </div>
                            <span class="bar-label">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center gap-4 mt-3 pt-2 border-top small text-muted">
                    <span><span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background: var(--primary-color);"></span> Visites du profil</span>
                    <span><span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background: #f59e0b;"></span> Demandes de service</span>
                </div>
            </div>
        </div>

        {{-- Répartition des statuts des demandes --}}
        <div class="col-lg-4">
            <div class="card-custom p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-pie-chart me-2 text-warning"></i>Statut des demandes</h5>
                <p class="text-muted small mb-4">Répartition globale de vos {{ $stats['totalRequests'] }} demandes reçues.</p>

                @php
                    $totalR = max($stats['totalRequests'], 1);
                @endphp

                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>🟡 En attente</span>
                        <strong>{{ $stats['pendingRequests'] }} ({{ round(($stats['pendingRequests'] / $totalR) * 100) }}%)</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ ($stats['pendingRequests'] / $totalR) * 100 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>🔵 Acceptées</span>
                        <strong>{{ $stats['acceptedRequests'] }} ({{ round(($stats['acceptedRequests'] / $totalR) * 100) }}%)</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($stats['acceptedRequests'] / $totalR) * 100 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>🟠 En cours</span>
                        <strong>{{ $stats['inProgressRequests'] }} ({{ round(($stats['inProgressRequests'] / $totalR) * 100) }}%)</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ ($stats['inProgressRequests'] / $totalR) * 100 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>🟢 Terminées</span>
                        <strong>{{ $stats['completedRequests'] }} ({{ round(($stats['completedRequests'] / $totalR) * 100) }}%)</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($stats['completedRequests'] / $totalR) * 100 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>🔴 Refusées</span>
                        <strong>{{ $stats['refusedRequests'] }} ({{ round(($stats['refusedRequests'] / $totalR) * 100) }}%)</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ ($stats['refusedRequests'] / $totalR) * 100 }}%"></div>
                    </div>
                </div>

                <a href="{{ route('pme.requests') }}" class="btn btn-outline-primary btn-sm w-100 mt-2">
                    <i class="fa-solid fa-list-check me-1"></i> Gérer toutes les demandes
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Colonne principale --}}
        <div class="col-lg-8">
            {{-- Dernières demandes reçues --}}
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-inbox me-2" style="color: var(--primary-color);"></i>Dernières demandes reçues</h5>
                    <a href="{{ route('pme.requests') }}" class="small fw-bold text-decoration-none">Voir toutes ({{ $stats['totalRequests'] }})</a>
                </div>

                @if ($recentRequests->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fa-regular fa-folder-open fs-2 mb-2" style="color: #dee2e6;"></i>
                        <p class="small mb-0">Aucune demande reçue pour l'instant.</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($recentRequests as $req)
                            @php $badge = $req->statusBadge(); @endphp
                            <div class="list-group-item px-0 py-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="badge bg-{{ $badge['color'] }} small mb-1">
                                            <i class="fa-solid {{ $badge['icon'] }} me-1"></i> {{ $badge['label'] }}
                                        </span>
                                        <h6 class="fw-bold mb-1 text-dark">{{ $req->service ? $req->service->title : ($req->title ?? 'Prestation') }}</h6>
                                        <p class="text-muted small mb-0">
                                            Client : <strong>{{ $req->user->name }}</strong> • Tél : {{ $req->phone }} • Lieu : {{ $req->address }}
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <span class="small text-muted d-block">{{ $req->created_at->diffForHumans() }}</span>
                                        <a href="{{ route('pme.requests') }}" class="btn btn-sm btn-outline-secondary mt-1">Gérer</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Top Services --}}
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-award me-2 text-warning"></i>Services les plus sollicités</h5>
                    <a href="{{ route('pme.services') }}" class="small fw-bold text-decoration-none">Gérer mes services</a>
                </div>

                @if($topServices->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-box-open fs-2 mb-2" style="color: #dee2e6;"></i>
                        <p class="small mb-0">Aucun service publié. <a href="{{ route('pme.services') }}" class="fw-bold text-decoration-none">Ajoutez vos prestations</a></p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($topServices as $service)
                            @php $availBadge = $service->availabilityBadge(); @endphp
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="fw-bold mb-0 text-dark">{{ $service->title }}</h6>
                                        <span class="badge bg-{{ $availBadge['badge'] }} small">
                                            {{ $availBadge['emoji'] }} {{ $availBadge['label'] }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="fw-bold text-primary">
                                            {{ $service->price !== null ? number_format($service->price, 0, ',', ' ') . ' FCFA' : 'Sur devis' }}
                                        </span>
                                        <span class="badge bg-white text-dark border small">
                                            <i class="fa-solid fa-inbox me-1 text-muted"></i> {{ $service->service_requests_count }} demande(s)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Horaires & Galerie --}}
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="fa-solid fa-clock me-2 text-muted"></i>Horaires d'ouverture</h6>
                            <button class="btn btn-outline-primary btn-sm px-2" data-bs-toggle="modal" data-bs-target="#hoursModal">
                                <i class="fa-solid fa-pen me-1"></i>Modifier
                            </button>
                        </div>
                        @php
                            $openingHours = is_array($pme->opening_hours) ? $pme->opening_hours : [];
                            $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
                        @endphp
                        @if(!empty($openingHours))
                            @foreach($days as $day)
                                @if(!empty($openingHours[$day]))
                                    <div class="info-row">
                                        <span class="label">{{ $day }}</span>
                                        <span class="value">{{ $openingHours[$day] }}</span>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <p class="text-muted small mb-0">
                                Aucun horaire renseigné.
                                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#hoursModal">Ajouter les horaires</a>
                            </p>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="fa-solid fa-images me-2 text-muted"></i>Galerie de l'entreprise</h6>
                            <button class="btn btn-outline-primary btn-sm px-2" data-bs-toggle="modal" data-bs-target="#galleryModal">
                                <i class="fa-solid fa-plus me-1"></i>Ajouter une photo
                            </button>
                        </div>
                        @php $gallery = is_array($pme->gallery) ? $pme->gallery : []; @endphp
                        @if(!empty($gallery))
                            <div class="gallery-preview">
                                @foreach($gallery as $i => $image)
                                    <div class="gallery-item">
                                        <img src="{{ $image }}" alt="Galerie" onerror="this.closest('.gallery-item').classList.add('error');">
                                        <form method="POST" action="{{ route('pme.gallery.remove') }}" onsubmit="return confirm('Supprimer cette photo ?');">
                                            @csrf
                                            <input type="hidden" name="index" value="{{ $i }}">
                                            <button type="submit" class="remove-btn" title="Supprimer">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small mb-0">
                                Aucune photo dans la galerie.
                                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#galleryModal">Ajouter des photos</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Réseaux sociaux --}}
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card-custom p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="fa-solid fa-share-nodes me-2 text-muted"></i>Réseaux sociaux</h6>
                            <button class="btn btn-outline-primary btn-sm px-2" data-bs-toggle="modal" data-bs-target="#socialsModal">
                                <i class="fa-solid fa-pen me-1"></i>Modifier
                            </button>
                        </div>
                        @if($pme->facebook || $pme->instagram || $pme->linkedin || $pme->x)
                            <div class="d-flex flex-wrap gap-4">
                                @if($pme->facebook)
                                    <div class="social-link">
                                        <a href="{{ $pme->facebook }}" target="_blank" class="text-primary">
                                            <i class="fa-brands fa-facebook-f me-2"></i>Facebook
                                        </a>
                                    </div>
                                @endif
                                @if($pme->instagram)
                                    <div class="social-link">
                                        <a href="{{ $pme->instagram }}" target="_blank" class="text-primary">
                                            <i class="fa-brands fa-instagram me-2"></i>Instagram
                                        </a>
                                    </div>
                                @endif
                                @if($pme->linkedin)
                                    <div class="social-link">
                                        <a href="{{ $pme->linkedin }}" target="_blank" class="text-primary">
                                            <i class="fa-brands fa-linkedin-in me-2"></i>LinkedIn
                                        </a>
                                    </div>
                                @endif
                                @if($pme->x)
                                    <div class="social-link">
                                        <a href="{{ $pme->x }}" target="_blank" class="text-primary">
                                            <i class="fa-brands fa-x-twitter me-2"></i>X
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-muted small mb-0">
                                Aucun réseau social ajouté.
                                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#socialsModal">Ajouter des réseaux</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne latérale : Distribution des notes & Derniers avis --}}
        <div class="col-lg-4">
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-star me-2 text-warning"></i>Distribution des avis</h5>
                @php $totalRev = max($pme->reviewsCount(), 1); @endphp
                @for ($star = 5; $star >= 1; $star--)
                    @php
                        $countForStar = $stats['ratingDistribution'][$star] ?? 0;
                        $pct = round(($countForStar / $totalRev) * 100);
                    @endphp
                    <div class="d-flex align-items-center gap-2 mb-2 small">
                        <span style="width: 45px;" class="fw-bold">{{ $star }} <i class="fa-solid fa-star text-warning small"></i></span>
                        <div class="progress flex-grow-1" style="height: 6px;">
                            <div class="progress-bar bg-warning" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="text-muted" style="width: 25px; text-align: right;">{{ $countForStar }}</span>
                    </div>
                @endfor
            </div>

            <div class="card-custom p-4">
                <h5 class="fw-bold mb-3">Derniers avis reçus</h5>
                @forelse ($pme->reviews->sortByDesc('created_at')->take(3) as $review)
                    <div class="border-bottom py-2">
                        <strong>{{ $review->client->name }}</strong>
                        <div class="text-warning small mb-1">
                            @for ($i = 0; $i < 5; $i++)
                                <i class="fa-{{ $i < $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </div>
                        @if($review->comment)
                            <p class="text-muted small mb-0">{{ Str::limit($review->comment, 60) }}</p>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="fa-solid fa-comment-slash fs-1 mb-3" style="color: #dee2e6;"></i>
                        <p class="mb-0 small">Vous n'avez pas encore reçu d'avis.</p>
                    </div>
                @endforelse
                <a href="{{ route('pme.reviews') }}" class="btn btn-outline-secondary btn-sm w-100 mt-3">Voir tous les avis</a>
            </div>
        </div>
    </div>

    {{-- ===================== MODALE : HORAIRES D'OUVERTURE ===================== --}}
    <div class="modal fade" id="hoursModal" tabindex="-1" aria-labelledby="hoursModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="hoursModalLabel">Modifier les horaires d'ouverture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('pme.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="company_name" value="{{ $pme->company_name }}">
                    <input type="hidden" name="sector" value="{{ $pme->sector }}">
                    <input type="hidden" name="region" value="{{ $pme->region }}">

                    <div class="modal-body">
                        <p class="small text-muted mb-4">Saisissez les heures d'ouverture et de fermeture pour chaque jour de la semaine ou cochez la case "Fermé".</p>
                        <div class="d-none d-md-flex row fw-bold text-muted small mb-2 border-bottom pb-2">
                            <div class="col-md-3">Jour</div>
                            <div class="col-md-3 text-center">Statut</div>
                            <div class="col-md-6">Heures (Début - Fin)</div>
                        </div>

                        @php
                            $openingHours = is_array($pme->opening_hours) ? $pme->opening_hours : [];
                        @endphp
                        @foreach($days as $day)
                            @php
                                $existing = $openingHours[$day] ?? null;
                                $isClosed = empty($existing);
                                $openVal = '08:00';
                                $closeVal = '18:00';
                                if ($existing && str_contains($existing, ' - ')) {
                                    [$openVal, $closeVal] = array_map('trim', explode(' - ', $existing, 2));
                                }
                            @endphp
                            <div class="row align-items-center mb-3 g-2">
                                <div class="col-md-3 fw-bold">{{ $day }}</div>
                                <div class="col-6 col-md-3 text-md-center">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input hours-closed-toggle" type="checkbox"
                                               id="closed-{{ $day }}" name="closed[{{ $day }}]" value="1"
                                               data-target="time-inputs-{{ $day }}"
                                               {{ $isClosed ? 'checked' : '' }}>
                                        <label class="form-check-label text-danger small fw-bold" for="closed-{{ $day }}">Fermé</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-6 d-flex align-items-center gap-2" id="time-inputs-{{ $day }}" style="{{ $isClosed ? 'display:none;' : '' }}">
                                    <input type="time" class="form-control form-control-sm" name="open_time[{{ $day }}]" value="{{ $openVal }}">
                                    <span class="small text-muted">à</span>
                                    <input type="time" class="form-control form-control-sm" name="close_time[{{ $day }}]" value="{{ $closeVal }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===================== MODALE : GALERIE PHOTO ===================== --}}
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="galleryModalLabel">Ajouter une photo à la galerie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('pme.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="company_name" value="{{ $pme->company_name }}">
                    <input type="hidden" name="sector" value="{{ $pme->sector }}">
                    <input type="hidden" name="region" value="{{ $pme->region }}">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Sélectionner une photo locale</label>
                            <input type="file" name="new_gallery_image" class="form-control" accept="image/*">
                        </div>
                        <div class="text-center my-2 text-muted small fw-bold">— OU —</div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">URL de la photo</label>
                            <input type="url" name="new_gallery_url" class="form-control" placeholder="https://exemple.com/image.jpg">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===================== MODALE : RÉSEAUX SOCIAUX ===================== --}}
    <div class="modal fade" id="socialsModal" tabindex="-1" aria-labelledby="socialsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="socialsModalLabel">Modifier les réseaux sociaux</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('pme.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="company_name" value="{{ $pme->company_name }}">
                    <input type="hidden" name="sector" value="{{ $pme->sector }}">
                    <input type="hidden" name="region" value="{{ $pme->region }}">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold"><i class="fa-brands fa-facebook text-primary me-2"></i>Facebook</label>
                            <input type="url" name="facebook" class="form-control" value="{{ $pme->facebook }}" placeholder="https://facebook.com/votrepage">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold"><i class="fa-brands fa-instagram text-danger me-2"></i>Instagram</label>
                            <input type="url" name="instagram" class="form-control" value="{{ $pme->instagram }}" placeholder="https://instagram.com/votrecompte">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold"><i class="fa-brands fa-linkedin text-primary me-2"></i>LinkedIn</label>
                            <input type="url" name="linkedin" class="form-control" value="{{ $pme->linkedin }}" placeholder="https://linkedin.com/company/votreentreprise">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold"><i class="fa-brands fa-x-twitter text-dark me-2"></i>Twitter / X</label>
                            <input type="url" name="x" class="form-control" value="{{ $pme->x }}" placeholder="https://x.com/votrecompte">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===================== MODALE : VISITEURS DU PROFIL ===================== --}}
    <div class="modal fade" id="visitorsModal" tabindex="-1" aria-labelledby="visitorsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light">
                    <div>
                        <h5 class="modal-title fw-bold" id="visitorsModalLabel">
                            <i class="fa-solid fa-eye text-primary me-2"></i>Visiteurs du profil
                        </h5>
                        <p class="text-muted small mb-0">Total : <strong>{{ $stats['visitsCount'] }}</strong> consultations • <strong>{{ $uniqueClientsCount }}</strong> client(s) identifié(s)</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body p-0">
                    <ul class="nav nav-tabs px-3 pt-3 bg-light border-bottom-0" id="visitorTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold small" id="identified-tab" data-bs-toggle="tab" data-bs-target="#identifiedVisitors" type="button" role="tab">
                                <i class="fa-solid fa-user-check me-1"></i> Clients identifiés ({{ $allVisitors->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold small text-muted" id="allviews-tab" data-bs-toggle="tab" data-bs-target="#allProfileViewsTab" type="button" role="tab">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Historique récent des vues ({{ $allProfileViews->count() }})
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content p-3" id="visitorTabsContent">
                        {{-- Onglet 1 : Clients identifiés --}}
                        <div class="tab-pane fade show active" id="identifiedVisitors" role="tabpanel">
                            @if ($allVisitors->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach ($allVisitors as $vis)
                                        @php $client = $vis->client; @endphp
                                        @if ($client)
                                            <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-2 border-bottom flex-wrap gap-2">
                                                <div class="d-flex align-items-center gap-3">
                                                    @if ($client->avatar)
                                                        <img src="{{ $client->avatar }}" alt="{{ $client->name }}" class="rounded-circle" style="width: 44px; height: 44px; object-fit: cover; border: 2px solid var(--primary-color);">
                                                    @else
                                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1rem;">
                                                            {{ strtoupper(substr($client->name, 0, 2)) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="fw-bold mb-0 text-dark">{{ $client->name }}</h6>
                                                        <div class="small text-muted">
                                                            <i class="fa-solid fa-envelope me-1"></i>{{ $client->email }}
                                                            @if ($client->phone)
                                                                <span class="ms-2"><i class="fa-solid fa-phone me-1"></i>{{ $client->phone }}</span>
                                                            @endif
                                                            @if ($client->city)
                                                                <span class="ms-2"><i class="fa-solid fa-location-dot me-1"></i>{{ $client->city }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-end">
                                                    <span class="badge bg-light text-dark border small mb-1 d-block">
                                                        <i class="fa-regular fa-clock me-1"></i>{{ $vis->visited_at ? $vis->visited_at->diffForHumans() : 'Récemment' }}
                                                    </span>
                                                    <span class="text-muted" style="font-size: 0.75rem;">
                                                        {{ $vis->visited_at ? $vis->visited_at->format('d/m/Y à H:i') : '' }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5 text-muted">
                                    <i class="fa-regular fa-user fs-1 mb-2 opacity-50 d-block"></i>
                                    <p class="mb-0">Aucun client connecté n'a encore visité votre profil.</p>
                                </div>
                            @endif
                        </div>

                        {{-- Onglet 2 : Journal des vues --}}
                        <div class="tab-pane fade" id="allProfileViewsTab" role="tabpanel">
                            @if ($allProfileViews->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Type de visiteur</th>
                                                <th>Date & Heure</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($allProfileViews as $view)
                                                <tr>
                                                    <td>
                                                        @if ($view->user)
                                                            <span class="fw-bold text-dark"><i class="fa-solid fa-user-check text-success me-1"></i>{{ $view->user->name }}</span>
                                                            <span class="text-muted small">({{ $view->user->email }})</span>
                                                        @else
                                                            <span class="text-muted"><i class="fa-solid fa-globe text-secondary me-1"></i>Visiteur anonyme (IP: {{ Str::limit($view->ip_address, 15) }})</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-muted small">
                                                        {{ $view->created_at->format('d/m/Y H:i:s') }} ({{ $view->created_at->diffForHumans() }})
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-subtle text-success-emphasis small">Consultation</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-clock-rotate-left fs-1 mb-2 opacity-50 d-block"></i>
                                    <p class="mb-0">Aucune vue enregistrée pour le moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.hours-closed-toggle').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            var block = document.getElementById(this.dataset.target);
            if (!block) return;
            block.style.display = this.checked ? 'none' : 'flex';
        });
    });
</script>
@endpush
