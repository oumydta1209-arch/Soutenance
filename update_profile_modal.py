with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Update the sidebar "Modifier" link to open modal
old_sidebar_modifier = '''<a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>'''

new_sidebar_modifier = '''<a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
    <a class="nav-link" href="#profile-modal" data-bs-toggle="modal"><i class="fa-solid fa-pen"></i> Modifier</a>'''

if old_sidebar_modifier in content:
    content = content.replace(old_sidebar_modifier, new_sidebar_modifier)
    print('Updated sidebar Modifier link')
else:
    print('Old sidebar text not found')

# Add the modal before @endsection
old_end = """@endif
@endsection"""

new_end = """@endif
@endsection

<!-- Profile Edit Modal -->
<div class="modal fade" id="profile-modal" tabindex="-1" aria-labelledby="profile-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            @if($editMode)
                <form method="POST" action="{{ route('pme.profile.update') }}" class="profile-edit-form">
                    @csrf
                    @method('PUT')
            @endif
            
            @if($editMode)
            <div class="profile-layout mb-4">
                <div class="profile-top-card">
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                        <div class="d-flex align-items-center gap-4">
                            <div class="profile-logo-placeholder">
                                @if($pme->company_logo)
                                    <img src="{{ asset('storage/'.$pme->company_logo) }}" alt="Logo" class="profile-logo-img">
                                @else
                                    <i class="fa-solid fa-building fa-2x" style="color: var(--primary-color);"></i>
                                @endif
                            </div>
                            <div>
                                <h3>{{ $pme->company_name }}</h3>
                                <p class="text-muted mb-2">{{ $pme->sector ?? 'Secteur non renseign�' }} �?� {{ $pme->region ?? 'R�gion non renseign�e' }}</p>
                                <div class="profile-meta-items">
                                    <span class="profile-badge">Profil actif</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-lg-end profile-action-buttons">
                            @if($editMode)
                                <a href="{{ route('pme.profile') }}" class="btn btn-outline-secondary me-2">Annuler</a>
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            @else
                                <a href="{{ route('pme.profile.edit') }}" class="btn btn-outline-primary">Modifier</a>
                            @endif
                        </div>
                    </div>
                </div>
                
                <aside class="profile-progress-card">
                    <h6>Profil complet</h6>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="progress-value">0%</span>
                    </div>
                    <div class="progress-bar"><span style="width: 0%"></span></div>
                    <ul class="progress-list">
                        <li>Informations g�n�rales</li>
                        <li>Description</li>
                        <li>Coordonn�es</li>
                        <li>Horaires d�?Ouverture</li>
                        <li>Logo de l�?Entreprise</li>
                    </ul>
                </aside>
            </div>
            
            <div class="section-grid-row mt-3">
                <div class="profile-section h-100">
                    <h6>Informations g�n�rales</h6>
                    <div class="row g-3 mt-3">
                        <div class="col-12"><label class="form-label">Nom de l'entreprise</label><input type="text" name="company_name" class="form-control" value="{{ old('company_name', $pme->company_name) }}"></div>
                        <div class="col-6"><label class="form-label">Secteur</label><input type="text" name="sector" class="form-control" value="{{ old('sector', $pme->sector) }}"></div>
                        <div class="col-6"><label class="form-label">R�gion</label><input type="text" name="region" class="form-control" value="{{ old('region', $pme->region) }}"></div>
                        <div class="col-4"><label class="form-label">NINEA</label><input type="text" name="ninea" class="form-control" value="{{ old('ninea', $pme->ninea) }}"></div>
                        <div class="col-4"><label class="form-label">Ann�e de cr�ation</label><input type="text" class="form-control" value="{{ $pme->year_created ?? '—' }}" disabled></div>
                        <div class="col-4"><label class="form-label">Type d'entreprise</label><input type="text" class="form-control" value="{{ $pme->type ?? 'PME' }}" disabled></div>
                        <div class="col-6"><label class="form-label">Ann�es d'exp�rience</label><input type="number" name="years_experience" class="form-control" value="{{ old('years_experience', $pme->years_experience) }}"></div>
                    </div>
                </div>
                
                <div class="profile-section h-100">
                    <h6>�? propos de l'entreprise</h6>
                    <textarea name="description" class="form-control mt-3" rows="8">{{ old('description', $pme->description) }}</textarea>
                </div>
                
                <div class="profile-section h-100">
                    <h6>Coordonn�es</h6>
                    <div class="mb-3"><label class="form-label">Adresse</label><input type="text" name="address" class="form-control" value="{{ old('address', $pme->address) }}"></div>
                    <div class="mb-3"><label class="form-label">WhatsApp</label><input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $pme->whatsapp) }}"></div>
                    <div class="mb-3"><label class="form-label">Site web</label><input type="url" name="website" class="form-control" value="{{ old('website', $pme->website) }}"></div>
                    <div class="mb-0"><label class="form-label">E-mail du compte</label><input type="email" class="form-control" value="{{ $pme->user->email ?? '—' }}" disabled></div>
                </div>
            </div>
            
            <div class="section-grid-row mt-4">
                <div class="profile-section h-100">
                    <h6>R�seaux sociaux</h6>
                    <div class="social-edit-grid">
                        <div class="input-group social-input">
                            <span class="input-group-text"><i class="fa-brands fa-facebook-f"></i></span>
                            <input type="url" name="facebook" class="form-control" value="{{ old('facebook', $pme->facebook) }}" placeholder="https://facebook.com/...">
                        </div>
                        <div class="input-group social-input">
                            <span class="input-group-text"><i class="fa-brands fa-instagram"></i></span>
                            <input type="url" name="instagram" class="form-control" value="{{ old('instagram', $pme->instagram) }}" placeholder="https://instagram.com/...">
                        </div>
                        <div class="input-group social-input">
                            <span class="input-group-text"><i class="fa-brands fa-tiktok"></i></span>
                            <input type="url" name="tiktok" class="form-control" value="{{ old('tiktok', $pme->tiktok) }}" placeholder="https://tiktok.com/@...">
                        </div>
                    </div>
                </div>
                
                <div class="profile-section h-100">
                    <h6>Horaires d'ouverture</h6>
                    @php
                        $openingHours = is_array($pme->opening_hours) ? $pme->opening_hours : [];
                        $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
                    @endphp
                    @if($editMode)
                        <div class="opening-hours-edit">
                            @foreach($days as $day)
                                <div class="opening-hours-row">
                                    <label>{{ $day }}</label>
                                    <input type="text" name="opening_hours[{{ $day }}]" value="{{ old('opening_hours.' . $day, $openingHours[$day] ?? '') }}" placeholder="08:00 - 18:00">
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-3">
                            @foreach($days as $day)
                                @if(!empty($openingHours[$day]))
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ $day }}</span>
                                        <span>{{ $openingHours[$day] }}</span>
                                    </div>
                                @endif
                            @endforeach
                            @if(empty(array_filter($openingHours)))
                                <p class="text-muted mb-0">Aucun horaire renseign�.</p>
                            @endif
                        </div>
                    @endif
                </div>
                
                <div class="profile-section h-100">
                    <h6>Galerie de l'entreprise</h6>
                    @if($editMode)
                        <textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg">{{ old('gallery', is_array($pme->gallery) ? implode(', ', $pme->gallery) : ($pme->gallery ?? '')) }}</textarea>
                    @endif
                    
                    @php $gallery = is_array($pme->gallery) ? $pme->gallery : []; @endphp
                    @if(!empty($gallery))
                        <div class="gallery-grid mt-3">
                            @foreach($gallery as $image)
                                <img src="{{ $image }}" alt="Photo galerie">
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mt-3 mb-0">Aucune image dans la galerie.</p>
                    @endif
                </div>
            </div>
            
            @if($editMode)
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('pme.profile') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            @endif
        </form>
        </div>
    </div>
</div>"""

if old_end in content:
    content = content.replace(old_end, new_end)
    print('Profile edit modal added successfully')
else:
    print('Old end text not found, checking current end...')
    # Show what's at the end
    print('Last 100 chars:', repr(content[-100:]))
    
with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

print('Profile modal update complete')