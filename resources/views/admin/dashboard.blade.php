@extends('layouts.dashboard')

@section('title', 'Administration - SenPME')
@section('page-title', "Vue d'ensemble de la Plateforme")

@section('sidebar')
    <a class="nav-link active" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a>
    <a class="nav-link" href="{{ route('admin.pmes') }}"><i class="fa-solid fa-people-group"></i> Gérer les PME</a>
    <a class="nav-link" href="{{ route('admin.services') }}"><i class="fa-solid fa-briefcase"></i> Modération des Services</a>
    <a class="nav-link" href="{{ route('admin.reviews') }}"><i class="fa-regular fa-comment-dots"></i> Modération des Avis</a>
    <a class="nav-link" href="{{ route('admin.clients') }}"><i class="fa-solid fa-users"></i> Utilisateurs (Clients)</a>
    <a class="nav-link" href="{{ route('admin.reports') }}">
        <i class="fa-solid fa-shield-halved"></i> Signalements
        @if (isset($pendingReportsCount) && $pendingReportsCount > 0)
            <span class="badge bg-danger ms-auto">{{ $pendingReportsCount }}</span>
        @endif
    </a>
@endsection

@push('styles')
<style>
    .admin-analytics-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        padding: 1.5rem;
    }
    .chart-container-lg {
        position: relative;
        height: 320px;
        width: 100%;
    }
    .chart-container-sm {
        position: relative;
        height: 240px;
        width: 100%;
    }
    .badge-trend {
        font-size: 0.75rem;
        padding: 0.35rem 0.6rem;
        border-radius: 20px;
        font-weight: 600;
    }
    .status-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 6px;
    }
</style>
@endpush

@section('content')

