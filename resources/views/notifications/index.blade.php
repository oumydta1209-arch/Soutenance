@extends(auth()->user()->isAdmin() || auth()->user()->isPme() || auth()->user()->role === 'client' ? 'layouts.dashboard' : 'layouts.app')

@section('title', 'Centre de notifications - SenPME')
@section('page-title', 'Centre de notifications')

@section('sidebar')
    @if (auth()->user()->isAdmin())
        <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a>
        <a class="nav-link" href="{{ route('admin.pmes') }}"><i class="fa-solid fa-people-group"></i> Gérer les PME</a>
        <a class="nav-link" href="{{ route('admin.reviews') }}"><i class="fa-regular fa-comment-dots"></i> Modération des Avis</a>
        <a class="nav-link" href="{{ route('admin.clients') }}"><i class="fa-solid fa-users"></i> Utilisateurs</a>
        <a class="nav-link" href="{{ route('admin.reports') }}"><i class="fa-solid fa-shield-halved"></i> Signalements</a>
    @elseif (auth()->user()->isPme())
        <a class="nav-link" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
        <a class="nav-link" href="{{ route('pme.requests') }}"><i class="fa-solid fa-inbox"></i> Demandes de service</a>
        <a class="nav-link" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
        <a class="nav-link" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
        <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
    @else
        <a class="nav-link" href="{{ route('dashboard.client') }}"><i class="fa-solid fa-house"></i> Mon Espace</a>
        <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-magnifying-glass"></i> Chercher une PME</a>
        <a class="nav-link" href="{{ route('client.requests') }}"><i class="fa-solid fa-calendar-check"></i> Mes Demandes</a>
        <a class="nav-link" href="{{ route('favorites.index') }}"><i class="fa-regular fa-heart"></i> Mes Favoris</a>
        <a class="nav-link" href="{{ route('visits.index') }}"><i class="fa-solid fa-clock-rotate-left"></i> PME Consultées</a>
    @endif
@endsection

@section('content')
<div class="stat-card d-block p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="d-flex gap-2">
            <a href="{{ route('notifications.index', ['filter' => 'all']) }}" class="btn btn-sm {{ $filter === 'all' ? 'btn-primary text-white' : 'btn-outline-secondary' }}">
                Toutes ({{ auth()->user()->notifications()->count() }})
            </a>
            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="btn btn-sm {{ $filter === 'unread' ? 'btn-primary text-white' : 'btn-outline-secondary' }}">
                Non lues ({{ $unreadCount }})
            </a>
        </div>

        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-check-double me-1"></i> Tout marquer comme lu
                </button>
            </form>
        @endif
    </div>

    <div class="list-group list-group-flush">
        @forelse ($notifications as $notification)
            @php
                $data = $notification->data ?? [];
                $isUnread = $notification->read_at === null;
            @endphp
            <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-start border-bottom {{ $isUnread ? 'bg-light rounded px-3' : '' }}">
                <div class="d-flex align-items-start gap-3">
                    <div class="mt-1">
                        @if ($isUnread)
                            <span class="badge rounded-pill bg-primary p-1"><span class="visually-hidden">Non lu</span></span>
                        @else
                            <i class="fa-regular fa-bell text-muted"></i>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('notifications.readAndRedirect', $notification->id) }}" class="text-decoration-none text-dark fw-bold d-block mb-1">
                            {{ $data['message'] ?? 'Nouvelle notification' }}
                        </a>
                        @if (!empty($data['details']))
                            <p class="text-muted small mb-1">{{ $data['details'] }}</p>
                        @endif
                        <span class="text-muted small">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('notifications.readAndRedirect', $notification->id) }}" class="btn btn-sm btn-outline-primary">
                        Voir <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                    <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}" onsubmit="return confirm('Supprimer cette notification ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-link text-danger p-1" title="Supprimer">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="fa-regular fa-bell-slash fs-1 mb-3 opacity-50"></i>
                <p class="mb-0">Aucune notification à afficher.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->appends(request()->query())->links() }}
    </div>
</div>
@endsection

