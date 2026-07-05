@extends('layouts.app')

@section('title', 'Ajouter un champ - ' . $project->name)

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Ajouter un champ personnalisé</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('fields.store', $project) }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="field_name" class="form-label">Nom du champ <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('field_name') is-invalid @enderror"
                           id="field_name" name="field_name" value="{{ old('field_name') }}" required
                           placeholder="Ex: Poids, Groupe sanguin, Symptômes...">
                    @error('field_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="field_type" class="form-label">Type de champ <span class="text-danger">*</span></label>
                    <select class="form-select @error('field_type') is-invalid @enderror" id="field_type" name="field_type" required>
                        <option value="">Sélectionner...</option>
                        @foreach($fieldTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('field_type') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('field_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3" id="optionsDiv" style="display:none;">
                    <label for="field_options" class="form-label">Options <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('field_options') is-invalid @enderror"
                              id="field_options" name="field_options" rows="5"
                              placeholder="Option 1&#10;Option 2&#10;Option 3">{{ old('field_options') }}</textarea>
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Une option par ligne. Utilisez ce champ pour les types <strong>"Liste déroulante"</strong> ou <strong>"Liste déroulante (choix multiples)"</strong>.
                    </small>
                    @error('field_options')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="placeholder" class="form-label">Texte indicatif</label>
                    <input type="text" class="form-control" id="placeholder" name="placeholder" value="{{ old('placeholder') }}">
                    <small class="text-muted">Ex: "Entrez le poids en kg"</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="help_text" class="form-label">Texte d'aide</label>
                    <input type="text" class="form-control" id="help_text" name="help_text" value="{{ old('help_text') }}">
                    <small class="text-muted">Apparaîtra sous le champ</small>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" id="is_required" name="is_required" value="1" {{ old('is_required') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_required">
                            <i class="fas fa-asterisk text-danger me-1"></i> Champ obligatoire
                        </label>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">
                            <i class="fas fa-check-circle text-success me-1"></i> Champ actif
                        </label>
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-lightbulb me-2"></i>
                <strong>Conseil :</strong>
                <ul class="mb-0 mt-1">
                    <li>Utilisez <strong>"Liste déroulante (choix unique)"</strong> pour un choix unique.</li>
                    <li>Utilisez <strong>"Liste déroulante (choix multiples)"</strong> pour plusieurs choix possibles.</li>
                    <li>Utilisez <strong>"Oui / Non"</strong> pour une question binaire.</li>
                </ul>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Ajouter le champ
                </button>
                <a href="{{ route('fields.index', $project) }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('field_type').addEventListener('change', function() {
        var optionsDiv = document.getElementById('optionsDiv');
        var fieldType = this.value;

        if (fieldType === 'select' || fieldType === 'multiselect') {
            optionsDiv.style.display = 'block';
            document.getElementById('field_options').setAttribute('required', 'required');
        } else {
            optionsDiv.style.display = 'none';
            document.getElementById('field_options').removeAttribute('required');
        }
    });

    // Vérifier au chargement
    var fieldType = document.getElementById('field_type').value;
    if (fieldType === 'select' || fieldType === 'multiselect') {
        document.getElementById('optionsDiv').style.display = 'block';
    }
</script>
@endsection