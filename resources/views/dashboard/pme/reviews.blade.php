@extends('layouts.dashboard')

@section('title', 'Avis Reçus - SenPME')
@section('page-title', 'Avis Reçus')

@section('sidebar')
    <a class="nav-link" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
    <a class="nav-link" href="{{ route('pme.requests') }}"><i class="fa-solid fa-inbox"></i> Demandes de service</a>
    <a class="nav-link" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
    <a class="nav-link active" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
@endsection

@section('content')
<p class="text-warning fw-bold mb-4">
    Note moyenne : {{ $pme->averageRating() }}/5 sur {{ $pme->reviewsCount() }} avis
</p>

@forelse ($pme->reviews as $review)
    <div class="stat-card d-block mb-3">
        <strong>{{ $review->client->name }}</strong>
        <div class="text-warning small mb-1">
            @for ($i = 0; $i < 5; $i++)
                <i class="fa-{{ $i < $review->rating ? 'solid' : 'regular' }} fa-star"></i>
            @endfor
        </div>
        <p class="text-muted small mb-2">{{ $review->comment }}</p>

        @if ($review->reply)
            <div class="border-start border-3 ps-2 mb-2" style="border-color: var(--primary-color) !important;">
                <p class="small fw-bold mb-0">Votre réponse :</p>
                <p class="small text-muted mb-0">{{ $review->reply }}</p>
            </div>
        @else
            <form method="POST" action="{{ route('reviews.reply', $review) }}" class="mt-2">
                @csrf
                <textarea name="reply" class="form-control form-control-sm mb-2" rows="2" placeholder="Répondre à cet avis..." required></textarea>
                <button type="submit" class="btn btn-sm btn-outline-primary">Publier ma réponse</button>
            </form>
        @endif
    </div>
@empty
    <p class="text-muted text-center py-5">Vous n'avez pas encore reçu d'avis.</p>
@endforelse
@endsection
