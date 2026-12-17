@extends('layouts.app')

@section('title', 'Charte d\'utilisation - SenPME')

@section('content')
<div class="card shadow-sm border-0 p-4 p-md-5" style="max-width: 800px; margin: 0 auto;">
    <h3 class="fw-bold mb-4">Charte d'utilisation SenPME</h3>

    <h6 class="fw-bold mt-4">1. Respect entre utilisateurs</h6>
    <p class="text-muted">
        Tous les échanges entre clients et PME (messagerie, avis) doivent se faire dans le respect mutuel.
        Tout comportement abusif, injurieux ou frauduleux peut entraîner la suspension du compte concerné.
    </p>

    <h6 class="fw-bold mt-4">2. Exactitude des informations</h6>
    <p class="text-muted">
        Chaque PME s'engage à fournir des informations exactes sur son activité, ses services et ses tarifs.
        Toute information mensongère constatée peut entraîner la suspension immédiate du compte.
    </p>

    <h6 class="fw-bold mt-4">3. Transactions hors plateforme</h6>
    <p class="text-muted">
        SenPME met en relation les clients et les PME, mais n'intervient pas directement dans les transactions
        commerciales (paiement, livraison, garantie du service). Chaque partie reste responsable des accords
        pris entre elles.
    </p>

    <h6 class="fw-bold mt-4">4. Avis et modération</h6>
    <p class="text-muted">
        Les avis publiés doivent refléter une expérience réelle avec la PME concernée. SenPME se réserve le
        droit de supprimer tout avis manifestement abusif, diffamatoire ou sans rapport avec un service réel.
    </p>

    <h6 class="fw-bold mt-4">5. Litiges</h6>
    <p class="text-muted">
        En cas de litige entre un client et une PME, l'administration de SenPME peut être sollicitée pour
        arbitrer, sur la base des échanges disponibles sur la plateforme (messages, avis).
    </p>

    <p class="text-muted small mt-4 mb-0">
        En utilisant SenPME, vous acceptez les termes de cette charte.
    </p>
</div>
@endsection
