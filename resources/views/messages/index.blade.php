@extends('layouts.dashboard')

@section('title', 'Mes Messages - SenPME')
@section('page-title', 'Mes Messages')

@section('sidebar')
    @if (auth()->user()->role === 'pme')
        <a class="nav-link" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
        <a class="nav-link" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
        <a class="nav-link" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
        <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
        <a class="nav-link active" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
    @else
        <a class="nav-link" href="{{ route('dashboard.client') }}"><i class="fa-solid fa-house"></i> Mon Espace</a>
        <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-magnifying-glass"></i> Chercher une PME</a>
        <a class="nav-link" href="{{ route('favorites.index') }}"><i class="fa-regular fa-heart"></i> Mes Favoris</a>
        <a class="nav-link" href="{{ route('visits.index') }}"><i class="fa-solid fa-magnifying-glass"></i> PME Consultées</a>
        <a class="nav-link active" href="{{ route('messages.index') }}"><i class="fa-regular fa-comment"></i> Mes Messages</a>
    @endif
@endsection

@section('content')
@forelse ($messages as $interlocutorId => $conversation)
    @php $interlocutor = \App\Models\User::find($interlocutorId); @endphp
    @if ($interlocutor)
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white fw-bold">
                <i class="fa-solid fa-user me-2"></i>{{ $interlocutor->name }}
            </div>
            <div class="card-body" style="max-height: 250px; overflow-y: auto;">
                @foreach ($conversation->sortBy('created_at') as $message)
                    <div class="mb-2 {{ $message->sender_id === auth()->id() ? 'text-end' : '' }}">
                        <span class="badge {{ $message->sender_id === auth()->id() ? 'bg-primary' : 'bg-light text-dark' }} p-2">
                            {{ $message->content }}
                        </span>
                        <div class="text-muted" style="font-size: 0.7rem;">{{ $message->created_at->format('d/m H:i') }}</div>
                    </div>
                @endforeach
            </div>
            <div class="card-footer bg-white">
                <form method="POST" action="{{ route('messages.store') }}" class="d-flex gap-2">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $interlocutor->id }}">
                    <input type="text" name="content" class="form-control" placeholder="Répondre..." required>
                    <button type="submit" class="btn btn-primary text-white">Envoyer</button>
                </form>
            </div>
        </div>
    @endif
@empty
    <div class="text-center text-muted py-5">
        <i class="fa-regular fa-envelope fs-1 mb-3 opacity-50"></i>
        <p>Vous n'avez aucune conversation pour le moment.</p>
        <a href="{{ route('recherche') }}" class="btn btn-primary text-white">Trouver une PME à contacter</a>
    </div>
@endforelse
@endsection
