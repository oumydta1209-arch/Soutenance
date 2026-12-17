@extends('layouts.app')

@section('title', 'Réinitialisation du mot de passe - SenPME')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 p-4">
            <h4 class="fw-bold text-center mb-4">Nouveau mot de passe</h4>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="password" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary text-white w-100">Changer mon mot de passe</button>
            </form>
        </div>
    </div>
</div>
@endsection
