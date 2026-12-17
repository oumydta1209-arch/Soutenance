@extends('layouts.dashboard')

@section('title', 'Mon Profil Client - SenPME')
@section('page-title', '')

@section('sidebar')
    <a class="nav-link" href="{{ route('dashboard.client') }}"><i class="fa-solid fa-house"></i> Mon Espace</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-magnifying-glass"></i> Chercher une PME</a>
    <a class="nav-link" href="{{ route('client.requests') }}"><i class="fa-solid fa-calendar-check"></i> Mes Demandes</a>
    <a class="nav-link" href="{{ route('favorites.index') }}"><i class="fa-regular fa-heart"></i> Mes Favoris</a>
    <a class="nav-link" href="{{ route('visits.index') }}"><i class="fa-solid fa-clock-rotate-left"></i> PME Consultées</a>
    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-comment"></i> Mes Messages</a>
@endsection

@push('styles')
<style>
    .concept-container {
        max-width: 920px;
        margin: 0 auto;
    }
    .concept-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }
    .concept-left-panel {
        background: #f8fafc;
        border-right: 1px solid #eef2f6;
        padding: 2.5rem 1.75rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .concept-avatar-wrapper {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        margin-bottom: 1.25rem;
        position: relative;
    }
    .concept-avatar-img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(13, 118, 116, 0.15);
    }
    .concept-avatar-placeholder {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: linear-gradient(135deg, #0d7674, #20b2aa);
        color: #fff;
        font-size: 2.2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(13, 118, 116, 0.15);
    }
    .concept-meta-table {
        width: 100%;
        margin-top: 1.5rem;
        text-align: left;
        font-size: 0.88rem;
    }
    .concept-meta-table tr td {
        padding: 0.45rem 0;
        vertical-align: top;
    }
    .concept-meta-label {
        color: #64748b;
        font-weight: 600;
        width: 42%;
    }
    .concept-meta-value {
        color: #1e293b;
        font-weight: 500;
        word-break: break-all;
    }
    .concept-right-panel {
        padding: 2.5rem 2rem;
    }
    .concept-section-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .concept-section-title {
        font-weight: 700;
        color: #0f172a;
        font-size: 1.1rem;
        margin-bottom: 1.25rem;
    }
    .concept-input-group {
        position: relative;
    }
    .concept-input-group .form-control,
    .concept-input-group .form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 0.55rem 2.2rem 0.55rem 0.75rem;
        font-size: 0.92rem;
        background-color: #fff;
    }
    .concept-input-group .form-control:focus,
    .concept-input-group .form-select:focus {
        border-color: #0d7674;
        box-shadow: 0 0 0 3px rgba(13, 118, 116, 0.1);
    }
    .concept-pencil-icon {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #0d7674;
        font-size: 0.85rem;
        pointer-events: none;
    }
    .btn-concept-submit {
        background-color: #0d7674;
        border-color: #0d7674;
        color: #ffffff;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        width: 100%;
        font-size: 1rem;
        transition: background-color 0.2s, transform 0.1s;
    }
    .btn-concept-submit:hover {
        background-color: #095453;
        border-color: #095453;
        color: #ffffff;
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<div class="concept-container py-2">
    <div class="concept-card">
        <div class="row g-0">
            {{-- Panneau Gauche (Résumé) --}}
            <div class="col-md-4 concept-left-panel">
                <div class="concept-avatar-wrapper">
                    @if ($user->avatar)
                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="concept-avatar-img">
                    @else
                        <div class="concept-avatar-placeholder">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                </div>

                <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                <span class="badge bg-light text-primary border px-2 py-1 small">Client</span>

                <table class="concept-meta-table">
                    <tr>
                        <td class="concept-meta-label">Email</td>
                        <td class="concept-meta-value">{{ Str::limit($user->email, 18) }}</td>
                    </tr>
                    <tr>
                        <td class="concept-meta-label">Tel</td>
                        <td class="concept-meta-value">{{ $user->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="concept-meta-label">Ville/HLM</td>
                        <td class="concept-meta-value">{{ $user->address ?? $user->city ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            {{-- Panneau Droit (Formulaire "Mon Information" sans préférences) --}}
            <div class="col-md-8 concept-right-panel">
                <h4 class="fw-bold text-dark mb-4">Mon Profil Client</h4>

                <form method="POST" action="{{ route('client.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Boîte "Mon Information" --}}
                    <div class="concept-section-box">
                        <div class="concept-section-title">Mon Information</div>

                        <div class="row g-3">
                            {{-- Nom --}}
                            <div class="col-sm-6">
                                <label class="form-label small text-muted fw-semibold mb-1">Nom</label>
                                <div class="concept-input-group">
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                    <i class="fa-solid fa-pen concept-pencil-icon"></i>
                                </div>
                            </div>

                            {{-- Ville --}}
                            <div class="col-sm-6">
                                <label class="form-label small text-muted fw-semibold mb-1">Ville</label>
                                <div class="concept-input-group">
                                    <select name="city" class="form-select">
                                        <option value="">Sélectionner</option>
                                        @foreach (['Dakar', 'Thiès', 'Kaolack', 'Saint-Louis', 'Ziguinchor', 'Mbour', 'Touba', 'Louga', 'Fatick', 'Kolda', 'Tambacounda', 'Matam', 'Kaffrine', 'Kédougou', 'Sédhiou'] as $c)
                                            <option value="{{ $c }}" {{ old('city', $user->city) === $c ? 'selected' : '' }}>{{ $c }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fa-solid fa-pen concept-pencil-icon"></i>
                                </div>
                            </div>

                            {{-- Quartier / HLM / Adresse --}}
                            <div class="col-sm-6">
                                <label class="form-label small text-muted fw-semibold mb-1">HLM / Quartier</label>
                                <div class="concept-input-group">
                                    <input type="text" name="address" class="form-control" placeholder="Ex: HLM, Mermoz..." value="{{ old('address', $user->address) }}">
                                    <i class="fa-solid fa-pen concept-pencil-icon"></i>
                                </div>
                            </div>

                            {{-- Téléphone --}}
                            <div class="col-sm-6">
                                <label class="form-label small text-muted fw-semibold mb-1">Téléphone</label>
                                <div class="concept-input-group">
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                                    <i class="fa-solid fa-pen concept-pencil-icon"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Section Photo de profil / Avatar --}}
                        <div class="border-top pt-3 mt-3">
                            <label class="form-label small text-muted fw-semibold mb-2">Photo de profil (Avatar)</label>
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <input type="file" name="avatar_file" class="form-control form-control-sm" accept="image/*">
                                    <small class="text-muted" style="font-size:0.75rem;">Depuis votre appareil</small>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" name="avatar_url" class="form-control form-control-sm" placeholder="Ou URL externe..." value="{{ old('avatar_url', Str::startsWith($user->avatar, 'data:') ? '' : $user->avatar) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bouton principal "Mettre à jour mon profil" --}}
                    <button type="submit" class="btn btn-concept-submit">
                        <i class="fa-solid fa-check me-2"></i>Mettre à jour mon profil
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
