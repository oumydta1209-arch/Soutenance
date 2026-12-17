@extends('layouts.app')

@section('title', 'Accueil - SenPME')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .hero { 
        background: linear-gradient(135deg, rgba(0,139,139,0.06) 0%, rgba(0,139,139,0.18) 100%); 
        padding: 4.5rem 1.5rem; 
        text-align: center;
        border: 1px solid rgba(0, 139, 139, 0.12);
        box-shadow: 0 10px 30px rgba(0, 139, 139, 0.04);
        position: relative;
        overflow: hidden;
    }
    
    .search-box { 
        background: #fff; 
        padding: 8px 12px; 
        border-radius: 50px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.06); 
        max-width: 820px; 
        margin: 2.2rem auto 0;
        border: 2px solid transparent;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .search-box:hover, .search-box:focus-within {
        border-color: rgba(0, 139, 139, 0.35);
        box-shadow: 0 18px 45px rgba(0, 139, 139, 0.16);
        transform: translateY(-3px);
    }
    .search-box .form-control, .search-box .form-select { 
        border: none; 
        box-shadow: none; 
        height: 50px; 
        padding-left: 8px; 
        font-size: 0.95rem;
    }
    .search-box .divider { 
        width: 1px; 
        background-color: #dee2e6; 
        height: 40px; 
        margin: 5px 0; 
    }
    .btn-search { 
        background: linear-gradient(135deg, var(--primary-color), #007373); 
        color: #fff; 
        border-radius: 50px; 
        height: 50px; 
        padding: 0 32px; 
        font-weight: 600; 
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); 
        border: none;
        box-shadow: 0 4px 14px rgba(0, 139, 139, 0.28);
    }
    .btn-search:hover { 
        background: linear-gradient(135deg, #007373, #005a5a); 
        transform: translateY(-2px) scale(1.03); 
        box-shadow: 0 8px 22px rgba(0, 139, 139, 0.42); 
        color: #fff; 
    }

    @media (max-width: 768px) {
        .search-box { border-radius: 20px; padding: 20px; }
        .search-box .divider { display: none; }
        .search-box .form-control, .search-box .form-select { margin-bottom: 15px; border: 1px solid #dee2e6 !important; border-radius: 10px; }
        .btn-search { width: 100%; border-radius: 10px; }
    }

    /* Cartes des services récents avec effets interactifs au survol */
    .service-card-home {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 16px rgba(0,0,0,0.03);
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }
    .service-card-home::before {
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
    .service-card-home:hover {
        transform: translateY(-8px);
        border-color: rgba(0, 139, 139, 0.3);
        box-shadow: 0 18px 40px rgba(0, 139, 139, 0.12);
    }
    .service-card-home:hover::before {
        opacity: 1;
    }
    .service-card-home .service-title {
        transition: color 0.25s ease;
        font-weight: 700;
        color: #1e293b;
    }
    .service-card-home:hover .service-title {
        color: var(--primary-color) !important;
    }
    .service-card-home .service-pme-link {
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
    }
    .service-card-home:hover .service-pme-link {
        transform: translateX(4px);
        color: var(--primary-color) !important;
    }
    .service-card-home .service-badge {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .service-card-home:hover .service-badge {
        transform: scale(1.06);
    }

    /* Cartes des catégories populaires avec zoom et icônes animées */
    .category-card { 
        background: #fff; 
        border-radius: 16px; 
        padding: 2.2rem 1.2rem; 
        text-align: center; 
        box-shadow: 0 4px 16px rgba(0,0,0,0.03); 
        border: 1px solid #eef2f6;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); 
        text-decoration: none; 
        display: block; 
        position: relative;
        overflow: hidden;
    }
    .category-card .category-icon-wrapper {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: rgba(0, 139, 139, 0.08);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .category-card .category-icon { 
        font-size: 1.85rem; 
        color: var(--primary-color); 
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); 
    }
    .category-card .category-title { 
        font-size: 1.05rem; 
        font-weight: 600; 
        color: #222; 
        transition: color 0.25s ease;
    }
    .category-card:hover { 
        transform: translateY(-8px) scale(1.02); 
        border-color: rgba(0, 139, 139, 0.35);
        box-shadow: 0 18px 40px rgba(0, 139, 139, 0.14);
        background: #ffffff;
    }
    .category-card:hover .category-icon-wrapper {
        background: var(--primary-color);
        transform: scale(1.12) rotate(-6deg);
        box-shadow: 0 8px 22px rgba(0, 139, 139, 0.35);
    }
    .category-card:hover .category-icon {
        color: #ffffff !important;
        transform: scale(1.08);
    }
    .category-card:hover .category-title {
        color: var(--primary-color);
    }

    /* Boutons pilules interactifs */
    .btn-pill-action {
        border-radius: 50px;
        padding: 0.65rem 1.8rem;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-pill-action i {
        transition: transform 0.25s ease;
    }
    .btn-pill-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(0, 139, 139, 0.22);
    }
    .btn-pill-action:hover i {
        transform: translateX(4px);
    }

    #home-map { 
        height: 420px; 
        border-radius: 16px; 
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        border: 1px solid #eef2f6;
        transition: all 0.3s ease;
    }
    #home-map:hover {
        box-shadow: 0 14px 35px rgba(0, 0, 0, 0.09);
    }

    footer.site-footer { background: #1c1f26; color: #d5d9e0; padding: 3rem 0 1.5rem; }
    footer.site-footer h6 { color: #fff; font-weight: bold; margin-bottom: 1rem; }
    footer.site-footer a { color: #d5d9e0; text-decoration: none; display: block; margin-bottom: .5rem; }
    footer.site-footer a:hover { color: #fff; }
    .socials { display: flex; gap: .5rem; }
    .social-icon { 
        width: 38px; height: 38px; border-radius: 50%; background: #2a2e37; 
        display: inline-flex; align-items: center; justify-content: center; color: #fff; 
        transition: all 0.3s ease;
    }
    .social-icon:hover {
        background: var(--primary-color);
        transform: translateY(-3px) scale(1.1);
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="hero rounded-4 mb-5">
    <h1 class="fw-bold display-6 mb-2">Trouvez l'artisan ou la PME qu'il vous faut au Sénégal</h1>
    <p class="text-muted fs-6">
        <span class="fw-bold" style="color: var(--primary-color);">{{ $pmeCount }}</span>
        professionnel(s) de confiance inscrit(s) pour le moment. Soyez parmi les premiers !
    </p>

    <div class="search-box">
        <form method="GET" action="{{ route('recherche') }}" class="row g-0 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Quel service recherchez-vous ? (ex: Plomberie)">
                </div>
            </div>
            <div class="col-md-auto d-none d-md-block">
                <div class="divider"></div>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0"><i class="fa-solid fa-location-dot text-muted"></i></span>
                    <select name="region" class="form-select">
                        <option value="" selected>Toutes les régions</option>
                        @foreach ([
                            'Dakar','Thiès','Kaolack','Ziguinchor','Kolda','Sédhiou','Tambacounda','Kaffrine',
                            'Kédougou','Saint-Louis','Louga','Matam','Touba','Mbour','Pikine','Guédiawaye',
                        ] as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 offset-md-1 d-flex justify-content-end mt-3 mt-md-0">
                <button type="submit" class="btn btn-search w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Chercher
                </button>
            </div>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Services Récemment Publiés</h4>
    <span class="badge bg-light text-primary border small px-3 py-2"><i class="fa-solid fa-bolt me-1"></i>En vedette</span>
</div>

<div class="row g-3 mb-5">
    @forelse ($recentServices as $service)
        <div class="col-md-4">
            <div class="service-card-home h-100 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="service-title mb-0">{{ $service->title }}</h6>
                    @if ($service->price)
                        <span class="badge bg-light text-dark border service-badge">{{ number_format($service->price, 0, ',', ' ') }} FCFA</span>
                    @else
                        <span class="badge bg-success service-badge">Sur devis</span>
                    @endif
                </div>
                <p class="text-muted small mb-3">{{ Str::limit($service->description, 90) }}</p>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ route('pme.show', $service->pme) }}" class="service-pme-link text-decoration-none small fw-bold text-dark">
                        <i class="fa-solid fa-store text-primary me-1"></i>{{ $service->pme->company_name }}
                    </a>
                    <span class="text-muted small" style="font-size:0.75rem;"><i class="fa-solid fa-location-dot me-1"></i>{{ $service->pme->region }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-muted">Aucun service publié pour le moment.</p>
        </div>
    @endforelse
</div>

@if ($recentServices->count() > 0)
    <div class="text-center mb-5">
        <a href="{{ route('recherche') }}" class="btn btn-outline-primary btn-pill-action">
            Voir tous les services <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
@endif

<h4 class="fw-bold mb-3"><i class="fa-solid fa-map-location-dot text-primary me-2"></i>Où trouver nos professionnels ?</h4>
<div id="home-map" class="mb-5"></div>

<h4 class="fw-bold text-center mb-4">Catégories Populaires</h4>
<div class="row g-4 mb-3">
    @php
        $categories = [
            ['icon' => 'fa-wrench', 'label' => 'Plomberie'],
            ['icon' => 'fa-bolt', 'label' => 'Électricité'],
            ['icon' => 'fa-laptop-code', 'label' => 'Informatique'],
            ['icon' => 'fa-hammer', 'label' => 'Menuiserie'],
            ['icon' => 'fa-broom', 'label' => 'Nettoyage'],
            ['icon' => 'fa-car', 'label' => 'Mécanique Auto'],
            ['icon' => 'fa-paint-roller', 'label' => 'Peinture'],
            ['icon' => 'fa-scissors', 'label' => 'Coiffure & Beauté'],
        ];
    @endphp
    @foreach ($categories as $cat)
        <div class="col-6 col-md-3">
            <a href="{{ route('recherche', ['q' => $cat['label']]) }}" class="category-card">
                <div class="category-icon-wrapper">
                    <i class="fa-solid {{ $cat['icon'] }} category-icon"></i>
                </div>
                <div class="category-title">{{ $cat['label'] }}</div>
            </a>
        </div>
    @endforeach
</div>
<div class="text-center mb-5">
    <a href="{{ route('recherche') }}" class="btn btn-outline-primary btn-pill-action">
        Voir toutes les catégories <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('home-map').setView([14.7167, -17.4677], 11); // Dakar par défaut
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const pmes = @json($pmesForMap);
    pmes.forEach(pme => {
        L.marker([pme.lat, pme.lng]).addTo(map)
            .bindPopup(`<div style="font-family:Arial,sans-serif;"><b>${pme.name}</b><br><a href="${pme.url}" style="color:#008B8B;font-weight:bold;text-decoration:none;">Consulter la PME &rarr;</a></div>`);
    });
</script>
@endpush
