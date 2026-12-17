{{--
    Partial réutilisable : affiche les champs supplémentaires propres au secteur
    de la PME (délai, stock, portions...), déterminés côté serveur.

    Variables attendues :
    - $extraFields : tableau des champs à afficher (clé => définition)
    - $values (optionnel) : valeurs déjà enregistrées, pour le formulaire de modification
--}}
@if (count($extraFields) > 0)
    <div class="border rounded-3 p-3 mb-2" style="background:#f8f9fa;">
        <p class="small fw-bold text-muted mb-2">
            <i class="fa-solid fa-sliders me-1"></i>Champs spécifiques à votre secteur
        </p>
        @foreach ($extraFields as $key => $field)
            <div class="mb-2">
                <label class="form-label small">{{ $field['label'] }}</label>

                @if ($field['type'] === 'select')
                    <select name="extra[{{ $key }}]" class="form-select form-select-sm">
                        <option value="">--</option>
                        @foreach ($field['options'] as $option)
                            <option {{ (($values[$key] ?? null) === $option) ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="{{ $field['type'] }}" name="extra[{{ $key }}]" class="form-control form-control-sm"
                           placeholder="{{ $field['placeholder'] ?? '' }}" value="{{ $values[$key] ?? '' }}">
                @endif
            </div>
        @endforeach
    </div>
@endif
