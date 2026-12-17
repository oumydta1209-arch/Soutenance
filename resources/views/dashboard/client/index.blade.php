@extends('layouts.dashboard')

@section('title', 'Mon espace - SenPME')
@section('page-title', 'Bonjour, ' . auth()->user()->name . ' 👋')

@section('sidebar')
    <a class="nav-link active" href="{{ route('dashboard.client') }}"><i class="fa-solid fa-house"></i> Mon Espace</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-magnifying-glass"></i> Chercher une PME</a>
    <a class="nav-link" href="{{ route('client.requests') }}"><i class="fa-solid fa-calendar-check"></i> Mes Demandes</a>
    <a class="nav-link" href="{{ route('favorites.index') }}"><i class="fa-regular fa-heart"></i> Mes Favoris</a>
    <a class="nav-link" href="{{ route('visits.index') }}"><i class="fa-solid fa-clock-rotate-left"></i> PME Consultées</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-comment"></i> Mes Messages</a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <a href="{{ route('client.requests') }}" class="text-decoration-none">
            <div class="stat-card">
                <div class="stat-icon" style="background:#e8f4fd; color: #0284c7;"><i class="fa-solid fa-calendar-check"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $requestsCount }}</div>
                    <div class="text-muted small">Mes Demandes</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('favorites.index') }}" class="text-decoration-none">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fdeaea; color:#dc3545;"><i class="fa-solid fa-heart"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $favoritesCount }}</div>
                    <div class="text-muted small">PME Favorites</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('visits.index') }}" class="text-decoration-none">
            <div class="stat-card">
                <div class="stat-icon" style="background:#e6f5f5; color: var(--primary-color);"><i class="fa-solid fa-eye"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $visitsCount }}</div>
                    <div class="text-muted small">PME Consultées</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('messages.index') }}" class="text-decoration-none">
            <div class="stat-card">
                <div class="stat-icon" style="background:#e8f5e9; color:#2e7d32;"><i class="fa-regular fa-comment"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $messagesCount }}</div>
                    <div class="text-muted small">Messages Reçus</div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-3">
    {{-- Dernières demandes de service --}}
    <div class="col-lg-6">
        <div class="stat-card d-block h-100">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-calendar-check me-2" style="color: var(--primary-color);"></i>Dernières demandes de service</h6>
                <a href="{{ route('client.requests') }}" class="small fw-bold text-decoration-none">Voir tout</a>
            </div>

            @forelse ($recentRequests ?? [] as $req)
                @php $badge = $req->statusBadge(); @endphp
                <div class="border-bottom py-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong class="text-dark">{{ $req->service ? $req->service->title : ($req->title ?? 'Prestation') }}</strong>
                            <div class="small text-muted">Auprès de : <a href="{{ route('pme.show', $req->pme) }}" class="text-decoration-none">{{ $req->pme->company_name }}</a></div>
                        </div>
                        <span class="badge bg-{{ $badge['color'] }} small">
                            <i class="fa-solid {{ $badge['icon'] }} me-1"></i> {{ $badge['label'] }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-muted">
                    <i class="fa-regular fa-clipboard fs-2 mb-2 opacity-50"></i>
                    <p class="small mb-0">Aucune demande de service en cours.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Mes PME favorites --}}
    <div class="col-lg-6">
        <div class="stat-card d-block h-100">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-heart me-2 text-danger"></i>Mes PME favorites</h6>
                <a href="{{ route('favorites.index') }}" class="small fw-bold text-decoration-none">Voir tout</a>
            </div>
            @forelse ($favorites ?? [] as $favorite)
                @php $pme = $favorite->pme; @endphp
                @if ($pme)
                    <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($pme->company_name) }}&background=008B8B&color=fff"
                                 class="rounded-circle me-2" width="36" height="36" alt="{{ $pme->company_name }}">
                            <div>
                                <span class="fw-bold small d-block">{{ $pme->company_name }}</span>
                                <span class="text-muted small">{{ $pme->sector }}</span>
                            </div>
                        </div>
                        <a href="{{ route('pme.show', $pme) }}" class="btn btn-sm btn-outline-primary">Consulter</a>
                    </div>
                @endif
            @empty
                <div class="text-center py-4 text-muted">
                    <i class="fa-regular fa-star fs-2 mb-2 opacity-50"></i>
                    <p class="small mb-0">Vous n'avez pas encore ajouté de PME à vos favoris.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
