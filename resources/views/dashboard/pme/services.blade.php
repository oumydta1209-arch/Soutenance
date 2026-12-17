@extends('layouts.dashboard')

@section('title', 'Mes Services - SenPME')
@section('page-title', 'Mes Services & Prestations')

@section('sidebar')
    <a class="nav-link" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
    <a class="nav-link" href="{{ route('pme.requests') }}"><i class="fa-solid fa-inbox"></i> Demandes de service</a>
    <a class="nav-link active" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
    <a class="nav-link" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
@endsection

@section('content')
<div class="row g-4">
    {{-- Formulaire de publication --}}
    <div class="col-lg-5">
        <div class="stat-card d-block p-4">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-plus-circle text-primary me-2"></i>Publier un nouveau service</h6>
            <p class="text-muted small mb-3">
                Secteur : <span class="badge bg-light text-primary border">{{ $pme->sector }}</span> — Formulaire adapté à votre métier.
            </p>
            <form method="POST" action="{{ route('services.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Titre du service <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="Ex: Installation climatiseur split 12000 BTU" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Description de la prestation <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Détaillez le déroulement, le matériel inclus, les conditions..." required></textarea>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Prix indicatif (FCFA)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="Ex: 25000">
                        <small class="text-muted" style="font-size:0.7rem;">Laisser vide si devis</small>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Disponibilité</label>
                        <select name="availability" class="form-select">
                            <option value="available" selected>🟢 Immédiat</option>
                            <option value="on_appointment">🟡 Sur RDV</option>
                            <option value="unavailable">🔴 Indisponible</option>
                        </select>
                    </div>
                </div>

                {{-- Image d'illustration --}}
                <div class="mb-3">
                    <label class="form-label small fw-bold">Photo / Illustration du service (Optionnel)</label>
                    <input type="file" name="image_file" class="form-control form-control-sm mb-1" accept="image/*">
                    <input type="url" name="image" class="form-control form-control-sm" placeholder="Ou coller une URL d'image...">
                </div>

                @include('dashboard.pme._dynamic_fields', ['extraFields' => $extraFields])

                <button type="submit" class="btn btn-primary text-white w-100 mt-2">
                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Publier le service
                </button>
            </form>
        </div>
    </div>

    {{-- Liste des services publiés --}}
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h6 class="fw-bold mb-0">Services publiés ({{ $pme->services->count() }})</h6>
            <div class="d-flex gap-2">
                <input type="text" id="serviceSearchInput" class="form-control form-control-sm" placeholder="Rechercher un service..." style="max-width: 220px;" oninput="filterServices()">
            </div>
        </div>

        <div id="servicesList">
            @forelse ($pme->services as $service)
                @php $badge = $service->availabilityBadge(); @endphp
                <div class="stat-card d-block mb-3 p-3 service-item-card" data-title="{{ strtolower($service->title) }}">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        @if ($service->image)
                            <img src="{{ $service->image }}" alt="{{ $service->title }}" class="rounded" style="width: 75px; height: 75px; object-fit: cover;" onerror="this.style.display='none';">
                        @endif
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <h6 class="fw-bold mb-0 text-dark">{{ $service->title }}</h6>
                                <span class="badge bg-{{ $badge['badge'] }} small">
                                    {{ $badge['emoji'] }} {{ $badge['label'] }}
                                </span>
                            </div>
                            <p class="text-muted small mb-2">{{ $service->description }}</p>

                            <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                                @if ($service->price)
                                    <span class="badge bg-light text-dark border fw-bold">{{ number_format($service->price, 0, ',', ' ') }} FCFA</span>
                                @else
                                    <span class="badge bg-success small">Sur devis</span>
                                @endif
                                <span class="badge bg-white text-muted border small">
                                    <i class="fa-solid fa-inbox me-1"></i> {{ $service->serviceRequests->count() }} demande(s)
                                </span>
                            </div>

                            @if (!empty($service->extra_fields))
                                <div class="small text-muted mb-2">
                                    @foreach ($service->extra_fields as $key => $value)
                                        @if ($value)
                                            <span class="badge bg-light text-dark border me-1 mb-1">
                                                {{ $extraFields[$key]['label'] ?? $key }} : {{ $value }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="d-flex flex-column gap-1">
                            <button class="btn btn-sm btn-outline-secondary" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#edit-service-{{ $service->id }}"
                                    title="Modifier">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form method="POST" action="{{ route('services.duplicate', $service) }}" title="Dupliquer">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                    <i class="fa-regular fa-copy"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('services.destroy', $service) }}"
                                  onsubmit="return confirm('Supprimer ce service ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100" title="Supprimer">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Formulaire d'édition plié --}}
                    <div class="collapse mt-3 pt-3 border-top" id="edit-service-{{ $service->id }}">
                        <h6 class="fw-bold small mb-2 text-primary">Modifier la prestation</h6>
                        <form method="POST" action="{{ route('services.update', $service) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <label class="form-label small text-muted fw-bold">Titre</label>
                                <input type="text" name="title" class="form-control form-control-sm" value="{{ $service->title }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small text-muted fw-bold">Description</label>
                                <textarea name="description" class="form-control form-control-sm" rows="2" required>{{ $service->description }}</textarea>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small text-muted fw-bold">Prix (FCFA)</label>
                                    <input type="number" step="0.01" name="price" class="form-control form-control-sm" value="{{ $service->price }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small text-muted fw-bold">Disponibilité</label>
                                    <select name="availability" class="form-select form-select-sm">
                                        <option value="available" {{ $service->availability === 'available' ? 'selected' : '' }}>🟢 Immédiat</option>
                                        <option value="on_appointment" {{ $service->availability === 'on_appointment' ? 'selected' : '' }}>🟡 Sur RDV</option>
                                        <option value="unavailable" {{ $service->availability === 'unavailable' ? 'selected' : '' }}>🔴 Indisponible</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small text-muted fw-bold">Changer la photo</label>
                                <input type="file" name="image_file" class="form-control form-control-sm mb-1" accept="image/*">
                                <input type="url" name="image" class="form-control form-control-sm" value="{{ $service->image }}" placeholder="Ou URL image...">
                            </div>

                            @include('dashboard.pme._dynamic_fields', ['extraFields' => $extraFields, 'values' => $service->extra_fields ?? []])

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="collapse" data-bs-target="#edit-service-{{ $service->id }}">Annuler</button>
                                <button type="submit" class="btn btn-sm btn-primary text-white">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-box-open fs-2 mb-2 opacity-50"></i>
                    <p class="mb-0">Vous n'avez publié aucun service pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function filterServices() {
        const query = document.getElementById('serviceSearchInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.service-item-card');
        cards.forEach(card => {
            const title = card.getAttribute('data-title') || '';
            card.style.display = title.includes(query) ? 'block' : 'none';
        });
    }
</script>
@endsection
