@extends('layouts.dashboard')

@section('title', 'Mes Demandes de Service - SenPME')
@section('page-title', 'Mes Demandes de Service')

@section('sidebar')
    <a class="nav-link" href="{{ route('dashboard.client') }}"><i class="fa-solid fa-house"></i> Mon Espace</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-magnifying-glass"></i> Chercher une PME</a>
    <a class="nav-link active" href="{{ route('client.requests') }}"><i class="fa-solid fa-calendar-check"></i> Mes Demandes</a>
    <a class="nav-link" href="{{ route('favorites.index') }}"><i class="fa-regular fa-heart"></i> Mes Favoris</a>
    <a class="nav-link" href="{{ route('visits.index') }}"><i class="fa-solid fa-clock-rotate-left"></i> PME Consultées</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-comment"></i> Mes Messages</a>
@endsection

@section('content')
{{-- Filtres par statut --}}
<div class="d-flex gap-2 flex-wrap mb-4">
    <a href="{{ route('client.requests') }}" class="btn btn-sm {{ !$statusFilter ? 'btn-primary text-white' : 'btn-light border' }}">
        Toutes ({{ $counts['all'] }})
    </a>
    <a href="{{ route('client.requests', ['status' => 'pending']) }}" class="btn btn-sm {{ $statusFilter === 'pending' ? 'btn-warning text-dark' : 'btn-light border' }}">
        🟡 En attente ({{ $counts['pending'] }})
    </a>
    <a href="{{ route('client.requests', ['status' => 'accepted']) }}" class="btn btn-sm {{ $statusFilter === 'accepted' ? 'btn-primary text-white' : 'btn-light border' }}">
        🔵 Acceptées ({{ $counts['accepted'] }})
    </a>
    <a href="{{ route('client.requests', ['status' => 'in_progress']) }}" class="btn btn-sm {{ $statusFilter === 'in_progress' ? 'btn-info text-white' : 'btn-light border' }}">
        🟠 En cours ({{ $counts['in_progress'] }})
    </a>
    <a href="{{ route('client.requests', ['status' => 'completed']) }}" class="btn btn-sm {{ $statusFilter === 'completed' ? 'btn-success text-white' : 'btn-light border' }}">
        🟢 Terminées ({{ $counts['completed'] }})
    </a>
    <a href="{{ route('client.requests', ['status' => 'refused']) }}" class="btn btn-sm {{ $statusFilter === 'refused' ? 'btn-danger text-white' : 'btn-light border' }}">
        🔴 Refusées ({{ $counts['refused'] }})
    </a>
</div>

<div class="row g-3">
    @forelse ($serviceRequests as $req)
        @php $badge = $req->statusBadge(); @endphp
        <div class="col-12">
            <div class="stat-card d-block p-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <span class="badge bg-{{ $badge['color'] }} px-3 py-2 fs-6 mb-2">
                            <i class="fa-solid {{ $badge['icon'] }} me-1"></i> {{ $badge['label'] }}
                        </span>
                        <h5 class="fw-bold mb-1">
                            {{ $req->service ? $req->service->title : ($req->title ?? 'Demande de service') }}
                        </h5>
                        <p class="text-muted small mb-0">
                            PME sollicitée : 
                            <a href="{{ route('pme.show', $req->pme) }}" class="fw-bold text-decoration-none">
                                {{ $req->pme->company_name }}
                            </a>
                            <span class="badge bg-light text-dark ms-1">{{ $req->pme->sector }}</span>
                        </p>
                    </div>

                    <div class="text-md-end">
                        <span class="text-muted small d-block">Demandée le {{ $req->created_at->format('d/m/Y à H:i') }}</span>
                        @if ($req->requested_date)
                            <span class="badge bg-light text-dark border mt-1">
                                <i class="fa-regular fa-calendar me-1"></i> Date souhaitée : {{ $req->requested_date->format('d/m/Y') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="bg-light rounded-3 p-3 mb-3">
                    <h6 class="fw-bold small text-muted mb-1">Description du besoin :</h6>
                    <p class="mb-2 text-dark">{{ $req->description }}</p>

                    <div class="row g-2 text-muted small mt-2 pt-2 border-top">
                        <div class="col-md-6">
                            <i class="fa-solid fa-location-dot me-1 text-danger"></i> <strong>Lieu d'intervention :</strong> {{ $req->address }}
                        </div>
                        <div class="col-md-6">
                            <i class="fa-solid fa-phone me-1 text-success"></i> <strong>Téléphone de contact :</strong> {{ $req->phone }}
                        </div>
                        @if ($req->budget)
                            <div class="col-md-6">
                                <i class="fa-solid fa-wallet me-1 text-primary"></i> <strong>Budget estimatif :</strong> {{ $req->budget }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Réponse de la PME si renseignée --}}
                @if ($req->pme_note)
                    <div class="alert alert-info py-2 px-3 small mb-3">
                        <i class="fa-solid fa-message me-1"></i> <strong>Note de {{ $req->pme->company_name }} :</strong> {{ $req->pme_note }}
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a href="{{ route('pme.show', $req->pme) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fa-solid fa-building me-1"></i> Voir le profil de la PME
                    </a>

                    @if ($req->status === 'pending')
                        <form method="POST" action="{{ route('client.requests.cancel', $req) }}" onsubmit="return confirm('Voulez-vous vraiment annuler cette demande ?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fa-solid fa-xmark me-1"></i> Annuler la demande
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="fa-regular fa-clipboard fs-1 text-muted mb-3 opacity-50"></i>
            <h5 class="fw-bold">Aucune demande de service</h5>
            <p class="text-muted small">Vous n'avez pas encore envoyé de demande de service à une PME.</p>
            <a href="{{ route('recherche') }}" class="btn btn-primary text-white">Trouver un professionnel</a>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $serviceRequests->withQueryString()->links() }}
</div>
@endsection

