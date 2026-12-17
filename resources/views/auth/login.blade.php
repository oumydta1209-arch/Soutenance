@extends('layouts.auth')

@section('title', 'Connexion - SenPME')

@push('styles')
<style>
    .login-container { max-width: 450px; margin: 0 auto; }
    
    .input-field-group { 
        position: relative;
        display: flex; 
        align-items: center; 
        border: 1.5px solid #e2e8f0; 
        border-radius: 12px; 
        padding: 0.6rem 0.9rem; 
        background: #ffffff;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .input-field-group:focus-within {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(0, 139, 139, 0.12);
        background: #ffffff;
    }
    .input-field-group i { 
        color: #94a3b8; 
        margin-right: 0.75rem; 
        font-size: 1.05rem;
        transition: color 0.25s ease;
    }
    .input-field-group:focus-within i {
        color: var(--primary-color);
    }
    .input-field-group input { 
        border: none; 
        background: transparent; 
        flex: 1; 
        outline: none; 
        color: #1e293b;
        font-size: 0.95rem;
    }
    .input-field-group input::placeholder {
        color: #94a3b8;
    }

    .brand-badge {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(0, 139, 139, 0.12), rgba(0, 139, 139, 0.22));
        color: var(--primary-color);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 0.75rem;
    }
</style>
@endpush

@section('content')
<div class="login-container">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <a href="{{ route('home') }}" class="auth-back-btn">
            <i class="fa-solid fa-arrow-left"></i> Accueil
        </a>
    </div>

    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="brand-badge">
                <i class="fa-solid fa-briefcase"></i>
            </div>
            <h4 class="fw-bold mb-1" style="color: #0f172a;">Ravi de vous revoir</h4>
            <p class="text-muted small mb-0">Accédez à votre espace SenPME en toute simplicité</p>
            
            @if (request('role') === 'pme')
                <div class="mt-2">
                    <span class="badge bg-light text-primary border px-3 py-1 small rounded-pill">
                        <i class="fa-solid fa-store me-1"></i> Espace Entreprise PME
                    </span>
                </div>
            @elseif (request('role') === 'client')
                <div class="mt-2">
                    <span class="badge bg-light text-primary border px-3 py-1 small rounded-pill">
                        <i class="fa-solid fa-user me-1"></i> Espace Particulier Client
                    </span>
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Email ou Téléphone</label>
                <div class="input-field-group">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="text" name="login" placeholder="exemple@mail.com ou 77 000 00 00" value="{{ old('login') }}" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-semibold text-secondary mb-0">Mot de passe</label>
                    <a href="{{ route('password.request') }}" class="small fw-semibold">Mot de passe oublié ?</a>
                </div>
                <div class="input-field-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-secondary" for="remember">Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn btn-primary text-white w-100 py-2 fw-semibold rounded-3 fs-6">
                Se connecter <i class="fa-solid fa-arrow-right ms-1"></i>
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <p class="text-muted small mb-0">
                Vous n'avez pas encore de compte ?
                <a href="{{ route('register') }}" class="fw-bold ms-1">Créer un compte</a>
            </p>
        </div>
    </div>
</div>
@endsection
