@extends('layouts.dashboard')

@section('title', 'Modifier les horaires')
@section('page-title', '')

@section('sidebar')
    <a class="nav-link" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
    <a class="nav-link" href="{{ route('pme.requests') }}"><i class="fa-solid fa-inbox"></i> Demandes de service</a>
    <a class="nav-link active" href="{{ route('pme.profile') }}"><i class="fa-solid fa-id-card"></i> Mon Profil</a>
    <a class="nav-link" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
    <a class="nav-link" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
@endsection

@push('styles')
<style>
    .edit-section {
        background: #fff;
        border-radius: 18px;
        padding: 2rem;
        box-shadow: 0 12px 28px rgba(17, 24, 39, 0.06);
        border: 1px solid rgba(13, 118, 116, 0.05);
        max-width: 600px;
    }

    .edit-section h4 {
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #1d2736;
    }

    .opening-hours-grid {
        display: grid;
        gap: 1rem;
    }

    .hours-row {
        display: grid;
        grid-template-columns: 120px 1fr;
        gap: 1rem;
        align-items: center;
    }

    .hours-row label {
        font-weight: 600;
        color: #667085;
        font-size: 0.95rem;
        margin: 0;
    }

    .hours-row input {
        border-radius: 10px;
        border: 1px solid #dfecef;
        padding: 0.6rem 0.9rem;
        font-size: 0.95rem;
    }

    .hours-row input:focus {
        border-color: #0d7674;
        box-shadow: 0 0 0 3px rgba(13, 118, 116, 0.1);
        outline: 0;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #dfecef;
    }

    .form-actions .btn {
        flex: 1;
        padding: 0.7rem 1rem;
        font-weight: 600;
        border-radius: 10px;
    }

    .info-box {
        background: #e8f8f8;
        border-left: 4px solid #0d7674;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
        color: #283548;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="edit-section">
            <div class="info-box">
                <i class="fa-solid fa-info-circle me-2"></i> Indiquez les horaires d'ouverture de votre entreprise pour chaque jour de la semaine.
            </div>

            <form method="POST" action="{{ route('pme.profile.update') }}">
                @csrf
                @method('PUT')

                {{-- Champs obligatoires du profil : on renvoie les valeurs existantes pour ne pas les écraser --}}
                <input type="hidden" name="company_name" value="{{ old('company_name', $pme->company_name) }}">
                <input type="hidden" name="sector" value="{{ old('sector', $pme->sector) }}">
                <input type="hidden" name="region" value="{{ old('region', $pme->region) }}">

                <div class="opening-hours-grid">
                    @php
                        $openingHours = is_array($pme->opening_hours) ? $pme->opening_hours : [];
                        $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
                    @endphp

                    @foreach($days as $day)
                        @php $dayIsOpen = isset($openingHours[$day]) && $openingHours[$day]; @endphp
                        <div class="hours-row">
                            <label>{{ $day }}</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input day-toggle" type="checkbox" id="open-{{ $day }}" 
                                    name="opening_hours_open[{{ $day }}]" 
                                    data-target="hours-input-{{ $day }}"
                                    {{ $dayIsOpen ? 'checked' : '' }}>
                                <label class="form-check-label" for="open-{{ $day }}">Ouvert</label>
                            </div>
                            <input 
                                type="text" 
                                id="hours-input-{{ $day }}"
                                name="opening_hours[{{ $day }}]" 
                                class="form-control ms-3 @error('opening_hours.' . $day) is-invalid @enderror"
                                value="{{ old('opening_hours.' . $day, $openingHours[$day] ?? '') }}" 
                                placeholder="Ex: 08:00 - 18:00"
                                @if(!$dayIsOpen) disabled @endif
                            >
                            @error('opening_hours.' . $day)
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <div class="form-actions">
                    <a href="{{ route('dashboard.pme') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.day-toggle').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            var input = document.getElementById(this.dataset.target);
            if (!input) return;
            input.disabled = !this.checked;
            if (this.checked && input.value.trim() === '') {
                input.value = '08:00 - 18:00';
            }
        });
    });
</script>
@endsection
