@extends('layouts.app')

@section('title', 'Recherche de PME - SenPME')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .search-container { height: calc(100vh - 76px); }
    .results-panel { height: 100%; overflow-y: auto; padding: 20px; background: #fdfdfd; }
    .map-panel { height: 100%; padding: 0; position: relative; }
    #map { height: 100%; width: 100%; z-index: 1; }
    
    /* Panneau des filtres interactif */
    .filter-section { 
        background: #fff; 
        padding: 18px; 
        border-radius: 16px; 
        box-shadow: 0 4px 18px rgba(0,0,0,0.03); 
        margin-bottom: 20px; 
        border: 1px solid #eef2f6; 
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .filter-section:hover {
        border-color: rgba(0, 139, 139, 0.25);
        box-shadow: 0 10px 30px rgba(0, 139, 139, 0.08);
    }
    .filter-section .form-control, .filter-section .form-select {
        border-radius: 10px;
        transition: all 0.25s ease;
    }
    .filter-section .form-control:focus, .filter-section .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 139, 139, 0.15);
    }

    /* Cartes des PME avec effets interactifs au survol */
    .pme-card { 
        background: #fff; 
        border-radius: 16px; 
        border: 1px solid #eef2f6; 
        padding: 18px; 
        margin-bottom: 16px; 
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); 
        box-shadow: 0 4px 16px rgba(0,0,0,0.02); 
        text-decoration: none; 
        color: inherit; 
        display: block; 
        position: relative;
        overflow: hidden;
    }
    .pme-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--primary-color);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .pme-card:hover { 
        transform: translateY(-6px) scale(1.01); 
        box-shadow: 0 16px 36px rgba(0, 139, 139, 0.13); 
        border-color: rgba(0, 139, 139, 0.35); 
        background: #ffffff;
    }
    .pme-card:hover::before {
        opacity: 1;
    }
    .pme-logo { 
        width: 80px; 
        height: 80px; 
        border-radius: 14px; 
        object-fit: cover; 
        border: 1px solid #eef2f6; 
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .pme-card:hover .pme-logo {
        transform: scale(1.06);
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }
    .pme-sector { 
        font-size: .8rem; 
        color: var(--primary-color); 
        font-weight: 600; 
        background: rgba(0,139,139,0.08); 
        padding: 4px 10px; 
        border-radius: 20px; 
        display: inline-block; 
        margin-bottom: 6px; 
        transition: all 0.3s ease;
    }
    .pme-card:hover .pme-sector {
        background: var(--primary-color);
        color: #fff;
        transform: scale(1.04);
    }
    .pme-title { 
        font-size: 1.15rem; 
        font-weight: 700; 
        margin-bottom: 5px; 
        color: #1e293b;
        transition: color 0.25s ease;
    }
    .pme-card:hover .pme-title {
        color: var(--primary-color) !important;
    }
    .pme-desc { font-size: .85rem; color: #64748b; margin-bottom: 8px; }
    .pme-location { font-size: .85rem; color: #64748b; }
    .distance-badge { 
        font-size: 0.75rem; 
        font-weight: 700; 
        background: #e0f2fe; 
        color: #0369a1; 
        padding: 4px 9px; 
        border-radius: 14px; 
        display: inline-block; 
        transition: transform 0.25s ease;
    }
    .pme-card:hover .distance-badge {
        transform: scale(1.06);
    }

    /* Bouton Me Localiser */
    #btn-locate {
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        border-radius: 20px;
        font-weight: 600;
    }
    #btn-locate:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(0, 139, 139, 0.25);
    }
    #btn-locate:hover i {
        transform: rotate(90deg);
        transition: transform 0.4s ease;
    }

    /* Bouton principal de recherche */
    .btn-search-submit {
        background: linear-gradient(135deg, var(--primary-color), #007373);
        border: none;
        border-radius: 12px;
        padding: 0.7rem 1.2rem;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 14px rgba(0, 139, 139, 0.25);
    }
    .btn-search-submit:hover {
        background: linear-gradient(135deg, #007373, #005a5a);
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 8px 22px rgba(0, 139, 139, 0.4);
    }

    @media (max-width: 991.98px) {
        .search-container { height: auto; }
        .map-panel { height: 400px; }
    }
</style>
@endpush

@section('content')
<div class="row g-0 search-container d-flex flex-column-reverse flex-lg-row" style="margin: 0 -1.5rem;">
    {{-- ===== Colonne gauche : filtres + résultats ===== --}}
    <div class="col-lg-5 col-xl-4 results-panel">
        <h4 class="mb-3 fw-bold">Trouvez un professionnel</h4>

        <div class="filter-section">
            <form method="GET" action="{{ route('recherche') }}" id="search-form">
                <input type="hidden" name="lat" id="geo_lat" value="{{ $userLat }}">
                <input type="hidden" name="lng" id="geo_lng" value="{{ $userLng }}">
                <input type="hidden" name="near_me" id="near_me_input" value="{{ $nearMe ? '1' : '0' }}">

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 ps-0"
                               placeholder="Métier, service, PME..." value="{{ $search }}">
                    </div>
                </div>

                {{-- Filtre Secteur & Région --}}
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <select name="sector" class="form-select form-select-sm text-muted" onchange="this.form.submit()">
                            <option value="">Tous les secteurs</option>
                            @foreach ([
                                'Plomberie','Électricité','Informatique','Menuiserie','Peinture','Maçonnerie','Carrelage',
                                'Serrurerie','Vitrerie','Climatisation','Chauffage','Bâtiment et Travaux Publics (BTP)',
                                'Immobilier','Automobile (Vente et Location)','Logistique et Transport','Agro-pastoral',
                                'Pêche et Aquaculture','Artisanat','Hôtellerie et Restauration','Commerce Général',
                                'Import-Export','Élevage','Soins de santé','Éducation et Formation','Services aux entreprises',
                                'Consulting','Marketing et Communication','Design et Créativité','Services informatiques',
                                'Maintenance et Réparation','Vente au détail','Vente en gros','Commerce en ligne','Autre',
                            ] as $s)
                                <option value="{{ $s }}" {{ $sector === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="region" class="form-select form-select-sm text-muted" onchange="this.form.submit()">
                            <option value="" {{ !$region ? 'selected' : '' }}>Toutes les régions</option>
                            @foreach ([
                                'Dakar','Thiès','Kaolack','Ziguinchor','Kolda','Sédhiou','Tambacounda','Kaffrine',
                                'Kédougou','Saint-Louis','Louga','Matam','Touba','Mbour','Pikine','Guédiawaye',
                            ] as $r)
                                <option value="{{ $r }}" {{ $region === $r ? 'selected' : '' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-12">
                        <select name="min_rating" class="form-select form-select-sm text-muted" onchange="this.form.submit()">
                            <option value="0" {{ $minRating == 0 ? 'selected' : '' }}>Toutes les notes</option>
                            <option value="4" {{ $minRating == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4 étoiles et +)</option>
                            <option value="3" {{ $minRating == 3 ? 'selected' : '' }}>⭐⭐⭐ (3 étoiles et +)</option>
                        </select>
                    </div>
                </div>

                {{-- Option 1 : Disponibilité immédiate 🟢 --}}
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="available_only" id="available_only" value="1" 
                           {{ $availableOnly ? 'checked' : '' }} onchange="this.form.submit()">
                    <label class="form-check-label small fw-bold" for="available_only">
                        🟢 Disponible immédiatement
                    </label>
                </div>

                {{-- Option 2 : Géolocalisation & PME à proximité 📍 --}}
                <div class="p-3 bg-light rounded-3 mb-3 border">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label small fw-bold mb-0">
                            <i class="fa-solid fa-location-crosshairs text-primary me-1"></i> PME près de moi
                        </label>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-locate" onclick="detectLocation()">
                            <i class="fa-solid fa-crosshairs me-1"></i> <span id="locate-text">{{ $userLat ? 'Actualiser GPS' : 'Me localiser' }}</span>
                        </button>
                    </div>

                    @if ($userLat && $userLng)
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <label class="small text-muted mb-0" style="white-space: nowrap;">Rayon :</label>
                            <select name="radius" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="" {{ !$radius ? 'selected' : '' }}>Tous rayons</option>
                                <option value="5" {{ $radius == 5 ? 'selected' : '' }}>5 km</option>
                                <option value="10" {{ $radius == 10 ? 'selected' : '' }}>10 km</option>
                                <option value="25" {{ $radius == 25 ? 'selected' : '' }}>25 km</option>
                                <option value="50" {{ $radius == 50 ? 'selected' : '' }}>50 km</option>
                            </select>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearLocation()" title="Supprimer la localisation">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <div class="text-success small mt-1">
                            <i class="fa-solid fa-circle-check me-1"></i> Position GPS active (tri par proximité)
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-search-submit text-white w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Rechercher
                </button>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="text-muted small mb-0">{{ $pmes->count() }} PME(s) trouvée(s)</p>
            @if ($userLat && $userLng)
                <span class="badge bg-info-subtle text-info-emphasis small border border-info-subtle">
                    <i class="fa-solid fa-arrow-down-short-wide me-1"></i> Triées par distance
                </span>
            @endif
        </div>

        <div class="results-list">
            @forelse ($pmes as $pme)
                <a href="{{ route('pme.show', $pme) }}" class="pme-card">
                    <div class="d-flex">
                        <img src="{{ $pme->logoUrl() }}"
                             alt="{{ $pme->company_name }}" class="pme-logo me-3">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <span class="pme-sector">{{ $pme->sector }}</span>
                                @if (isset($pme->distance_formatted) && $pme->distance_formatted)
                                    <span class="distance-badge">
                                        <i class="fa-solid fa-location-arrow me-1"></i>{{ $pme->distance_formatted }}
                                    </span>
                                @endif
                            </div>

                            <h5 class="pme-title">{{ $pme->company_name }}</h5>
                            <div class="text-warning small">
                                @for ($i = 0; $i < 5; $i++)
                                    <i class="fa-{{ $i < round($pme->averageRating()) ? 'solid' : 'regular' }} fa-star"></i>
                                @endfor
                                <span class="text-muted">({{ $pme->reviewsCount() }})</span>
                            </div>
                            <div class="pme-location mt-1">
                                <i class="fa-solid fa-location-dot me-1 text-muted"></i>
                                @if ($pme->address)
                                    {{ $pme->address }}{{ $pme->region ? ', ' . $pme->region : '' }}
                                @elseif ($pme->region)
                                    {{ $pme->region }}
                                @else
                                    Position sur la carte
                                @endif
                            </div>
                            <div class="mt-2 pme-desc">
                                <i class="fa-solid fa-envelope me-1"></i>{{ $pme->user->email }}<br>
                                <i class="fa-solid fa-phone me-1 mt-1"></i>{{ $pme->user->phone }}
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center mt-5 pt-5">
                    <i class="fa-solid fa-magnifying-glass fs-1 text-muted mb-3 opacity-50"></i>
                    <h5 class="text-muted">Aucune PME ne correspond à votre recherche</h5>
                    <p class="text-muted small">Essayez d'élargir votre rayon ou de modifier vos critères.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ===== Colonne droite : carte interactive ===== --}}
    <div class="col-lg-7 col-xl-8 map-panel">
        <div id="map"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const defaultCenter = [14.7167, -17.4677];
    const userLat = @json($userLat);
    const userLng = @json($userLng);
    const radiusKm = @json($radius);
    const pmes = @json($pmesForMap);

    const initialCenter = (userLat && userLng) ? [userLat, userLng] : defaultCenter;
    var map = L.map('map').setView(initialCenter, userLat ? 13 : 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var customIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
        iconSize: [32, 32], iconAnchor: [16, 32], popupAnchor: [0, -32]
    });

    var userIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/447/447031.png',
        iconSize: [36, 36], iconAnchor: [18, 36], popupAnchor: [0, -36]
    });

    const latLngBounds = [];

    // Marqueur pour la position de l'utilisateur
    if (userLat && userLng) {
        L.marker([userLat, userLng], { icon: userIcon }).addTo(map)
            .bindPopup("<b>📍 Votre position actuelle</b>").openPopup();
        latLngBounds.push([userLat, userLng]);

        if (radiusKm && radiusKm > 0) {
            L.circle([userLat, userLng], {
                radius: radiusKm * 1000,
                color: '#008B8B',
                fillColor: '#008B8B',
                fillOpacity: 0.1,
                weight: 2
            }).addTo(map);
        }
    }

    // Marqueurs pour les PMEs
    pmes.forEach(pme => {
        if (pme.lat && pme.lng) {
            let popupContent = `<b>${pme.name}</b><br><span class="text-muted small">${pme.sector}</span>`;
            if (pme.distance) {
                popupContent += `<br><span class="badge bg-info-subtle text-info-emphasis mt-1">📍 ${pme.distance}</span>`;
            }
            popupContent += `<br><a href="${pme.url}" class="btn btn-sm btn-primary text-white mt-2 py-0 px-2" style="font-size:0.75rem;">Voir profil</a>`;

            L.marker([pme.lat, pme.lng], { icon: customIcon }).addTo(map)
                .bindPopup(popupContent);
            latLngBounds.push([pme.lat, pme.lng]);
        }
    });

    // Ajustement automatique du cadrage et zoom si plusieurs points
    if (latLngBounds.length > 1) {
        map.fitBounds(latLngBounds, { padding: [40, 40] });
    }

    // Fonction de géolocalisation
    function detectLocation() {
        if (!navigator.geolocation) {
            alert("La géolocalisation n'est pas supportée par votre navigateur.");
            return;
        }

        const btnText = document.getElementById('locate-text');
        btnText.textContent = "Localisation...";

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                document.getElementById('geo_lat').value = pos.coords.latitude;
                document.getElementById('geo_lng').value = pos.coords.longitude;
                document.getElementById('near_me_input').value = '1';
                document.getElementById('search-form').submit();
            },
            function (err) {
                btnText.textContent = "Me localiser";
                alert("Impossible de récupérer votre position : " + err.message);
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }

    function clearLocation() {
        document.getElementById('geo_lat').value = '';
        document.getElementById('geo_lng').value = '';
        document.getElementById('near_me_input').value = '0';
        document.getElementById('search-form').submit();
    }
</script>
@endpush
