@extends('layouts.app')

@section('title', 'Vérification du code - SenPME')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 p-4">
            <h4 class="fw-bold text-center mb-3">Vérifiez votre code</h4>
            <p class="text-muted small text-center mb-4">
                Entrez le code à 6 chiffres que vous venez de recevoir par email.
            </p>

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.verify.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email ou téléphone</label>
                    <input type="text" name="identity" class="form-control" value="{{ old('identity') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Code de vérification</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code') }}" required>
                </div>
                <button type="submit" class="btn btn-primary text-white w-100">Vérifier le code</button>
            </form>
        </div>
    </div>
</div>
@endsection