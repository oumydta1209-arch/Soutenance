@extends('layouts.auth')

@section('title', 'Inscription - SenPME')

@push('styles')
<style>
    .register-container { max-width: 640px; margin: 0 auto; }
    
    .role-toggle-wrapper {
        background: #f1f5f9;
        padding: 5px;
        border-radius: 14px;
        display: flex;
        gap: 6px;
        margin-bottom: 1.8rem;
    }
    .role-toggle-wrapper button {
        flex: 1;
        padding: 0.75rem 1rem;
        border: none;
        background: transparent;
        font-weight: 600;
        color: #64748b;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .role-toggle-wrapper button:hover:not(.active) {
        color: #1e293b;
        background: rgba(255, 255, 255, 0.6);
    }
    .role-toggle-wrapper button.active {
        background: var(--primary-color);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(0, 139, 139, 0.28);
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        padding: 0.65rem 0.9rem;
        font-size: 0.95rem;
        transition: all 0.25s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 139, 139, 0.12);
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

    .geo-box {
        background: #f8fafc;
        border: 1.5px dashed #cbd5e1;
        border-radius: 14px;
        padding: 1.2rem;
        transition: all 0.3s ease;
    }
    .geo-box:hover {
        border-color: var(--primary-color);
        background: #f0fdfa;
    }
</style>
@endpush

