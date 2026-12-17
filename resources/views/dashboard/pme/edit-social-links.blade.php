@extends('layouts.dashboard')

@section('title', 'SenPME')
@section('page-title', '')

@section('sidebar')
    <a class="nav-link" href="{{ route('dashboard.pme') }}"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
    <a class="nav-link" href="{{ route('pme.requests') }}"><i class="fa-solid fa-inbox"></i> Demandes de service</a>
    <a class="nav-link active" href="{{ route('pme.profile') }}"><i class="fa-solid fa-id-card"></i> Mon Profil</a>
    <a class="nav-link" href="{{ route('pme.services') }}"><i class="fa-solid fa-list-check"></i> Mes Services</a>
    <a class="nav-link" href="{{ route('pme.reviews') }}"><i class="fa-regular fa-star"></i> Avis Reçus</a>
    <a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-address-book"></i> Annuaire PME</a>
@endsection

@section('styles')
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

    .social-link-row {
        display: grid;
        grid-template-columns: 42px 1fr;
        gap: 1rem;
        align-items: center;
        margin-bottom: 1rem;
    }

    .social-link-row i {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        color: #fff;
        font-size: 1.2rem;
    }

    .social-link-row.facebook i { background: #1877f2; }
    .social-link-row.instagram i { background: radial-gradient(circle at 30% 30%, #feda75 0%, #d62976 50%, #8134af 100%); }
    .social-link-row.linkedin i { background: #0077b5; }
    .social-link-row.x i { background: #1da1f2; }

    .social-link-row label {
        font-weight: 600;
        color: #1d2736;
        font-size: 0.95rem;
    }

    .social-link-row input {
        border-radius: 12px;
        border: 1px solid #dfecef;
        padding: 0.6rem 0.9rem;
        font-size: 0.95rem;
    }

    .social-link-row input:focus {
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
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="edit-section">
            <div class="info-box">
                <i class="fa-solid fa-info-circle me-2"></i> Ajoutez les liens vers vos profils réseaux sociaux.
            </div>

            <form method="POST" action="{{ route('pme.profile.update') }}">
                @csrf
                @method('PUT')

                {{-- Champs obligatoires du profil : on renvoie les valeurs existantes pour ne pas les écraser --}}
                <input type="hidden" name="company_name" value="{{ old('company_name', $pme->company_name) }}">
                <input type="hidden" name="sector" value="{{ old('sector', $pme->sector) }}">
                <input type="hidden" name="region" value="{{ old('region', $pme->region) }}">

                <div class="social-links-grid">
                    <div class="social-link-row facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                        <label for="facebook">Facebook</label>
                        <input type="url" name="facebook" id="facebook"
                            class="form-control" value="{{ old('facebook', $pme->facebook) }}"
                            placeholder="https://facebook.com/...">
                    </div>

                    <div class="social-link-row instagram">
                        <i class="fa-brands fa-instagram"></i>
                        <label for="instagram">Instagram</label>
                        <input type="url" name="instagram" id="instagram"
                            class="form-control" value="{{ old('instagram', $pme->instagram) }}"
                            placeholder="https://instagram.com/...">
                    </div>

                    <div class="social-link-row linkedin">
                        <i class="fa-brands fa-linkedin-in"></i>
                        <label for="linkedin">LinkedIn</label>
                        <input type="url" name="linkedin" id="linkedin"
                            class="form-control" value="{{ old('linkedin', $pme->linkedin) }}"
                            placeholder="https://linkedin.com/in/...">
                    </div>

                    <div class="social-link-row x">
                        <i class="fa-brands fa-x-twitter"></i>
                        <label for="x">X (Twitter)</label>
                        <input type="url" name="x" id="x"
                            class="form-control" value="{{ old('x', $pme->x) }}"
                            placeholder="https://x.com/...">
                    </div>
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
@endsection