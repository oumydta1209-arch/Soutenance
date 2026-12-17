@extends('layouts.dashboard')

@section('title', 'Tableau de bord - SenPME')
@section('page-title', 'Bonjour, ' . $pme->company_name . ' 👋')

@section('sidebar')
    <a class="nav-link active" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
    <a class="nav-link" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
    <a class="nav-link" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
@endsection

@push('styles')
<style>
    /* Cartes façon "référence" : ombre douce, coins arrondis, bordure fine */
    .card-custom {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #eee;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .bg-primary-light { background: rgba(0, 139, 139, 0.1); color: var(--primary-color); }
    .bg-warning-light  { background: rgba(255, 193, 7, 0.1); color: #FFC107; }
    .bg-success-light  { background: rgba(25, 135, 84, 0.1); color: #198754; }

    .dash-welcome-banner {
        background: linear-gradient(135deg, var(--primary-color), #00a3a3);
        border: none;
        color: #fff;
        border-radius: 12px;
    }

    .service-preview-card {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #eee;
        background: #fff;
        height: 100%;
    }

    .service-preview-thumb {
        height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dee2e6;
        background: #f8f9fa;
    }

    .gallery-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 0.75rem;
    }

    .gallery-item {
        border-radius: 10px;
        overflow: hidden;
        height: 90px;
        background: #f2f2f2;
        border: 1px solid #eee;
    }

    .gallery-item img { width: 100%; height: 100%; object-fit: cover; }
    .gallery-item.error { display: none; }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.35rem 0;
        border-bottom: 1px solid #f2f2f2;
        font-size: 0.9rem;
    }
    .info-row:last-child { border-bottom: none; }
    .info-row .label { color: #6c757d; font-weight: 500; }
    .info-row .value { color: #1d2736; font-weight: 600; }

    .social-link a { text-decoration: none; font-weight: 500; }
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

    {{-- Stats Row --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card card-custom p-3">
                <div class="stat-icon bg-primary-light"><i class="fa-regular fa-eye"></i></div>
                <div>
                    <span class="text-muted small d-block mb-1">Vues du profil</span>
                    <h3 class="mb-0 fw-bold">{{ $visitsCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card card-custom p-3">
                <div class="stat-icon bg-warning-light"><i class="fa-solid fa-star"></i></div>
                <div>
                    <span class="text-muted small d-block mb-1">Avis clients</span>
                    <h3 class="mb-0 fw-bold">{{ $pme->reviewsCount() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card card-custom p-3">
                <div class="stat-icon bg-success-light"><i class="fa-solid fa-check-double"></i></div>
                <div>
                    <span class="text-muted small d-block mb-1">Services actifs</span>
                    <h3 class="mb-0 fw-bold">{{ $pme->services->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Colonne principale --}}
        <div class="col-lg-8">
            {{-- Bannière de bienvenue --}}
            <div class="card-custom dash-welcome-banner p-4 mb-4">
                <h4 class="fw-bold mb-2">Développez votre activité avec SenPME</h4>
                <p class="mb-4" style="opacity: .9;">Publiez vos services, recevez des demandes de devis et gérez vos avis clients depuis votre espace partenaire.</p>
                <a href="{{ route('pme.services') }}" class="btn btn-light text-dark fw-bold btn-sm px-4">
                    <i class="fa-solid fa-plus me-2" style="color: var(--primary-color);"></i>Ajouter un nouveau service
                </a>
            </div>

            {{-- Mes Services Publiés --}}
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Mes Services Publiés</h5>
                    <a href="{{ route('pme.services') }}" class="small fw-bold text-decoration-none">Gérer mes services</a>
                </div>

                @php $previewServices = $pme->services->take(4); @endphp

                @if($previewServices->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-box-open fs-2 mb-2" style="color: #dee2e6;"></i>
                        <p class="small mb-0">Aucun service publié. <a href="{{ route('pme.services') }}" class="fw-bold text-decoration-none">Publiez votre premier service</a></p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($previewServices as $service)
                            <div class="col-md-6">
                                <div class="service-preview-card">
                                    <div class="service-preview-thumb">
                                        <i class="fa-solid fa-image fs-1"></i>
                                    </div>
                                    <div class="p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="fw-bold mb-0">{{ $service->title }}</h6>
                                            <span class="badge bg-success text-white">
                                                {{ $service->price !== null ? number_format($service->price, 0, ',', ' ') . ' FCFA' : 'Sur devis' }}
                                            </span>
                                        </div>
                                        <p class="text-muted small mb-0">{{ Str::limit($service->description, 80) }}</p>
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
                            <a href="{{ route('pme.profile.edit.opening') }}" class="btn btn-outline-primary btn-sm px-2">
                                <i class="fa-solid fa-pen me-1"></i>Modifier
                            </a>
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
                                <a href="{{ route('pme.profile.edit.opening') }}" class="text-decoration-none">Ajouter les horaires</a>
                            </p>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="fa-solid fa-images me-2 text-muted"></i>Galerie de l'entreprise</h6>
                            <a href="{{ route('pme.profile.edit.gallery') }}" class="btn btn-outline-primary btn-sm px-2">
                                <i class="fa-solid fa-plus me-1"></i>Ajouter
                            </a>
                        </div>
                        @php $gallery = is_array($pme->gallery) ? $pme->gallery : []; @endphp
                        @if(!empty($gallery))
                            <div class="gallery-preview">
                                @foreach($gallery as $image)
                                    <div class="gallery-item">
                                        <img src="{{ $image }}" alt="Galerie" onerror="this.parentElement.classList.add('error'); this.style.display='none';">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small mb-0">
                                Aucune photo dans la galerie.
                                <a href="{{ route('pme.profile.edit.gallery') }}" class="text-decoration-none">Ajouter des photos</a>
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
                            <a href="{{ route('pme.profile.edit.social') }}" class="btn btn-outline-primary btn-sm px-2">
                                <i class="fa-solid fa-pen me-1"></i>Modifier
                            </a>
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
                                <a href="{{ route('pme.profile.edit.social') }}" class="text-decoration-none">Ajouter des réseaux</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne latérale : Derniers avis --}}
        <div class="col-lg-4">
            <div class="card-custom p-4">
                <h5 class="fw-bold mb-4">Derniers avis</h5>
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
@endsection
