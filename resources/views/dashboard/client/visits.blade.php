@extends('layouts.dashboard')

@section('title', 'PME Consultées - SenPME')
@section('page-title', 'PME Consultées')

@section('sidebar')
    <a class="nav-link" href="{{ route('dashboard.client') }}"><i class="fa-solid fa-house"></i> Mon Espace</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-magnifying-glass"></i> Chercher une PME</a>
    <a class="nav-link" href="{{ route('client.requests') }}"><i class="fa-solid fa-calendar-check"></i> Mes Demandes</a>
    <a class="nav-link" href="{{ route('favorites.index') }}"><i class="fa-regular fa-heart"></i> Mes Favoris</a>
    <a class="nav-link active" href="{{ route('visits.index') }}"><i class="fa-solid fa-clock-rotate-left"></i> PME Consultées</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-comment"></i> Mes Messages</a>
@endsection

@section('content')
<div class="row g-3">
    @forelse ($visits as $visit)
        @php $pme = $visit->pme; @endphp
        @if ($pme)
            <div class="col-md-4">
                <div class="stat-card d-block">
                    <div class="d-flex align-items-center mb-2">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($pme->company_name) }}&background=008B8B&color=fff"
                             class="rounded-circle me-2" width="45" height="45" alt="{{ $pme->company_name }}">
                        <div>
                            <h6 class="fw-bold mb-0">{{ $pme->company_name }}</h6>
                            <span class="badge bg-light text-dark">{{ $pme->sector }}</span>
                        </div>
                    </div>
                    <p class="text-muted small mb-3">
                        <i class="fa-regular fa-clock me-1"></i>
                        Consultée le {{ $visit->visited_at->format('d/m/Y à H:i') }}
                    </p>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('pme.show', $pme) }}" class="btn btn-sm btn-outline-primary">Revoir le profil</a>
                        <form method="POST" action="{{ route('visits.destroy', $visit) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="fa-solid fa-xmark me-1"></i>Retirer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @empty
        <div class="text-center text-muted py-5">
            <i class="fa-regular fa-eye fs-1 mb-3 opacity-50"></i>
            <p>Vous n'avez encore consulté aucune PME.</p>
            <a href="{{ route('recherche') }}" class="btn btn-primary text-white">Explorer les PME</a>
        </div>
    @endforelse
</div>
@endsection
