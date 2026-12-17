@extends('layouts.app')

@section('noFooter')
@endsection

@section('title', 'Mot de passe oublié - SenPME')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 p-4">
            <h4 class="fw-bold text-center mb-3">Mot de passe oublié</h4>
            <p class="text-muted small text-center mb-4">
                Entrez votre email ou votre numéro de téléphone utilisé lors de l'inscription. Un code vous sera envoyé pour réinitialiser votre mot de passe.
            </p>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email ou téléphone</label>
                    <input type="text" name="identity" class="form-control" value="{{ old('identity') }}" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary text-white w-100">Envoyer le code</button>
            </form>
        </div>
    </div>
</div>
@endsection
