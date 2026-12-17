@extends('layouts.app')

@php
    $editMode = $editing ?? false;
    $openingHoursArr = is_array($pme->opening_hours) ? $pme->opening_hours : [];
    $completionCriteria = [
        'Informations générales' => (bool) ($pme->company_name && $pme->sector && $pme->region),
        'Logo / Photo de profil' => !empty($pme->logo) || ($pme->user && !empty($pme->user->avatar)),
        'Description' => !empty($pme->description),
        'Coordonnées' => (bool) ($pme->user->phone ?? null) && (bool) ($pme->website || $pme->whatsapp),
        'Services' => $pme->services->count() > 0,
        "Horaires d'ouverture" => !empty($openingHoursArr),
        'Réseaux sociaux' => (bool) ($pme->facebook || $pme->instagram || $pme->linkedin || $pme->x),
    ];
    $completionDone = count(array_filter($completionCriteria));
    $completionTotal = count($completionCriteria);
    $completionPercent = $completionTotal > 0 ? round(($completionDone / $completionTotal) * 100) : 0;
@endphp

@section('title', 'Mon Profil - SenPME')

@section('content')

<style>
    :root {
        --primary-color: #008B8B;
        --primary-light: rgba(0, 139, 139, 0.08);
    }

    .profile-page { padding: 10px 0 30px; }

    .profile-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #343a40;
        margin-bottom: 20px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    }

    .profile-header-card { min-height: 245px; }

    .profile-logo {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--primary-color);
        padding: 3px;
    }

    .profile-logo-placeholder {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: var(--primary-light);
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 700;
    }

    .company-name {
        font-size: 1.35rem;
        font-weight: 700;
        color: #343a40;
        margin-bottom: 3px;
    }

    .company-sector { color: #6c757d; font-size: 0.8rem; }

    .badge-custom {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .badge-success-light { background: rgba(25, 135, 84, 0.1); color: #198754; border: 1px solid rgba(25, 135, 84, 0.2); }
    .badge-warning-light { background: rgba(255, 193, 7, 0.1); color: #d39e00; border: 1px solid rgba(255, 193, 7, 0.2); }
    .badge-info-light { background: rgba(13, 202, 240, 0.1); color: #0aa2c0; border: 1px solid rgba(13, 202, 240, 0.2); }
    .badge-secondary-light { background: rgba(108, 117, 125, 0.1); color: #6c757d; border: 1px solid rgba(108, 117, 125, 0.2); }

    .btn-edit-profile {
        border: 1px solid var(--primary-color);
        color: var(--primary-color);
        background: transparent;
        padding: 7px 22px;
        font-size: 0.85rem;
    }

    .btn-edit-profile:hover { background: var(--primary-color); color: white; }

    .section-card {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        height: 100%;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    }

    .section-title {
        font-size: 0.95rem;
        font-weight: 600;
        color: #343a40;
        padding-bottom: 10px;
        border-bottom: 1px solid #dee2e6;
        margin-bottom: 12px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.75rem;
    }

    .info-row:last-child { border-bottom: none; }
    .info-label { color: #6c757d; }
    .info-value { font-weight: 600; color: #343a40; text-align: right; }

    .profile-completion { font-size: 1.1rem; font-weight: 600; color: var(--primary-color); }

    .progress { height: 5px; border-radius: 20px; margin: 8px 0 15px; }
    .progress-bar { background-color: var(--primary-color); }

    .completion-item { font-size: 0.75rem; color: #6c757d; margin-bottom: 10px; }
    .completion-item i.done { color: #198754; margin-right: 7px; font-size: 0.7rem; }
    .completion-item i.pending { color: #adb5bd; margin-right: 7px; font-size: 0.7rem; }

    .contact-item { display: flex; align-items: flex-start; margin-bottom: 14px; }

    .contact-icon {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        background: rgba(0, 139, 139, 0.08);
        color: var(--primary-color);
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 10px;
        font-size: 0.8rem;
    }

    .contact-label { font-size: 0.65rem; color: #6c757d; margin-bottom: 2px; }
    .contact-value { font-size: 0.75rem; font-weight: 600; color: #343a40; }
    .description-text { color: #6c757d; font-size: 0.75rem; line-height: 1.7; }

    .form-label-sm { font-size: 0.75rem; font-weight: 600; color: #6c757d; }

    @media (max-width: 768px) {
        .profile-header-card { min-height: auto; }
        .info-row { flex-direction: column; align-items: flex-start; gap: 3px; }
        .info-value { text-align: left; }
    }
</style>

<div class="container-fluid profile-page">

    <div class="d-flex justify-content-between align-items-center">
        <h4 class="profile-title">{{ $editMode ? 'Modifier mon profil' : 'Mon Profil' }}</h4>
    </div>

    @if ($editMode)
        {{-- ===================== MODE ÉDITION : VRAI FORMULAIRE ===================== --}}
        <div class="profile-card">
            <form method="POST" action="{{ route('pme.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    {{-- Logo / Photo de profil PME --}}
                    <div class="col-12">
                        <div class="p-3 border rounded-3 bg-light">
                            <label class="form-label-sm fw-bold mb-2">
                                <i class="fa-solid fa-camera text-primary me-1"></i>Logo / Photo de profil de l'entreprise
                            </label>
                            <p class="text-muted small mb-3">Cette photo ou logo apparaîtra comme icône officielle de votre entreprise sur l'annuaire, vos services et la carte.</p>
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <img id="pme_logo_preview" src="{{ $pme->logoUrl() }}" alt="{{ $pme->company_name }}" 
                                     class="rounded-circle border border-2 border-primary shadow-sm" 
                                     style="width: 80px; height: 80px; object-fit: cover; background: #fff;">
                                <div class="flex-grow-1">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label class="small text-muted mb-1 fw-bold">Depuis votre appareil :</label>
                                            <input type="file" name="logo_file" id="pme_logo_file" class="form-control form-control-sm" accept="image/*" onchange="previewPmeLogoFile(this)">
                                            <small class="text-muted" style="font-size:0.7rem;">PNG, JPG, WEBP (Max: 3 Mo)</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small text-muted mb-1 fw-bold">Ou via lien / URL direct :</label>
                                            <input type="text" name="logo_url" id="pme_logo_url" class="form-control form-control-sm" placeholder="https://... ou lien d'image" value="{{ old('logo_url', Str::startsWith($pme->logo, 'data:') ? '' : $pme->logo) }}" oninput="previewPmeLogoUrl(this.value)">
                                            <small class="text-muted" style="font-size:0.7rem;">Ex: https://monsite.sn/logo.png</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-sm">Nom de l'entreprise <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $pme->company_name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-sm">Secteur d'activité <span class="text-danger">*</span></label>
                        <select name="sector" class="form-select" required>
                            @foreach ([
                                'Plomberie','Électricité','Informatique','Menuiserie','Peinture','Maçonnerie','Carrelage',
                                'Serrurerie','Vitrerie','Climatisation','Chauffage','Bâtiment et Travaux Publics (BTP)',
                                'Immobilier','Automobile (Vente et Location)','Logistique et Transport','Agro-pastoral',
                                'Pêche et Aquaculture','Artisanat','Hôtellerie et Restauration','Commerce Général',
                                'Import-Export','Élevage','Soins de santé','Éducation et Formation','Services aux entreprises',
                                'Consulting','Marketing et Communication','Design et Créativité','Services informatiques',
                                'Maintenance et Réparation','Vente au détail','Vente en gros','Commerce en ligne','Autre',
                            ] as $sectorOption)
                                <option value="{{ $sectorOption }}" {{ old('sector', $pme->sector) === $sectorOption ? 'selected' : '' }}>{{ $sectorOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-sm">Région <span class="text-danger">*</span></label>
                        <select name="region" class="form-select" required>
                            @foreach ([
                                'Dakar','Thiès','Kaolack','Ziguinchor','Kolda','Sédhiou','Tambacounda','Kaffrine',
                                'Kédougou','Saint-Louis','Louga','Matam','Touba','Mbour','Pikine','Guédiawaye',
                            ] as $regionOption)
                                <option value="{{ $regionOption }}" {{ old('region', $pme->region) === $regionOption ? 'selected' : '' }}>{{ $regionOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-sm">Numéro NINEA</label>
                        <input type="text" name="ninea" class="form-control" placeholder="Ex: 0001234567A1" value="{{ old('ninea', $pme->ninea) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-sm">Années d'expérience</label>
                        <input type="number" name="years_experience" class="form-control" value="{{ old('years_experience', $pme->years_experience) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-sm">Adresse / Quartier</label>
                        <input type="text" name="address" class="form-control" placeholder="Ex: Almadies, Route du Méridien" value="{{ old('address', $pme->address) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-sm">Numéro WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" placeholder="Ex: +221 77 123 45 67" value="{{ old('whatsapp', $pme->whatsapp) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-sm">Site Web</label>
                        <input type="url" name="website" class="form-control" placeholder="https://www.monentreprise.sn" value="{{ old('website', $pme->website) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label-sm">Description de l'entreprise</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Présentation détaillée de votre entreprise, de votre savoir-faire...">{{ old('description', $pme->description) }}</textarea>
                    </div>

                    {{-- Localisation GPS en 1 clic --}}
                    <div class="col-12">
                        <div class="p-3 border rounded-3 bg-light">
                            <label class="form-label-sm fw-bold mb-1"><i class="fa-solid fa-location-crosshairs text-primary me-1"></i>Position GPS sur la carte interactive</label>
                            <p class="text-muted small mb-2">Permettez aux clients de vous géolocaliser instantanément dans les recherches à proximité.</p>
                            <input type="hidden" name="lat" id="pme_lat_edit" value="{{ old('lat', $pme->lat) }}">
                            <input type="hidden" name="lng" id="pme_lng_edit" value="{{ old('lng', $pme->lng) }}">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="detectPmeLocation()">
                                    <i class="fa-solid fa-crosshairs me-1"></i> <span id="gps_btn_text">Actualiser avec ma position GPS</span>
                                </button>
                                <span class="small text-muted" id="gps_status_text">
                                    @if ($pme->lat && $pme->lng)
                                        <i class="fa-solid fa-circle-check text-success me-1"></i> Coordonnées actives ({{ round($pme->lat, 4) }}, {{ round($pme->lng, 4) }})
                                    @else
                                        Aucune coordonnée GPS enregistrée.
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('pme.profile') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary px-4 text-white">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        <script>
            function previewPmeLogoFile(input) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('pme_logo_preview').src = e.target.result;
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }

            function previewPmeLogoUrl(url) {
                if (url && url.trim().length > 5) {
                    document.getElementById('pme_logo_preview').src = url.trim();
                }
            }

            function detectPmeLocation() {
                if (!navigator.geolocation) {
                    alert("La géolocalisation n'est pas supportée par votre navigateur.");
                    return;
                }
                const btn = document.getElementById('gps_btn_text');
                const status = document.getElementById('gps_status_text');
                btn.textContent = "Détection en cours...";

                navigator.geolocation.getCurrentPosition(function (pos) {
                    document.getElementById('pme_lat_edit').value = pos.coords.latitude;
                    document.getElementById('pme_lng_edit').value = pos.coords.longitude;
                    btn.textContent = "Position GPS capturée !";
                    status.innerHTML = '<i class="fa-solid fa-circle-check text-success me-1"></i> Nouvelles coordonnées : ' + pos.coords.latitude.toFixed(4) + ', ' + pos.coords.longitude.toFixed(4);
                }, function (err) {
                    btn.textContent = "Réessayer";
                    alert("Erreur de géolocalisation : " + err.message);
                }, { enableHighAccuracy: true, timeout: 10000 });
            }
        </script>
    @else
        {{-- ===================== MODE LECTURE ===================== --}}

        {{-- PARTIE SUPERIEURE --}}
        <div class="row g-3 mb-3">

            {{-- CARTE PROFIL PRINCIPAL --}}
            <div class="col-lg-8">
                <div class="profile-card profile-header-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex align-items-start">
                            @if ($pme->logo || ($pme->user && $pme->user->avatar))
                                <img src="{{ $pme->logoUrl() }}" alt="{{ $pme->company_name }}" class="profile-logo">
                            @else
                                <div class="profile-logo-placeholder">
                                    {{ strtoupper(Str::substr($pme->company_name, 0, 2)) }}
                                </div>
                            @endif

                            <div class="ms-3">
                                <h3 class="company-name">{{ $pme->company_name ?? "Nom de l'entreprise" }}</h3>

                                <div class="company-sector">
                                    {{ $pme->sector ?? 'Secteur non renseigné' }}
                                    @if(!empty($pme->region))
                                        <span> • {{ $pme->region }}</span>
                                    @endif
                                </div>

                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    <span class="badge-custom badge-success-light">
                                        <i class="fa-solid fa-circle-check me-1"></i>Profil actif
                                    </span>
                                    <span class="badge-custom badge-warning-light">
                                        <i class="fa-solid fa-star me-1"></i>
                                        {{ number_format($pme->averageRating(), 1) }} ({{ $pme->reviewsCount() }} avis)
                                    </span>
                                    <span class="badge-custom badge-info-light">
                                        <i class="fa-solid fa-briefcase me-1"></i>
                                        {{ $pme->years_experience ?? 0 }} ans d'expérience
                                    </span>
                                    <span class="badge-custom badge-secondary-light">
                                        <i class="fa-solid fa-list-check me-1"></i>
                                        {{ $pme->services->count() }} service(s)
                                    </span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('pme.profile.edit') }}" class="btn btn-edit-profile">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Modifier
                        </a>
                    </div>
                </div>
            </div>

            {{-- PROFIL COMPLET --}}
            <div class="col-lg-4">
                <div class="section-card profile-header-card">
                    <h5 class="section-title">Profil complet</h5>
                    <div class="profile-completion">{{ $completionPercent }} %</div>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: {{ $completionPercent }}%"></div>
                    </div>

                    @foreach ($completionCriteria as $label => $done)
                        <div class="completion-item">
                            <i class="fa-solid {{ $done ? 'fa-circle-check done' : 'fa-circle pending' }}"></i>
                            {{ $label }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- PARTIE INFERIEURE --}}
        <div class="row g-3">

            {{-- INFORMATIONS GENERALES --}}
            <div class="col-lg-4">
                <div class="section-card">
                    <h5 class="section-title">Informations générales</h5>

                    <div class="info-row">
                        <span class="info-label">Nom de l'entreprise</span>
                        <span class="info-value">{{ $pme->company_name ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Secteur</span>
                        <span class="info-value">{{ $pme->sector ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Région / Ville</span>
                        <span class="info-value">{{ $pme->region ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Numéro NINEA</span>
                        <span class="info-value">{{ $pme->ninea ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Années d'expérience</span>
                        <span class="info-value">
                            {{ $pme->years_experience ?? '-' }}
                            @if(!empty($pme->years_experience)) ans @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Zone d'intervention</span>
                        <span class="info-value">{{ $pme->intervention_zone ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Type d'entreprise</span>
                        <span class="info-value">PME</span>
                    </div>
                </div>
            </div>

            {{-- A PROPOS --}}
            <div class="col-lg-4">
                <div class="section-card">
                    <h5 class="section-title">À propos de l'entreprise</h5>
                    <p class="description-text">
                        {{ $pme->description ?? "Aucune description n'a encore été ajoutée pour cette entreprise." }}
                    </p>
                </div>
            </div>

            {{-- COORDONNEES --}}
            <div class="col-lg-4">
                <div class="section-card">
                    <h5 class="section-title">Coordonnées</h5>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div>
                            <div class="contact-label">Localisation</div>
                            <div class="contact-value">{{ $pme->address ?? $pme->region ?? 'Non renseignée' }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
                        <div>
                            <div class="contact-label">Téléphone</div>
                            <div class="contact-value">{{ $pme->user->phone ?? 'Non renseigné' }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-brands fa-whatsapp"></i></div>
                        <div>
                            <div class="contact-label">WhatsApp</div>
                            <div class="contact-value">{{ $pme->whatsapp ?? 'Non renseigné' }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div>
                            <div class="contact-label">Email</div>
                            <div class="contact-value">{{ $pme->user->email ?? 'Non renseigné' }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-solid fa-globe"></i></div>
                        <div>
                            <div class="contact-label">Site Web</div>
                            <div class="contact-value">
                                @if(!empty($pme->website))
                                    <a href="{{ $pme->website }}" target="_blank" style="color:#008B8B; text-decoration:none;">
                                        {{ $pme->website }}
                                    </a>
                                @else
                                    Non renseigné
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>

@endsection
