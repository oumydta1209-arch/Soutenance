@extends('layouts.dashboard')

@section('title', 'Gérer les PME - SenPME')
@section('page-title', 'Gérer les PME')

@section('sidebar')
    <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a>
    <a class="nav-link active" href="{{ route('admin.pmes') }}"><i class="fa-solid fa-people-group"></i> Gérer les PME</a>
    <a class="nav-link" href="{{ route('admin.services') }}"><i class="fa-solid fa-briefcase"></i> Modération des Services</a>
    <a class="nav-link" href="{{ route('admin.reviews') }}"><i class="fa-regular fa-comment-dots"></i> Modération des Avis</a>
    <a class="nav-link" href="{{ route('admin.clients') }}"><i class="fa-solid fa-users"></i> Utilisateurs (Clients)</a>
    <a class="nav-link" href="{{ route('admin.reports') }}"><i class="fa-solid fa-shield-halved"></i> Signalements</a>
@endsection

@section('content')
<div class="stat-card d-block">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Entreprise</th>
                    <th>Email</th>
                    <th>Secteur</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->pme->sector ?? '—' }}</td>
                        <td>
                            @if ($user->status === 'active')
                                <span class="badge bg-success">Actif</span>
                            @elseif ($user->status === 'pending')
                                <span class="badge bg-warning text-dark">En attente</span>
                            @else
                                <span class="badge bg-danger">Suspendu</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                @if ($user->status !== 'active')
                                    <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="fa-solid fa-check me-1"></i>Valider
                                        </button>
                                    </form>
                                @endif
                                @if ($user->status !== 'suspended')
                                    <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-warning">
                                            <i class="fa-solid fa-ban me-1"></i>Suspendre
                                        </button>
                                    </form>
                                @endif
                                @if ($user->status === 'pending')
                                    <form method="POST" action="{{ route('admin.users.reject', $user) }}"
                                          onsubmit="return promptRejectReason(this);">
                                        @csrf
                                        <input type="hidden" name="reason">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fa-solid fa-xmark me-1"></i>Refuser
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                      onsubmit="return confirm('Supprimer définitivement ce compte ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucune PME pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $users->links() }}</div>

<script>
    function promptRejectReason(form) {
        const reason = prompt("Motif du refus (sera visible par la PME) :");
        if (!reason || reason.trim() === '') {
            return false; // annule l'envoi si aucun motif n'est saisi
        }
        form.querySelector('[name="reason"]').value = reason;
        return true;
    }
</script>
@endsection
