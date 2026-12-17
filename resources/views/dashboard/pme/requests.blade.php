@extends('layouts.dashboard')

@section('title', 'Demandes de service reçues - SenPME')
@section('page-title', 'Demandes de service reçues')

@section('sidebar')
    <a class="nav-link" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
    <a class="nav-link active" href="{{ route('pme.requests') }}">
        <i class="fa-solid fa-inbox"></i> Demandes de service
        @if ($counts['pending'] > 0)
            <span class="badge bg-warning text-dark ms-auto">{{ $counts['pending'] }}</span>
        @endif
    </a>
    <a class="nav-link" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
    <a class="nav-link" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
@endsection

@section('content')
{{-- Filtres par statut --}}
<div class="d-flex gap-2 flex-wrap mb-4">
    <a href="{{ route('pme.requests') }}" class="btn btn-sm {{ !$statusFilter ? 'btn-primary text-white' : 'btn-light border' }}">
        Toutes ({{ $counts['all'] }})
    </a>
    <a href="{{ route('pme.requests', ['status' => 'pending']) }}" class="btn btn-sm {{ $statusFilter === 'pending' ? 'btn-warning text-dark' : 'btn-light border' }}">
        🟡 En attente ({{ $counts['pending'] }})
    </a>
    <a href="{{ route('pme.requests', ['status' => 'accepted']) }}" class="btn btn-sm {{ $statusFilter === 'accepted' ? 'btn-primary text-white' : 'btn-light border' }}">
        🔵 Acceptées ({{ $counts['accepted'] }})
    </a>
    <a href="{{ route('pme.requests', ['status' => 'in_progress']) }}" class="btn btn-sm {{ $statusFilter === 'in_progress' ? 'btn-info text-white' : 'btn-light border' }}">
        🟠 En cours ({{ $counts['in_progress'] }})
    </a>
    <a href="{{ route('pme.requests', ['status' => 'completed']) }}" class="btn btn-sm {{ $statusFilter === 'completed' ? 'btn-success text-white' : 'btn-light border' }}">
        🟢 Terminées ({{ $counts['completed'] }})
    </a>
    <a href="{{ route('pme.requests', ['status' => 'refused']) }}" class="btn btn-sm {{ $statusFilter === 'refused' ? 'btn-danger text-white' : 'btn-light border' }}">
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
                            {{ $req->service ? $req->service->title : ($req->title ?? 'Demande de prestation') }}
                        </h5>
                        <p class="text-muted small mb-0">
                            Client : <strong class="text-dark">{{ $req->user->name }}</strong>
                            <span class="text-muted ms-2"><i class="fa-regular fa-envelope me-1"></i>{{ $req->user->email }}</span>
                        </p>
                    </div>

                    <div class="text-md-end">
                        <span class="text-muted small d-block">Reçue le {{ $req->created_at->format('d/m/Y à H:i') }}</span>
                        @if ($req->requested_date)
                            <span class="badge bg-light text-dark border mt-1">
                                <i class="fa-regular fa-calendar me-1"></i> Date souhaitée : <strong>{{ $req->requested_date->format('d/m/Y') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="bg-light rounded-3 p-3 mb-3">
                    <h6 class="fw-bold small text-muted mb-1">Détails du besoin client :</h6>
                    <p class="mb-2 text-dark">{{ $req->description }}</p>

                    <div class="row g-2 text-muted small mt-2 pt-2 border-top">
                        <div class="col-md-4">
                            <i class="fa-solid fa-location-dot me-1 text-danger"></i> <strong>Lieu d'intervention :</strong> {{ $req->address }}
                        </div>
                        <div class="col-md-4">
                            <i class="fa-solid fa-phone me-1 text-success"></i> <strong>Téléphone du client :</strong> 
                            <a href="tel:{{ $req->phone }}" class="text-dark fw-bold text-decoration-none">{{ $req->phone }}</a>
                        </div>
                        @if ($req->budget)
                            <div class="col-md-4">
                                <i class="fa-solid fa-wallet me-1 text-primary"></i> <strong>Budget client :</strong> {{ $req->budget }}
                            </div>
                        @endif
                    </div>
                </div>

                @if ($req->pme_note)
                    <div class="alert alert-light border py-2 px-3 small mb-3">
                        <i class="fa-solid fa-reply me-1 text-primary"></i> <strong>Votre note / réponse :</strong> {{ $req->pme_note }}
                    </div>
                @endif

                {{-- Barre d'actions pour la PME --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-2 border-top">
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-note-{{ $req->id }}">
                            <i class="fa-solid fa-comment-dots me-1"></i> {{ $req->pme_note ? 'Modifier la note' : 'Ajouter une note' }}
                        </button>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        @if ($req->status === 'pending')
                            <form method="POST" action="{{ route('pme.requests.updateStatus', $req) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="accepted">
                                <button type="submit" class="btn btn-sm btn-primary text-white">
                                    <i class="fa-solid fa-thumbs-up me-1"></i> Accepter la demande
                                </button>
                            </form>
                            <form method="POST" action="{{ route('pme.requests.updateStatus', $req) }}" class="d-inline" onsubmit="return confirm('Confirmer le refus de cette demande ?');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="refused">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-xmark me-1"></i> Refuser
                                </button>
                            </form>
                        @elseif ($req->status === 'accepted')
                            <form method="POST" action="{{ route('pme.requests.updateStatus', $req) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit" class="btn btn-sm btn-info text-white">
                                    <i class="fa-solid fa-spinner me-1"></i> Passer en cours
                                </button>
                            </form>
                        @elseif ($req->status === 'in_progress')
                            <form method="POST" action="{{ route('pme.requests.updateStatus', $req) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-sm btn-success text-white">
                                    <i class="fa-solid fa-circle-check me-1"></i> Marquer comme terminée
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Formulaire pour ajouter / modifier la note PME --}}
                <div class="collapse mt-3" id="edit-note-{{ $req->id }}">
                    <form method="POST" action="{{ route('pme.requests.updateStatus', $req) }}" class="card card-body bg-light border-0">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $req->status }}">
                        <label class="form-label small fw-bold">Note / message adressé au client :</label>
                        <textarea name="pme_note" class="form-control mb-2" rows="2" placeholder="Ex: Devis envoyé par email, RDV confirmé pour le 15...">{{ $req->pme_note }}</textarea>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="collapse" data-bs-target="#edit-note-{{ $req->id }}">Fermer</button>
                            <button type="submit" class="btn btn-sm btn-primary text-white">Enregistrer la note</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="fa-solid fa-inbox fs-1 text-muted mb-3 opacity-50"></i>
            <h5 class="fw-bold">Aucune demande de service</h5>
            <p class="text-muted small">Vous n'avez pas encore reçu de demande de service de la part de clients.</p>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $serviceRequests->withQueryString()->links() }}
</div>
@endsection

