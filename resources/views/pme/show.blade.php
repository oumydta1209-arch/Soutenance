@extends('layouts.app')

@section('title', $pme->company_name . ' - SenPME')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .pme-cover { 
        height: 280px; 
        border-radius: 16px; 
        position: relative; 
        margin-bottom: 60px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
    .pme-avatar {
        width: 110px; height: 110px; border-radius: 50%; background: var(--primary-color); color: #fff;
        display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold;
        border: 5px solid #fff; position: absolute; left: 30px; bottom: -45px;
    }
    #pme-mini-map { height: 180px; border-radius: 10px; }
    .service-card { transition: all 0.2s; border-radius: 10px; }
    .service-card:hover { background: #fdfdfd; }
</style>
@endpush

@section('content')
<div class="pme-cover" style="background: linear-gradient(135deg, rgba(13, 118, 116, 0.75), rgba(6, 78, 59, 0.82)), url('{{ $pme->coverImageUrl() }}') center/cover no-repeat;">
    @if ($pme->logo || ($pme->user && $pme->user->avatar))
        <img src="{{ $pme->logoUrl() }}" alt="{{ $pme->company_name }}" class="pme-avatar shadow" style="object-fit: cover;">
    @else
        <div class="pme-avatar shadow">{{ strtoupper(substr($pme->company_name, 0, 2)) }}</div>
    @endif
</div>

<div class="d-flex justify-content-between align-items-start flex-wrap mb-4 ps-2 gap-3">
    <div>
        <h3 class="fw-bold mb-1">
            {{ $pme->company_name }}
        </h3>
        <p class="text-muted mb-1"><i class="fa-solid fa-briefcase me-2"></i>{{ $pme->sector }}</p>
        <div class="text-warning">
            @for ($i = 0; $i < 5; $i++)
                <i class="fa-{{ $i < round($pme->averageRating()) ? 'solid' : 'regular' }} fa-star"></i>
            @endfor
            <span class="fw-bold text-dark ms-1">{{ $pme->averageRating() }}</span>
            <span class="text-muted">({{ $pme->reviewsCount() }} avis)</span>
        </div>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="#avis-clients" class="btn btn-outline-primary"><i class="fa-regular fa-comment me-1"></i>Laisser un avis</a>
        
        @auth
            @if (auth()->user()->role === 'client')
                <button type="button" class="btn btn-primary text-white" data-bs-toggle="modal" data-bs-target="#requestServiceModal" onclick="prepareServiceRequest('', '')">
                    <i class="fa-solid fa-calendar-plus me-1"></i>Demander un service
                </button>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary text-white">
                <i class="fa-solid fa-calendar-plus me-1"></i>Demander un service
            </a>
        @endauth

        <a href="#contacter" class="btn btn-outline-secondary"><i class="fa-solid fa-phone me-1"></i>Contacter</a>

        @auth
            <button type="button" class="btn btn-light text-muted border btn-sm" 
                    data-bs-toggle="modal" data-bs-target="#reportModal"
                    onclick="prepareReport('pme', {{ $pme->id }}, 'Entreprise : {{ addslashes($pme->company_name) }}')"
                    title="Signaler un problème avec cette PME">
                <i class="fa-solid fa-triangle-exclamation text-danger me-1"></i>Signaler
            </button>
        @endauth
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        {{-- Section Services avec gestion de disponibilité et bouton de demande --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-circle-info me-2" style="color: var(--primary-color);"></i>Nos Services & Prestations</h6>
                    @auth
                        @if (auth()->user()->role === 'client')
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#requestServiceModal" onclick="prepareServiceRequest('', '')">
                                <i class="fa-solid fa-plus me-1"></i>Demande personnalisée
                            </button>
                        @endif
                    @endauth
                </div>

                @forelse ($pme->services as $service)
                    @php $availBadge = $service->availabilityBadge(); @endphp
                    <div class="service-card border-bottom p-3 mb-2">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $service->title }}</h6>
                                <span class="badge bg-{{ $availBadge['badge'] }} small mb-2">
                                    {{ $availBadge['emoji'] }} {{ $availBadge['label'] }}
                                </span>
                            </div>
                            <div class="text-end">
                                @if ($service->price)
                                    <span class="badge bg-light text-dark fs-6 border">{{ number_format($service->price, 0, ',', ' ') }} FCFA</span>
                                @else
                                    <span class="badge bg-success">Sur devis</span>
                                @endif
                            </div>
                        </div>

                        <p class="text-muted small mb-2">{{ $service->description }}</p>

                        @if (!empty($service->extra_fields))
                            <div class="small text-muted mb-3">
                                @foreach ($service->extra_fields as $key => $value)
                                    @if ($value)
                                        <span class="badge bg-light text-dark border me-1">
                                            {{ $extraFields[$key]['label'] ?? $key }} : {{ $value }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center pt-2">
                            <div>
                                @auth
                                    <button type="button" class="btn btn-link text-muted p-0 small text-decoration-none"
                                            data-bs-toggle="modal" data-bs-target="#reportModal"
                                            onclick="prepareReport('service', {{ $service->id }}, 'Service : {{ addslashes($service->title) }}')">
                                        <i class="fa-regular fa-flag text-danger me-1"></i>Signaler ce service
                                    </button>
                                @endauth
                            </div>

                            <div>
                                @if ($service->availability === 'unavailable')
                                    <button type="button" class="btn btn-sm btn-secondary disabled" title="Ce service est momentanément indisponible">
                                        <i class="fa-solid fa-ban me-1"></i>Indisponible
                                    </button>
                                @else
                                    @auth
                                        @if (auth()->user()->role === 'client')
                                            <button type="button" class="btn btn-sm btn-primary text-white" 
                                                    data-bs-toggle="modal" data-bs-target="#requestServiceModal"
                                                    onclick="prepareServiceRequest('{{ $service->id }}', '{{ addslashes($service->title) }}')">
                                                <i class="fa-solid fa-calendar-check me-1"></i>Demander ce service
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-sm btn-primary text-white">
                                            <i class="fa-solid fa-calendar-check me-1"></i>Demander ce service
                                        </a>
                                    @endauth
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0 py-3">Aucun service publié pour le moment par cette entreprise.</p>
                @endforelse
            </div>
        </div>

        {{-- Galerie de l'entreprise --}}
        <div class="card shadow-sm border-0 mb-4" id="galerie-section">
            <div class="card-body">
                @php $gallery = $pme->galleryImages(); @endphp
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fa-regular fa-images me-2" style="color: var(--primary-color);"></i>Galerie photos
                        @if (!empty($gallery))
                            <span class="badge bg-light text-primary border ms-1">{{ count($gallery) }}</span>
                        @endif
                    </h6>
                    @if (!empty($gallery))
                        <span class="text-muted small">Cliquez sur une photo pour l'agrandir</span>
                    @endif
                </div>

                @if (!empty($gallery))
                    <div class="row g-2">
                        @foreach ($gallery as $index => $image)
                            <div class="col-6 col-sm-4 col-md-3">
                                <div class="position-relative overflow-hidden rounded border shadow-sm" style="cursor: pointer;" onclick="openGalleryModal('{{ $image }}')">
                                    <img src="{{ $image }}" alt="Photo {{ $index + 1 }} - {{ $pme->company_name }}"
                                         class="w-100 rounded"
                                         style="height: 110px; object-fit: cover; transition: transform 0.3s;"
                                         onmouseover="this.style.transform='scale(1.06)'"
                                         onmouseout="this.style.transform='scale(1)'"
                                         onerror="this.closest('.col-6, .col-sm-4, .col-md-3').style.display='none';">
                                    <div class="position-absolute bottom-0 end-0 p-1 bg-dark bg-opacity-50 text-white rounded-start small" style="font-size:0.65rem;">
                                        <i class="fa-solid fa-expand"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted bg-light rounded-3">
                        <i class="fa-regular fa-images fs-2 mb-2 opacity-50 d-block"></i>
                        <p class="mb-0 small">Aucune photo n'a encore été ajoutée par cette entreprise.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Localisation --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-location-dot me-2" style="color: var(--primary-color);"></i>Localisation</h6>
                @if ($pme->lat && $pme->lng)
                    <div id="pme-mini-map"></div>
                @else
                    <p class="text-muted mb-0">Localisation non renseignée par cette entreprise.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fa-regular fa-clock me-2" style="color: var(--primary-color);"></i>Horaires d'ouverture</h6>
                @php
                    $openingHours = is_array($pme->opening_hours) ? $pme->opening_hours : [];
                    $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
                @endphp
                @if (!empty($openingHours))
                    @foreach ($days as $day)
                        @if (!empty($openingHours[$day]))
                            <div class="d-flex justify-content-between border-bottom py-1 small">
                                <span class="text-muted">{{ $day }}</span>
                                <span class="fw-bold">{{ $openingHours[$day] }}</span>
                            </div>
                        @endif
                    @endforeach
                @else
                    <p class="text-muted mb-0">Horaires non renseignés par cette entreprise.</p>
                @endif
            </div>
        </div>

        {{-- Avis clients & signalement d'avis --}}
        <div class="card shadow-sm border-0 mb-3" id="avis-clients">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fa-regular fa-comments me-2" style="color: var(--primary-color);"></i>Avis Clients</h6>

                @auth
                    @if (auth()->user()->role === 'client')
                        <form method="POST" action="{{ route('review.store', $pme) }}" class="border rounded-3 p-3 mb-3">
                            @csrf
                            <label class="form-label small fw-bold">Votre note</label>
                            <select name="rating" class="form-select mb-2" required style="max-width: 150px;">
                                <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                <option value="3">⭐⭐⭐ (3/5)</option>
                                <option value="2">⭐⭐ (2/5)</option>
                                <option value="1">⭐ (1/5)</option>
                            </select>
                            <textarea name="comment" class="form-control mb-2" placeholder="Partagez votre expérience avec cette PME (optionnel)..."></textarea>
                            <button type="submit" class="btn btn-primary text-white btn-sm">Publier mon avis</button>
                        </form>
                    @endif
                @endauth

                @forelse ($pme->reviews as $review)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $review->client->name }}</strong>
                                <span class="text-warning small ms-2">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i class="fa-{{ $i < $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </span>
                            </div>
                            @auth
                                <button type="button" class="btn btn-link text-muted p-0 small text-decoration-none"
                                        data-bs-toggle="modal" data-bs-target="#reportModal"
                                        onclick="prepareReport('review', {{ $review->id }}, 'Avis de {{ addslashes($review->client->name) }}')">
                                    <i class="fa-regular fa-flag text-danger" title="Signaler cet avis"></i>
                                </button>
                            @endauth
                        </div>
                        <p class="text-muted small mb-1 mt-1">{{ $review->comment }}</p>
                        @if ($review->reply)
                            <div class="border-start border-3 ps-2 mt-2 bg-light p-2 rounded-end" style="border-color: var(--primary-color) !important;">
                                <p class="small fw-bold mb-0"><i class="fa-solid fa-reply me-1"></i>Réponse de {{ $pme->company_name }} :</p>
                                <p class="small text-muted mb-0">{{ $review->reply }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
                @endforelse
            </div>
        </div>

        {{-- Informations complémentaires --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Informations de contact</h6>

                @if ($pme->user && $pme->user->phone)
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-phone me-2 text-muted"></i>
                        <a href="tel:{{ $pme->user->phone }}" class="text-decoration-none text-dark small">{{ $pme->user->phone }}</a>
                    </div>
                @endif
                @if ($pme->whatsapp)
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-brands fa-whatsapp me-2 text-success"></i>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $pme->whatsapp) }}" target="_blank" class="text-decoration-none text-dark small">{{ $pme->whatsapp }}</a>
                    </div>
                @endif
                @if ($pme->address || $pme->region)
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-location-dot me-2 text-muted"></i>
                        <span class="small">{{ $pme->address ? $pme->address . ', ' : '' }}{{ $pme->region }}</span>
                    </div>
                @endif
                @if ($pme->website)
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-globe me-2 text-muted"></i>
                        <a href="{{ $pme->website }}" target="_blank" class="text-decoration-none small" style="color: var(--primary-color);">{{ $pme->website }}</a>
                    </div>
                @endif
                @if ($pme->years_experience)
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-briefcase me-2 text-muted"></i>
                        <span class="small">{{ $pme->years_experience }} ans d'expérience</span>
                    </div>
                @endif
                @if ($pme->description)
                    <p class="text-muted small mt-3 mb-0">{{ $pme->description }}</p>
                @endif
            </div>
        </div>

        {{-- Favoris & Messagerie --}}
        @auth
            @if (auth()->user()->role === 'client')
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <button type="submit" form="favorite-form"
                                class="btn {{ $isFavorite ? 'btn-danger' : 'btn-outline-danger' }} w-100">
                            <i class="fa-{{ $isFavorite ? 'solid' : 'regular' }} fa-heart me-1"></i>
                            {{ $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
                        </button>
                        <form id="favorite-form" method="POST" action="{{ route('favorite.toggle', $pme) }}" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            @endif
        @endauth

        <div class="card shadow-sm border-0" id="contacter">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    Envoyer un message
                    @auth
                        @if (auth()->user()->role === 'pme')
                            <span class="badge bg-light text-dark ms-1">Contact PME à PME</span>
                        @endif
                    @endauth
                </h6>
                <form method="POST" action="{{ route('messages.store') }}">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $pme->user_id }}">
                    <textarea name="content" class="form-control mb-2" rows="4" placeholder="Votre message..." required></textarea>
                    <button type="submit" class="btn btn-primary text-white w-100">Envoyer</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ===================== MODALE : DEMANDE DE SERVICE ⭐ ===================== --}}
@auth
<div class="modal fade" id="requestServiceModal" tabindex="-1" aria-labelledby="requestServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="requestServiceModalLabel">
                    <i class="fa-solid fa-calendar-plus me-2" style="color: var(--primary-color);"></i>Demander un service à {{ $pme->company_name }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="{{ route('service-requests.store') }}">
                @csrf
                <input type="hidden" name="pme_id" value="{{ $pme->id }}">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Service concerné</label>
                        <select name="service_id" id="request_service_id" class="form-select">
                            <option value="">Prestation personnalisée / Autre demande</option>
                            @foreach ($pme->services as $s)
                                <option value="{{ $s->id }}" {{ $s->availability === 'unavailable' ? 'disabled' : '' }}>
                                    {{ $s->title }} {{ $s->price ? '(' . number_format($s->price, 0, ',', ' ') . ' FCFA)' : '(Sur devis)' }}
                                    @if ($s->availability === 'unavailable') [Indisponible] @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description de votre besoin <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Détaillez clairement ce dont vous avez besoin, vos contraintes..." required></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Adresse d'intervention / Ville <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control" placeholder="Ex: Almadies, Dakar" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Date souhaitée <span class="text-danger">*</span></label>
                            <input type="date" name="requested_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Budget estimatif (optionnel)</label>
                            <input type="text" name="budget" class="form-control" placeholder="Ex: 50 000 FCFA">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Numéro de téléphone <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" value="{{ auth()->user()->phone }}" placeholder="Ex: +221 77 123 45 67" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4 text-white">
                        <i class="fa-solid fa-paper-plane me-1"></i> Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== MODALE : SIGNALEMENT DE CONTENU 🛡️ ===================== --}}
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger" id="reportModalLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>Signaler un contenu
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="{{ route('reports.store') }}">
                @csrf
                <input type="hidden" name="reportable_type" id="report_type">
                <input type="hidden" name="reportable_id" id="report_id">

                <div class="modal-body">
                    <div class="alert alert-light border small mb-3">
                        Élément signalé : <strong id="report_target_name">-</strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pourquoi souhaitez-vous signaler ce contenu ? <span class="text-danger">*</span></label>
                        <select name="reason" class="form-select" required>
                            <option value="">-- Sélectionnez un motif --</option>
                            <option value="Informations incorrectes">Informations incorrectes</option>
                            <option value="Arnaque ou fraude">Arnaque ou fraude</option>
                            <option value="Contenu inapproprié">Contenu inapproprié ou offensant</option>
                            <option value="Faux profil">Faux profil / usurpation</option>
                            <option value="Avis abusif">Avis abusif ou faux avis</option>
                            <option value="Autre">Autre motif</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Précisions supplémentaires (optionnel)</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Expliquez brièvement le problème rencontré..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="fa-solid fa-flag me-1"></i> Envoyer le signalement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth

{{-- Modale Lightbox Galerie --}}
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img id="galleryModalImage" src="" alt="Agrandissement" class="img-fluid rounded shadow" style="max-height: 80vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openGalleryModal(imgSrc) {
        document.getElementById('galleryModalImage').src = imgSrc;
        const modal = new bootstrap.Modal(document.getElementById('galleryLightboxModal'));
        modal.show();
    }

    function prepareServiceRequest(serviceId, serviceTitle) {
        const select = document.getElementById('request_service_id');
        if (select) {
            select.value = serviceId;
        }
    }

    function prepareReport(type, id, targetName) {
        document.getElementById('report_type').value = type;
        document.getElementById('report_id').value = id;
        document.getElementById('report_target_name').textContent = targetName;
    }
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@if ($pme->lat && $pme->lng)
<script>
    const miniMap = L.map('pme-mini-map', { zoomControl: true, dragging: true }).setView([{{ $pme->lat }}, {{ $pme->lng }}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(miniMap);
    L.marker([{{ $pme->lat }}, {{ $pme->lng }}]).addTo(miniMap).bindPopup(@json($pme->company_name)).openPopup();
</script>
@endif
@endpush