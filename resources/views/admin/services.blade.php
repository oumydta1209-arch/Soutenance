@extends('layouts.dashboard')

@section('title', 'Modération des Services - SenPME')
@section('page-title', 'Modération des Services & Prestations')

@section('sidebar')
    <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a>
    <a class="nav-link" href="{{ route('admin.pmes') }}"><i class="fa-solid fa-people-group"></i> Gérer les PME</a>
    <a class="nav-link active" href="{{ route('admin.services') }}"><i class="fa-solid fa-briefcase"></i> Modération des Services</a>
    <a class="nav-link" href="{{ route('admin.reviews') }}"><i class="fa-regular fa-comment-dots"></i> Modération des Avis</a>
    <a class="nav-link" href="{{ route('admin.clients') }}"><i class="fa-solid fa-users"></i> Utilisateurs (Clients)</a>
    <a class="nav-link" href="{{ route('admin.reports') }}"><i class="fa-solid fa-shield-halved"></i> Signalements</a>
@endsection

@section('content')
{{-- Cartes de synthèse --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e0f2fe; color:#0369a1;"><i class="fa-solid fa-briefcase"></i></div>
            <div>
                <div class="text-muted small">Total Services</div>
                <div class="fs-4 fw-bold">{{ $counts['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7; color:#15803d;"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <div class="text-muted small">Disponibles</div>
                <div class="fs-4 fw-bold text-success">{{ $counts['available'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7; color:#b45309;"><i class="fa-solid fa-calendar-check"></i></div>
            <div>
                <div class="text-muted small">Sur RDV</div>
                <div class="fs-4 fw-bold text-warning">{{ $counts['on_appointment'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2; color:#b91c1c;"><i class="fa-solid fa-circle-xmark"></i></div>
            <div>
                <div class="text-muted small">Indisponibles</div>
                <div class="fs-4 fw-bold text-danger">{{ $counts['unavailable'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Filtres de recherche --}}
<div class="stat-card d-block mb-4 p-3">
    <form method="GET" action="{{ route('admin.services') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Rechercher par titre, description ou PME..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="availability" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Tous les statuts de disponibilité</option>
                <option value="available" {{ request('availability') === 'available' ? 'selected' : '' }}>🟢 Disponible immédiatement</option>
                <option value="on_appointment" {{ request('availability') === 'on_appointment' ? 'selected' : '' }}>🟡 Sur rendez-vous</option>
                <option value="unavailable" {{ request('availability') === 'unavailable' ? 'selected' : '' }}>🔴 Indisponible</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-sm btn-primary text-white w-100">Filtrer</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.services') }}" class="btn btn-sm btn-outline-secondary w-100">Réinitialiser</a>
        </div>
    </form>
</div>

{{-- Tableau des services --}}
<div class="stat-card d-block p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Service & Illustration</th>
                    <th>Entreprise (PME)</th>
                    <th>Secteur</th>
                    <th>Prix</th>
                    <th>Disponibilité</th>
                    <th class="text-end">Actions de Modération</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    @php $badge = $service->availabilityBadge(); @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($service->image)
                                    <img src="{{ $service->image }}" alt="" class="rounded" style="width: 42px; height: 42px; object-fit: cover;">
                                @else
                                    <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 42px; height: 42px; font-size: 1.1rem;">
                                        <i class="fa-solid fa-briefcase"></i>
                                    </div>
                                @endif
                                <div>
                                    <strong class="text-dark d-block">{{ $service->title }}</strong>
                                    <span class="text-muted small">{{ Str::limit($service->description, 50) }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('pme.show', $service->pme) }}" target="_blank" class="fw-bold text-decoration-none">
                                {{ $service->pme->company_name ?? '—' }} <i class="fa-solid fa-arrow-up-right-from-square small ms-1"></i>
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $service->pme->sector ?? '—' }}</span>
                        </td>
                        <td>
                            @if ($service->price)
                                <span class="fw-bold text-dark">{{ number_format($service->price, 0, ',', ' ') }} FCFA</span>
                            @else
                                <span class="badge bg-success small">Sur devis</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.services.toggleAvailability', $service) }}">
                                @csrf
                                @method('PATCH')
                                <select name="availability" class="form-select form-select-sm" style="width: auto; font-size: 0.8rem;" onchange="this.form.submit()">
                                    <option value="available" {{ $service->availability === 'available' ? 'selected' : '' }}>🟢 Disponible</option>
                                    <option value="on_appointment" {{ $service->availability === 'on_appointment' ? 'selected' : '' }}>🟡 Sur RDV</option>
                                    <option value="unavailable" {{ $service->availability === 'unavailable' ? 'selected' : '' }}>🔴 Indisponible</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Supprimer définitivement ce service ?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer le service">
                                    <i class="fa-solid fa-trash me-1"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fa-solid fa-box-open fs-2 mb-2 opacity-50 d-block"></i>
                            Aucun service ne correspond à vos critères de recherche.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $services->appends(request()->query())->links() }}
</div>
@endsection

