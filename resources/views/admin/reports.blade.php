@extends('layouts.dashboard')

@section('title', 'Modération des Signalements - SenPME')
@section('page-title', 'Modération des Signalements')

@section('sidebar')
    <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a>
    <a class="nav-link" href="{{ route('admin.pmes') }}"><i class="fa-solid fa-people-group"></i> Gérer les PME</a>
    <a class="nav-link" href="{{ route('admin.services') }}"><i class="fa-solid fa-briefcase"></i> Modération des Services</a>
    <a class="nav-link" href="{{ route('admin.reviews') }}"><i class="fa-regular fa-comment-dots"></i> Modération des Avis</a>
    <a class="nav-link" href="{{ route('admin.clients') }}"><i class="fa-solid fa-users"></i> Utilisateurs (Clients)</a>
    <a class="nav-link active" href="{{ route('admin.reports') }}">
        <i class="fa-solid fa-shield-halved"></i> Signalements
        @if ($counts['pending'] > 0)
            <span class="badge bg-danger ms-auto">{{ $counts['pending'] }}</span>
        @endif
    </a>
@endsection

@section('content')
{{-- Filtres --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.reports') }}" class="btn btn-sm {{ !$status ? 'btn-primary text-white' : 'btn-light border' }}">
            Tous ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.reports', ['status' => 'pending', 'type' => $type]) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-warning text-dark' : 'btn-light border' }}">
            En attente ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.reports', ['status' => 'in_progress', 'type' => $type]) }}" class="btn btn-sm {{ $status === 'in_progress' ? 'btn-info text-white' : 'btn-light border' }}">
            En cours ({{ $counts['in_progress'] }})
        </a>
        <a href="{{ route('admin.reports', ['status' => 'resolved', 'type' => $type]) }}" class="btn btn-sm {{ $status === 'resolved' ? 'btn-success text-white' : 'btn-light border' }}">
            Traités ({{ $counts['resolved'] }})
        </a>
        <a href="{{ route('admin.reports', ['status' => 'dismissed', 'type' => $type]) }}" class="btn btn-sm {{ $status === 'dismissed' ? 'btn-secondary text-white' : 'btn-light border' }}">
            Rejetés ({{ $counts['dismissed'] }})
        </a>
    </div>

    <div class="d-flex gap-2 align-items-center">
        <span class="small text-muted">Filtrer par type :</span>
        <select class="form-select form-select-sm" onchange="location.href=this.value" style="width: auto;">
            <option value="{{ route('admin.reports', ['status' => $status]) }}" {{ !$type ? 'selected' : '' }}>Tous les types</option>
            <option value="{{ route('admin.reports', ['status' => $status, 'type' => 'pme']) }}" {{ $type === 'pme' ? 'selected' : '' }}>PME / Profils</option>
            <option value="{{ route('admin.reports', ['status' => $status, 'type' => 'service']) }}" {{ $type === 'service' ? 'selected' : '' }}>Services</option>
            <option value="{{ route('admin.reports', ['status' => $status, 'type' => 'review']) }}" {{ $type === 'review' ? 'selected' : '' }}>Avis clients</option>
        </select>
    </div>
</div>

<div class="stat-card d-block p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Type & Contenu ciblé</th>
                    <th>Signalé par</th>
                    <th>Motif & Description</th>
                    <th>Statut</th>
                    <th class="text-end">Actions de modération</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    @php $badge = $report->statusBadge(); @endphp
                    <tr>
                        <td class="small text-muted" style="white-space: nowrap;">
                            {{ $report->created_at->format('d/m/Y') }}<br>
                            <span class="text-muted">{{ $report->created_at->format('H:i') }}</span>
                        </td>
                        <td>
                            <span class="badge bg-secondary mb-1">{{ $report->targetTypeLabel() }}</span>
                            @if ($report->reportable)
                                @if ($report->reportable instanceof \App\Models\Pme)
                                    <div>
                                        <a href="{{ route('pme.show', $report->reportable) }}" target="_blank" class="fw-bold text-decoration-none">
                                            {{ $report->reportable->company_name }} <i class="fa-solid fa-arrow-up-right-from-square small ms-1"></i>
                                        </a>
                                    </div>
                                @elseif ($report->reportable instanceof \App\Models\Service)
                                    <div>
                                        <strong>{{ $report->reportable->title }}</strong>
                                        <div class="small text-muted">de {{ $report->reportable->pme->company_name }}</div>
                                    </div>
                                @elseif ($report->reportable instanceof \App\Models\Review)
                                    <div>
                                        <span class="text-warning small">
                                            @for ($i = 0; $i < $report->reportable->rating; $i++) ★ @endfor
                                        </span>
                                        <div class="small text-muted">"{{ Str::limit($report->reportable->comment, 60) }}"</div>
                                    </div>
                                @endif
                            @else
                                <div class="text-danger small fst-italic">Contenu supprimé</div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $report->reporter->name ?? 'Utilisateur supprimé' }}</strong>
                            <div class="small text-muted">{{ $report->reporter->email ?? '' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-1">
                                {{ $report->reason }}
                            </span>
                            @if ($report->description)
                                <p class="small text-muted mb-0">{{ $report->description }}</p>
                            @endif
                            @if ($report->admin_notes)
                                <div class="mt-1 small text-primary">
                                    <i class="fa-solid fa-note-sticky me-1"></i> Note admin : {{ $report->admin_notes }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $badge['color'] }}">
                                <i class="fa-solid {{ $badge['icon'] }} me-1"></i> {{ $badge['label'] }}
                            </span>
                            @if ($report->resolvedBy)
                                <div class="small text-muted mt-1">Par {{ $report->resolvedBy->name }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    Modérer
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li><h6 class="dropdown-header">Mettre à jour le statut</h6></li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.reports.updateStatus', $report) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="in_progress">
                                            <button type="submit" class="dropdown-item small"><i class="fa-solid fa-spinner me-2 text-info"></i>Marquer en cours</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.reports.updateStatus', $report) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="resolved">
                                            <button type="submit" class="dropdown-item small"><i class="fa-solid fa-check me-2 text-success"></i>Marquer comme traité</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.reports.updateStatus', $report) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="dismissed">
                                            <button type="submit" class="dropdown-item small"><i class="fa-solid fa-ban me-2 text-secondary"></i>Ignorer / Rejeter</button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header text-danger">Sanctions</h6></li>
                                    @if ($report->reportable)
                                        <li>
                                            <form method="POST" action="{{ route('admin.reports.deleteContent', $report) }}" onsubmit="return confirm('Confirmer la suppression / désactivation de ce contenu ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger small">
                                                    <i class="fa-solid fa-trash me-2"></i>Supprimer ce contenu
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.reports.suspendUser', $report) }}" onsubmit="return confirm('Suspendre le compte de l’auteur de ce contenu ?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="dropdown-item text-danger small">
                                                    <i class="fa-solid fa-user-slash me-2"></i>Suspendre le compte auteur
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-shield-check fs-1 mb-2 text-success opacity-50"></i>
                            <p class="mb-0">Aucun signalement correspondant.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $reports->withQueryString()->links() }}
</div>
@endsection