@section('content')
<div class="register-container">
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
            <h4 class="fw-bold mb-1" style="color: #0f172a;">Rejoignez SenPME</h4>
            <p class="text-muted small mb-0">Choisissez votre profil et inscrivez-vous en 1 minute</p>
        </div>

        <div class="role-toggle-wrapper">
            <button type="button" id="btn-tab-client" class="active" onclick="showTab('client')">
                <i class="fa-solid fa-user"></i> Je suis un Client
            </button>
            <button type="button" id="btn-tab-pme" onclick="showTab('pme')">
                <i class="fa-solid fa-store"></i> Je suis une PME
            </button>
        </div>

        {{-- ===== Formulaire CLIENT ===== --}}
        <div id="tab-client">
            <form method="POST" action="{{ route('register.client') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nom complet</label>
                    <input type="text" name="name" class="form-control" placeholder="Prénom et Nom" value="{{ old('name') }}" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Téléphone</label>
                        <input type="text" name="phone" class="form-control" placeholder="77 000 00 00" value="{{ old('phone') }}" required>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label small fw-semibold text-secondary">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="exemple@mail.com" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 8 caractères" required>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label small fw-semibold text-secondary">Confirmer mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Répétez le mot de passe" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary text-white w-100 py-2 fw-semibold rounded-3 fs-6">
                    Créer mon compte Client <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </form>
        </div>

        {{-- ===== Formulaire PME ===== --}}
        <div id="tab-pme" style="display:none;">
            <form method="POST" action="{{ route('register.pme') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nom de l'entreprise</label>
                    <input type="text" name="company_name" class="form-control" placeholder="Ex: ElecPro Dakar" value="{{ old('company_name') }}" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Secteur d'activité</label>
                        <select name="sector_select" id="sectorSelect" class="form-select" required>
                            @foreach ([
                                'Plomberie','Électricité','Informatique','Menuiserie','Peinture','Maçonnerie','Carrelage',
                                'Serrurerie','Vitrerie','Climatisation','Chauffage','Bâtiment et Travaux Publics (BTP)',
                                'Immobilier','Automobile (Vente et Location)','Logistique et Transport','Agro-pastoral',
                                'Pêche et Aquaculture','Artisanat','Hôtellerie et Restauration','Commerce Général',
                                'Import-Export','Élevage','Soins de santé','Éducation et Formation','Services aux entreprises',
                                'Consulting','Marketing et Communication','Design et Créativité','Services informatiques',
                                'Maintenance et Réparation','Vente au détail','Vente en gros','Commerce en ligne','Autre',
                            ] as $sector)
                                <option {{ old('sector') === $sector ? 'selected' : '' }}>{{ $sector }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="sector" id="sectorInput" value="{{ old('sector') }}">
                        <input type="text" name="sector_custom" id="sectorCustom" class="form-control mt-2" placeholder="Précisez votre secteur d'activité" value="{{ old('sector_custom') }}" style="display:none;">
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label small fw-semibold text-secondary">Région</label>
                        <select name="region" class="form-select" required>
                            @foreach ([
                                'Dakar','Thiès','Kaolack','Ziguinchor','Kolda','Sédhiou','Tambacounda','Kaffrine',
                                'Kédougou','Saint-Louis','Louga','Matam','Touba','Mbour','Pikine','Guédiawaye',
                            ] as $region)
                                <option {{ old('region') === $region ? 'selected' : '' }}>{{ $region }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Numéro NINEA <span class="text-muted fw-normal">(Optionnel)</span></label>
                    <input type="text" name="ninea" class="form-control" placeholder="Ex: 0001234567A1" value="{{ old('ninea') }}">
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Téléphone</label>
                        <input type="text" name="phone" class="form-control" placeholder="77 000 00 00" value="{{ old('phone') }}" required>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label small fw-semibold text-secondary">Email professionnel</label>
                        <input type="email" name="email" class="form-control" placeholder="contact@entreprise.sn" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Description de l'activité <span class="text-muted fw-normal">(Optionnel)</span></label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Présentez vos services, votre expérience, vos spécialités...">{{ old('description') }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Numéro WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" placeholder="Ex: 77 777 77 77" value="{{ old('whatsapp') }}" required>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label small fw-semibold text-secondary">Site web <span class="text-muted fw-normal">(Optionnel)</span></label>
                        <input type="url" name="website" class="form-control" placeholder="https://www.monentreprise.sn" value="{{ old('website') }}">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 8 caractères" required>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label small fw-semibold text-secondary">Confirmer mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Répétez le mot de passe" required>
                    </div>
                </div>

                {{-- Bloc Géolocalisation PME --}}
                <div class="geo-box mb-4">
                    <div class="d-flex align-items-center mb-1">
                        <i class="fa-solid fa-location-dot text-primary me-2"></i>
                        <span class="fw-bold small text-dark">Position GPS de l'entreprise</span>
                    </div>
                    <p class="text-muted small mb-2">Permettez aux clients de vous situer sur la carte interactive en un clic.</p>
                    <input type="hidden" name="lat" id="pmeLat" value="{{ old('lat') }}">
                    <input type="hidden" name="lng" id="pmeLng" value="{{ old('lng') }}">
                    <div id="locationStatus" class="text-muted small mb-2">
                        <i class="fa-solid fa-circle-info me-1"></i> Cliquez sur le bouton pour récupérer vos coordonnées.
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" onclick="localiserPme()">
                        <i class="fa-solid fa-location-crosshairs me-1"></i> Obtenir ma position actuelle
                    </button>
                </div>

                <button type="submit" class="btn btn-primary text-white w-100 py-2 fw-semibold rounded-3 fs-6">
                    Inscrire mon Entreprise <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </form>
        </div>

        <div class="text-center mt-4 pt-3 border-top">
            <p class="text-muted small mb-0">
                Vous avez déjà un compte ?
                <a href="{{ route('login') }}" class="fw-bold ms-1">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sectorSelect = document.getElementById('sectorSelect');
        const sectorCustom = document.getElementById('sectorCustom');
        const sectorInput = document.getElementById('sectorInput');
        const predefinedSectors = ['Plomberie','Électricité','Informatique','Menuiserie','Peinture','Maçonnerie','Carrelage','Serrurerie','Vitrerie','Climatisation','Chauffage','Bâtiment et Travaux Publics (BTP)','Immobilier','Automobile (Vente et Location)','Logistique et Transport','Agro-pastoral','Pêche et Aquaculture','Artisanat','Hôtellerie et Restauration','Commerce Général','Import-Export','Élevage','Soins de santé','Éducation et Formation','Services aux entreprises','Consulting','Marketing et Communication','Design et Créativité','Services informatiques','Maintenance et Réparation','Vente au détail','Vente en gros','Commerce en ligne','Autre'];

        if (sectorSelect && sectorCustom && sectorInput) {
            const toggleSectorCustom = () => {
                if (sectorSelect.value === 'Autre') {
                    sectorCustom.style.display = 'block';
                    sectorCustom.required = true;
                    sectorInput.value = sectorCustom.value.trim();
                } else {
                    sectorCustom.style.display = 'none';
                    sectorCustom.required = false;
                    sectorCustom.value = '';
                    sectorInput.value = sectorSelect.value;
                }
            };

            sectorSelect.addEventListener('change', toggleSectorCustom);
            sectorCustom.addEventListener('input', function () {
                sectorInput.value = sectorCustom.value.trim();
            });

            const initialValue = sectorInput.value.trim();
            if (initialValue && !predefinedSectors.includes(initialValue)) {
                sectorSelect.value = 'Autre';
                sectorCustom.value = initialValue;
                sectorInput.value = initialValue;
            } else if (initialValue) {
                sectorSelect.value = initialValue;
                sectorInput.value = initialValue;
            }

            toggleSectorCustom();
        }
    });

    function showTab(tab) {
        document.getElementById('tab-client').style.display = tab === 'client' ? 'block' : 'none';
        document.getElementById('tab-pme').style.display = tab === 'pme' ? 'block' : 'none';
        document.getElementById('btn-tab-client').classList.toggle('active', tab === 'client');
        document.getElementById('btn-tab-pme').classList.toggle('active', tab === 'pme');

        if (tab === 'pme') {
            localiserPme();
        }
    }

    function localiserPme() {
        const status = document.getElementById('locationStatus');
        if (!navigator.geolocation) {
            status.innerHTML = '<span class="text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> Géolocalisation non supportée.</span>';
            return;
        }

        status.innerHTML = '<span class="text-primary"><i class="fa-solid fa-spinner fa-spin me-1"></i> Recherche de votre position...</span>';

        navigator.geolocation.getCurrentPosition((position) => {
            document.getElementById('pmeLat').value = position.coords.latitude;
            document.getElementById('pmeLng').value = position.coords.longitude;
            status.innerHTML = '<span class="text-success fw-bold"><i class="fa-solid fa-circle-check me-1"></i> Position enregistrée (' + position.coords.latitude.toFixed(4) + ', ' + position.coords.longitude.toFixed(4) + ')</span>';
        }, (error) => {
            status.innerHTML = '<span class="text-muted"><i class="fa-solid fa-circle-info me-1"></i> Cliquez sur le bouton ou autorisez la géolocalisation.</span>';
        });
    }

    @if (request('role') === 'pme' || old('company_name'))
        showTab('pme');
    @else
        showTab('client');
    @endif
</script>
@endpush