{{-- Rangée 1 : KPIs Principaux --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.pmes') }}" class="stat-link text-decoration-none">
            <div class="stat-card h-100">
                <div class="stat-icon" style="background:#e8f5e9; color:#2e7d32;"><i class="fa-solid fa-store"></i></div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Total PME</span>
                        @if($pendingCount > 0)
                            <span class="badge bg-warning text-dark small">{{ $pendingCount }} à valider</span>
                        @endif
                    </div>
                    <div class="fs-4 fw-bold text-dark">{{ $totalPmes }}</div>
                    <span class="text-muted" style="font-size:0.75rem;">Entreprises inscrites</span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.clients') }}" class="stat-link text-decoration-none">
            <div class="stat-card h-100">
                <div class="stat-icon" style="background:#e0f2fe; color:#0369a1;"><i class="fa-solid fa-users"></i></div>
                <div class="flex-grow-1">
                    <div class="text-muted small">Clients Inscrits</div>
                    <div class="fs-4 fw-bold text-dark">{{ $totalClients }}</div>
                    <span class="text-muted" style="font-size:0.75rem;">Particuliers actifs</span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.services') }}" class="stat-link text-decoration-none">
            <div class="stat-card h-100">
                <div class="stat-icon" style="background:#f3e8ff; color:#7e22ce;"><i class="fa-solid fa-briefcase"></i></div>
                <div class="flex-grow-1">
                    <div class="text-muted small">Services & Prestations</div>
                    <div class="fs-4 fw-bold text-dark">{{ $servicesCount }}</div>
                    <span class="text-muted" style="font-size:0.75rem;">Offres publiées</span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="stat-icon" style="background:#fff7ed; color:#ea580c;"><i class="fa-solid fa-bolt"></i></div>
            <div class="flex-grow-1">
                <div class="text-muted small">Demandes de Service</div>
                <div class="fs-4 fw-bold text-dark">{{ $serviceRequestsCount }}</div>
                <span class="badge bg-light text-success border small" style="font-size:0.7rem;">{{ $globalConversionRate }}% conversion</span>
            </div>
        </div>
    </div>
</div>

{{-- Rangée 2 : GRANDES COURBES ANALYTIQUES (Modélisation de la dynamique) --}}
<div class="row g-4 mb-4">
    {{-- Courbe 1 : Évolution de la Croissance (PME vs Clients vs Demandes) --}}
    <div class="col-lg-8">
        <div class="admin-analytics-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-1">
                        <i class="fa-solid fa-chart-line text-primary me-2"></i>Courbes d'Évolution & Activité Mensuelle
                    </h6>
                    <p class="text-muted small mb-0">Progression des inscriptions et des flux de demandes sur les 6 derniers mois</p>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-light text-primary border small"><span class="status-dot" style="background:#0d7674;"></span>Clients</span>
                    <span class="badge bg-light text-dark border small"><span class="status-dot" style="background:#2563eb;"></span>PME</span>
                    <span class="badge bg-light text-dark border small"><span class="status-dot" style="background:#f59e0b;"></span>Demandes</span>
                </div>
            </div>

            <div class="chart-container-lg">
                <canvas id="platformGrowthChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Courbe 2 & Camembert : Distribution et Statuts des Demandes --}}
    <div class="col-lg-4">
        <div class="admin-analytics-card h-100">
            <h6 class="fw-bold text-dark mb-1">
                <i class="fa-solid fa-chart-pie text-primary me-2"></i>Statuts des Demandes
            </h6>
            <p class="text-muted small mb-3">Répartition des {{ $serviceRequestsCount }} demandes enregistrées</p>

            <div class="chart-container-sm mb-2">
                <canvas id="requestsStatusDoughnut"></canvas>
            </div>

            <div class="row g-1 text-center small mt-1">
                <div class="col-4 border-end">
                    <span class="text-muted d-block" style="font-size:0.7rem;">En attente</span>
                    <strong class="text-warning">{{ $requestsByStatus['pending'] }}</strong>
                </div>
                <div class="col-4 border-end">
                    <span class="text-muted d-block" style="font-size:0.7rem;">En cours / Acceptées</span>
                    <strong class="text-primary">{{ $requestsByStatus['accepted'] + $requestsByStatus['in_progress'] }}</strong>
                </div>
                <div class="col-4">
                    <span class="text-muted d-block" style="font-size:0.7rem;">Terminées</span>
                    <strong class="text-success">{{ $requestsByStatus['completed'] }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Rangée 3 : Courbe d'Audience et Trafic + Top Secteurs & Régions --}}
<div class="row g-4 mb-4">
    {{-- Courbe d'audience globale (Visites et consultations) --}}
    <div class="col-lg-6">
        <div class="admin-analytics-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold text-dark mb-1">
                        <i class="fa-solid fa-eye text-primary me-2"></i>Courbe d'Audience & Visites de Profils
                    </h6>
                    <p class="text-muted small mb-0">Total : <strong>{{ $totalVisits }}</strong> consultations de fiches PME</p>
                </div>
            </div>

            <div class="chart-container-sm">
                <canvas id="audienceCurveChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Top Secteurs & Répartition Régionale --}}
    <div class="col-lg-6">
        <div class="admin-analytics-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-layer-group text-primary me-2"></i>Top Secteurs & Régions
                </h6>
                <span class="badge bg-light text-muted border small">{{ count($topSectors) }} secteurs clés</span>
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <span class="text-muted small fw-bold d-block mb-2"><i class="fa-solid fa-briefcase text-primary me-1"></i>Par Secteur</span>
                    @php $totalP = max($totalPmes, 1); @endphp
                    @forelse ($topSectors->take(4) as $sector)
                        @php $pct = round(($sector->total / $totalP) * 100); @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1" style="font-size:0.78rem;">
                                <span class="fw-semibold text-truncate" style="max-width: 130px;">{{ $sector->sector }}</span>
                                <span class="text-muted">{{ $sector->total }} ({{ $pct }}%)</span>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar" style="width: {{ $pct }}%; background-color: var(--primary-color);"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Aucun secteur renseigné.</p>
                    @endforelse
                </div>

                <div class="col-sm-6">
                    <span class="text-muted small fw-bold d-block mb-2"><i class="fa-solid fa-map-location-dot text-info me-1"></i>Par Région</span>
                    @forelse ($topRegions->take(4) as $reg)
                        @php $pct = round(($reg->total / $totalP) * 100); @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1" style="font-size:0.78rem;">
                                <span class="fw-semibold text-truncate" style="max-width: 130px;">{{ $reg->region }}</span>
                                <span class="text-muted">{{ $reg->total }} ({{ $pct }}%)</span>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-info" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Aucune région renseignée.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Rangée 4 : Activité Récente en Direct --}}
<div class="row g-4">
    <div class="col-md-6">
        <div class="admin-analytics-card h-100">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-user-plus text-primary me-2"></i>Dernières Inscriptions</h6>
            @forelse ($recentUsers as $user)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div class="d-flex align-items-center gap-2">
                        @if ($user->avatar)
                            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="rounded-circle" style="width:34px;height:34px;object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-light border text-primary fw-bold d-flex align-items-center justify-content-center" style="width:34px;height:34px;font-size:0.8rem;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <span class="badge bg-light text-dark border ms-1" style="font-size:0.7rem;">{{ $user->role === 'pme' ? 'PME' : 'Client' }}</span>
                            <div class="text-muted small" style="font-size:0.75rem;">{{ $user->email }}</div>
                        </div>
                    </div>
                    <span class="text-muted small">{{ $user->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-muted mb-0 small">Aucune inscription récente.</p>
            @endforelse
        </div>
    </div>

    <div class="col-md-6">
        <div class="admin-analytics-card h-100">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-calendar-check text-primary me-2"></i>Flux des Demandes de Prestation</h6>
            @forelse ($recentRequests as $req)
                @php $badge = $req->statusBadge(); @endphp
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <span class="badge bg-{{ $badge['color'] }} small mb-1">{{ $badge['label'] }}</span>
                        <div class="small fw-bold">{{ $req->user->name }} ➔ {{ $req->pme->company_name }}</div>
                        <div class="text-muted small" style="font-size:0.75rem;">{{ $req->service ? $req->service->title : 'Prestation' }}</div>
                    </div>
                    <span class="text-muted small">{{ $req->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-muted mb-0 small">Aucune demande enregistrée.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- Chart.js pour le tracé des courbes --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthsLabels = @json($monthsLabels);
    const monthlyClients = @json($monthlyClients);
    const monthlyPmes = @json($monthlyPmes);
    const monthlyRequests = @json($monthlyRequests);
    const monthlyVisits = @json($monthlyVisits);
    const requestsByStatus = @json($requestsByStatus);

    // ==========================================
    // 1. COURBE D'ÉVOLUTION & CROISSANCE GLOBALE
    // ==========================================
    const ctxGrowth = document.getElementById('platformGrowthChart').getContext('2d');
    
    // Dégradé pour les clients (Teal)
    const gradientClient = ctxGrowth.createLinearGradient(0, 0, 0, 300);
    gradientClient.addColorStop(0, 'rgba(13, 118, 116, 0.25)');
    gradientClient.addColorStop(1, 'rgba(13, 118, 116, 0.00)');

    // Dégradé pour les demandes (Amber)
    const gradientReq = ctxGrowth.createLinearGradient(0, 0, 0, 300);
    gradientReq.addColorStop(0, 'rgba(245, 158, 11, 0.22)');
    gradientReq.addColorStop(1, 'rgba(245, 158, 11, 0.00)');

    new Chart(ctxGrowth, {
        type: 'line',
        data: {
            labels: monthsLabels,
            datasets: [
                {
                    label: 'Nouveaux Clients',
                    data: monthlyClients,
                    borderColor: '#0d7674',
                    backgroundColor: gradientClient,
                    tension: 0.38,
                    fill: true,
                    borderWidth: 3,
                    pointBackgroundColor: '#0d7674',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                },
                {
                    label: 'Nouvelles PME',
                    data: monthlyPmes,
                    borderColor: '#2563eb',
                    backgroundColor: 'transparent',
                    tension: 0.38,
                    borderWidth: 2.5,
                    borderDash: [5, 5],
                    pointBackgroundColor: '#2563eb',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Demandes de service',
                    data: monthlyRequests,
                    borderColor: '#f59e0b',
                    backgroundColor: gradientReq,
                    tension: 0.38,
                    fill: true,
                    borderWidth: 3,
                    pointBackgroundColor: '#f59e0b',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        font: { size: 11, family: "'Segoe UI', sans-serif" }
                    }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 10,
                    cornerRadius: 8,
                    usePointStyle: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { precision: 0, font: { size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 } }
                }
            }
        }
    });

    // ==========================================
    // 2. CAMEMBERT / DOUGHNUT STATUTS DEMANDES
    // ==========================================
    const ctxStatus = document.getElementById('requestsStatusDoughnut').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['En attente', 'Acceptées', 'En cours', 'Terminées', 'Refusées'],
            datasets: [{
                data: [
                    requestsByStatus.pending || 0,
                    requestsByStatus.accepted || 0,
                    requestsByStatus.in_progress || 0,
                    requestsByStatus.completed || 0,
                    requestsByStatus.refused || 0
                ],
                backgroundColor: [
                    '#f59e0b', // warning
                    '#0284c7', // info / bleu
                    '#8b5cf6', // violet
                    '#10b981', // vert success
                    '#ef4444'  // rouge danger
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 10,
                        usePointStyle: true,
                        font: { size: 10 }
                    }
                }
            },
            cutout: '68%'
        }
    });

    // ==========================================
    // 3. COURBE D'AUDIENCE & TRAFIC (Visites)
    // ==========================================
    const ctxAudience = document.getElementById('audienceCurveChart').getContext('2d');
    
    const gradientAudience = ctxAudience.createLinearGradient(0, 0, 0, 200);
    gradientAudience.addColorStop(0, 'rgba(37, 99, 235, 0.25)');
    gradientAudience.addColorStop(1, 'rgba(37, 99, 235, 0.00)');

    new Chart(ctxAudience, {
        type: 'line',
        data: {
            labels: monthsLabels,
            datasets: [{
                label: 'Vues de profils / Consultations',
                data: monthlyVisits,
                borderColor: '#2563eb',
                backgroundColor: gradientAudience,
                tension: 0.42,
                fill: true,
                borderWidth: 3,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { precision: 0, font: { size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 } }
                }
            }
        }
    });
});
</script>
@endpush
