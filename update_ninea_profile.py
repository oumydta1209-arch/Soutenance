with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Add NINEA field in the "Informations générales" edit section (after company_name and sector)
old_generales_edit = """@if($editMode)
            <div class="row g-3 mt-3">
                <div class="col-12"><label class="form-label">Nom de l'entreprise</label><input type="text" name="company_name" class="form-control" value="{{ old('company_name', $pme->company_name) }}"></div>
                <div class="col-6"><label class="form-label">Secteur</label><input type="text" name="sector" class="form-control" value="{{ old('sector', $pme->sector) }}"></div>
                <div class="col-6"><label class="form-label">Région</label><input type="text" name="region" class="form-control" value="{{ old('region', $pme->region) }}"></div>
                <div class="col-6"><label class="form-label">Année de création</label><input type="text" class="form-control" value="{{ $pme->year_created ?? '—' }}" disabled></div>
                <div class="col-6"><label class="form-label">Années d'expérience</label><input type="number" name="years_experience" class="form-control" value="{{ old('years_experience', $pme->years_experience) }}"></div>
                <div class="col-12"><label class="form-label">Type d'entreprise</label><input type="text" class="form-control" value="{{ $pme->type ?? 'PME' }}" disabled></div>
            </div>"""

new_generales_edit = """@if($editMode)
            <div class="row g-3 mt-3">
                <div class="col-12"><label class="form-label">Nom de l'entreprise</label><input type="text" name="company_name" class="form-control" value="{{ old('company_name', $pme->company_name) }}"></div>
                <div class="col-6"><label class="form-label">Secteur</label><input type="text" name="sector" class="form-control" value="{{ old('sector', $pme->sector) }}"></div>
                <div class="col-6"><label class="form-label">Région</label><input type="text" name="region" class="form-control" value="{{ old('region', $pme->region) }}"></div>
                <div class="col-4"><label class="form-label">NINEA</label><input type="text" name="ninea" class="form-control" value="{{ old('ninea', $pme->ninea) }}"></div>
                <div class="col-4"><label class="form-label">Année de création</label><input type="text" class="form-control" value="{{ $pme->year_created ?? '—' }}" disabled></div>
                <div class="col-4"><label class="form-label">Type d'entreprise</label><input type="text" class="form-control" value="{{ $pme->type ?? 'PME' }}" disabled></div>
                <div class="col-6"><label class="form-label">Années d'expérience</label><input type="number" name="years_experience" class="form-control" value="{{ old('years_experience', $pme->years_experience) }}"></div>
            </div>"""

if old_generales_edit in content:
    content = content.replace(old_generales_edit, new_generales_edit)
    print('Updated Informations générales edit section')
else:
    print('Old text not found for edit section')

# Also update the display mode (non-edit) to show NINEA
old_generales_display = """@else
            <dl class="profile-info mt-3 mb-0">
                <dt>Nom de l'entreprise</dt><dd>{{ $pme->company_name }}</dd>
                <dt>Secteur</dt><dd>{{ $pme->sector ?? '—' }}</dd>
                <dt>Région / Ville</dt><dd>{{ $pme->region ?? $pme->city ?? '—' }}</dd>
                <dt>Année de création</dt><dd>{{ $pme->year_created ?? '—' }}</dd>
                <dt>Années d'expérience</dt><dd>{{ $pme->years_experience ?? '—' }}</dd>
                <dt>Nombre d'employés</dt><dd>{{ $pme->employees_count ?? '—' }}</dd>
                <dt>Type d'entreprise</dt><dd>{{ $pme->type ?? 'PME' }}</dd>
            </dl>"""

new_generales_display = """@else
            <dl class="profile-info mt-3 mb-0">
                <dt>Nom de l'entreprise</dt><dd>{{ $pme->company_name }}</dd>
                <dt>Secteur</dt><dd>{{ $pme->sector ?? '—' }}</dd>
                <dt>Région / Ville</dt><dd>{{ $pme->region ?? $pme->city ?? '—' }}</dd>
                <dt>NINEA</dt><dd>{{ $pme->ninea ?? '—' }}</dd>
                <dt>Année de création</dt><dd>{{ $pme->year_created ?? '—' }}</dd>
                <dt>Années d'expérience</dt><dd>{{ $pme->years_experience ?? '—' }}</dd>
                <dt>Nombre d'employés</dt><dd>{{ $pme->employees_count ?? '—' }}</dd>
                <dt>Type d'entreprise</dt><dd>{{ $pme->type ?? 'PME' }}</dd>
            </dl>"""

if old_generales_display in content:
    content = content.replace(old_generales_display, new_generales_display)
    print('Updated Informations générales display section')
else:
    print('Old text not found for display section')

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

print('Profile view updated successfully')