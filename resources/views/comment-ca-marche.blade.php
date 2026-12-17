@extends('layouts.app')

@section('noFooter')
@endsection

@section('title', 'Comment ça marche ? - SenPME')

@push('styles')
<style>
    .how-hero { background: linear-gradient(135deg, rgba(0,139,139,0.05) 0%, rgba(0,139,139,0.15) 100%); padding: 5rem 0; text-align: center; border-radius: 16px; }
    .how-hero h1 { font-size: 2.3rem; font-weight: 700; color: var(--primary-color); }
    .step-card { background: #fff; border-radius: 15px; padding: 2.5rem 2rem; text-align: center; height: 100%; border: 1px solid rgba(0,0,0,0.05); transition: all .3s; position: relative; }
    .step-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
    .step-icon { width: 80px; height: 80px; background: rgba(0,139,139,0.1); color: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.2rem; }
    .step-number { position: absolute; top: -12px; right: -12px; width: 38px; height: 38px; background: var(--accent-color); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; border: 4px solid #f4f6f8; }
</style>
@endpush

@section('content')
<section class="how-hero mb-5">
    <h1>Comment ça marche ?</h1>
    <p class="lead text-muted">
        Découvrez comment SenPME vous simplifie la vie, que vous soyez un client à la recherche d'un professionnel
        ou une PME souhaitant développer son activité.
    </p>
</section>

<h2 class="text-center fw-bold mb-5">Pour les Clients : Trouvez le bon professionnel en 3 étapes</h2>
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="step-card">
            <div class="step-number">1</div>
            <div class="step-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h5 class="mb-3">Recherchez</h5>
            <p class="text-muted small">Utilisez notre barre de recherche pour trouver la compétence dont vous avez besoin, dans votre région (plomberie, électricité, informatique, etc.).</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="step-card">
            <div class="step-number">2</div>
            <div class="step-icon"><i class="fa-solid fa-code-compare"></i></div>
            <h5 class="mb-3">Comparez</h5>
            <p class="text-muted small">Consultez les profils des PME, vérifiez leurs services, leurs tarifs, et surtout lisez les avis certifiés des autres clients.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="step-card">
            <div class="step-number">3</div>
            <div class="step-icon"><i class="fa-solid fa-handshake"></i></div>
            <h5 class="mb-3">Contactez</h5>
            <p class="text-muted small">Prenez directement contact avec l'entreprise de votre choix par téléphone ou via notre plateforme pour demander un devis ou une intervention.</p>
        </div>
    </div>
</div>

<h2 class="text-center fw-bold mb-5">Pour les PME : Développez votre activité</h2>
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="step-card bg-light border-0">
            <div class="step-icon bg-white"><i class="fa-solid fa-id-card"></i></div>
            <h5 class="mb-3">Créez votre profil</h5>
            <p class="text-muted small">Inscrivez-vous gratuitement, ajoutez votre description et mettez en avant vos meilleurs services.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="step-card bg-light border-0">
            <div class="step-icon bg-white"><i class="fa-solid fa-users"></i></div>
            <h5 class="mb-3">Gagnez en visibilité</h5>
            <p class="text-muted small">Apparaissez dans les résultats de recherche de milliers de clients potentiels au Sénégal et géolocalisez-vous sur notre carte.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="step-card bg-light border-0">
            <div class="step-icon bg-white"><i class="fa-solid fa-star"></i></div>
            <h5 class="mb-3">Récoltez des avis</h5>
            <p class="text-muted small">Construisez votre réputation en ligne grâce aux avis de vos clients et devenez une entreprise de confiance.</p>
        </div>
    </div>
</div>
@endsection
