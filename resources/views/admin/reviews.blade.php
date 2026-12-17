@extends('layouts.dashboard')

@section('title', 'Modération des Avis - SenPME')
@section('page-title', 'Modération des Avis Clients')

@section('sidebar')
    <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a>
    <a class="nav-link" href="{{ route('admin.pmes') }}"><i class="fa-solid fa-people-group"></i> Gérer les PME</a>
    <a class="nav-link" href="{{ route('admin.services') }}"><i class="fa-solid fa-briefcase"></i> Modération des Services</a>
    <a class="nav-link active" href="{{ route('admin.reviews') }}"><i class="fa-regular fa-comment-dots"></i> Modération des Avis</a>
    <a class="nav-link" href="{{ route('admin.clients') }}"><i class="fa-solid fa-users"></i> Utilisateurs (Clients)</a>
    <a class="nav-link" href="{{ route('admin.reports') }}"><i class="fa-solid fa-shield-halved"></i> Signalements</a>
@endsection

@section('content')
{{-- Filtres de recherche des avis --}}
<div class="stat-card d-block mb-4 p-3">
    <form method="GET" action="{{ route('admin.reviews') }}" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Rechercher par client, PME ou commentaire..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="rating" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Toutes les notes</option>
                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 étoiles)</option>
                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ (4 étoiles)</option>
                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ (3 étoiles)</option>
                <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>⭐⭐ (2 étoiles)</option>
                <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>⭐ (1 étoile)</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="replied" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Tous les avis (réponse PME)</option>
                <option value="yes" {{ request('replied') === 'yes' ? 'selected' : '' }}>Avec réponse de la PME</option>
                <option value="no" {{ request('replied') === 'no' ? 'selected' : '' }}>Sans réponse</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary text-white flex-grow-1">Filtrer</button>
            <a href="{{ route('admin.reviews') }}" class="btn btn-sm btn-outline-secondary" title="Réinitialiser"><i class="fa-solid fa-rotate-left"></i></a>
        </div>
    </form>
</div>

<div class="stat-card d-block p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Client</th>
                    <th>Entreprise (PME)</th>
                    <th>Note</th>
                    <th>Commentaire & Réponse</th>
                    <th>Date</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>
                            <strong>{{ $review->client->name ?? 'Client supprimé' }}</strong>
                            <div class="text-muted small">{{ $review->client->email ?? '' }}</div>
                        </td>
                        <td>
                            @if ($review->pme)
                                <a href="{{ route('pme.show', $review->pme) }}" target="_blank" class="fw-bold text-decoration-none">
                                    {{ $review->pme->company_name }} <i class="fa-solid fa-arrow-up-right-from-square small ms-1"></i>
                                </a>
                                <div class="text-muted small">{{ $review->pme->sector }}</div>
                            @else
                                <span class="text-muted">PME supprimée</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-warning small" style="white-space: nowrap;">
                                @for ($i = 0; $i < 5; $i++)
                                    <i class="fa-{{ $i < $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                                @endfor
                                <span class="fw-bold text-dark ms-1">({{ $review->rating }}/5)</span>
                            </div>
                        </td>
                        <td>
                            <p class="mb-1 text-dark small">{{ $review->comment ?: 'Aucun commentaire textuel' }}</p>
                            @if ($review->reply)
                                <div class="p-2 rounded bg-light border-start border-3 small text-muted" style="border-color: var(--primary-color) !important;">
                                    <strong>Réponse PME :</strong> {{ $review->reply }}
                                </div>
                            @endif
                        </td>
                        <td class="text-muted small" style="white-space: nowrap;">
                            {{ $review->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                                  onsubmit="return confirm('Supprimer définitivement cet avis ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer cet avis">
                                    <i class="fa-solid fa-trash me-1"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fa-regular fa-comment-dots fs-2 mb-2 opacity-50 d-block"></i>
                            Aucun avis ne correspond à votre filtre.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $reviews->appends(request()->query())->links() }}</div>
@endsection
