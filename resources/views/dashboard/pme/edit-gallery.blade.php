@extends('layouts.dashboard')

@section('title', 'Modifier la galerie')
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

    .gallery-input-section {
        display: grid;
        gap: 1rem;
    }

    .gallery-textarea {
        border-radius: 10px;
        border: 1px solid #dfecef;
        padding: 1rem;
        font-size: 0.95rem;
        font-family: 'Monaco', 'Courier', monospace;
        resize: vertical;
        min-height: 120px;
    }

    .gallery-textarea:focus {
        border-color: #0d7674;
        box-shadow: 0 0 0 3px rgba(13, 118, 116, 0.1);
        outline: 0;
    }

    .gallery-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .gallery-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: #f2f2f2;
        height: 100px;
        border: 1px solid #dfecef;
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .gallery-item.loading {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        font-size: 0.85rem;
    }

    .gallery-item.error {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffe8e8;
        color: #d32f2f;
    }

    .gallery-item .gallery-legend {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        padding: 0.3rem 0.5rem;
        font-size: 0.7rem;
        white-space: nowrap;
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

    .help-text {
        font-size: 0.85rem;
        color: #667085;
        margin-top: 0.5rem;
        display: block;
    }

    .file-uploader {
        border: 2px dashed #dfecef;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.3s;
    }

    .file-uploader:hover {
        border-color: #0d7674;
    }

    .file-uploader input {
        display: none;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="edit-section">
            <div class="info-box">
                <i class="fa-solid fa-info-circle me-2"></i> Collez les URLs des images séparées par des virgules ou téléchargez des fichiers.
            </div>

            <form id="pme-gallery-form" method="POST" action="{{ route('pme.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Champs obligatoires du profil : on renvoie les valeurs existantes pour ne pas les écraser --}}
                <input type="hidden" name="company_name" value="{{ old('company_name', $pme->company_name) }}">
                <input type="hidden" name="sector" value="{{ old('sector', $pme->sector) }}">
                <input type="hidden" name="region" value="{{ old('region', $pme->region) }}">

                <div class="gallery-input-section">
                    <div class="file-uploader" id="file-uploader">
                        <i class="fa-solid fa-upload fs-3 mb-2 text-primary"></i>
                        <p>Glissez-déposez ou cliquez pour ajouter des images</p>
                        <input type="file" name="gallery_images[]" multiple accept="image/*">
                    </div>
                    <label class="form-label fw-600">URLs des images</label>
                    <textarea 
                        name="gallery" 
                        class="form-control gallery-textarea @error('gallery') is-invalid @enderror"
                        placeholder="https://example.com/image1.jpg, https://example.com/image2.jpg, https://example.com/image3.jpg"
                    >{{ old('gallery', is_array($pme->gallery) ? implode(', ', $pme->gallery) : ($pme->gallery ?? '')) }}</textarea>
                    <small class="help-text">
                        <i class="fa-solid fa-lightbulb me-1"></i> Une URL par image, séparées par des virgules
                    </small>
                    @error('gallery')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                @php $gallery = $pme->galleryImages(); @endphp
                @if(!empty($gallery))
                    <div>
                        <label class="form-label fw-600 mt-4">Photos actuelles ({{ count($gallery) }})</label>
                        <div class="gallery-preview">
                            @foreach($gallery as $index => $image)
                                <div class="gallery-item position-relative">
                                    <img src="{{ $image }}" alt="Galerie" onerror="this.parentElement.classList.add('error'); this.style.display='none';">
                                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle p-0"
                                            style="width: 24px; height: 24px; line-height: 24px; font-size: 11px;"
                                            onclick="removeImage({{ $index }})" title="Supprimer cette photo">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </form>

            <form id="remove-gallery-form" method="POST" action="{{ route('pme.gallery.remove') }}" style="display: none;">
                @csrf
                <input type="hidden" name="index" id="remove-gallery-index">
            </form>

            <div class="form-actions">
                <a href="{{ route('pme.profile') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary text-white" form="pme-gallery-form">
                    <i class="fa-solid fa-check me-1"></i> Enregistrer la galerie
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('file-uploader').addEventListener('click', function() {
        this.querySelector('input[type="file"]').click();
    });

    document.querySelector('input[name="gallery_images[]"]').addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            document.querySelector('#file-uploader p').textContent = this.files.length + " fichier(s) sélectionné(s) - cliquez sur Enregistrer";
        }
    });

    function removeImage(index) {
        if (confirm("Voulez-vous vraiment supprimer cette photo ?")) {
            document.getElementById('remove-gallery-index').value = index;
            document.getElementById('remove-gallery-form').submit();
        }
    }
</script>
@endsection
