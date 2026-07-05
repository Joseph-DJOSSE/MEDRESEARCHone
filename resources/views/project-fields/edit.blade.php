@extends('layouts.app')

@section('title', 'Modifier le champ - ' . $project->name)

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Modifier le champ : {{ $field->field_name }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('fields.update', $field) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="field_name" class="form-label">Nom du champ <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('field_name') is-invalid @enderror"
                           id="field_name" name="field_name" value="{{ old('field_name', $field->field_name) }}" required>
                    @error('field_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="field_type" class="form-label">Type de champ <span class="text-danger">*</span></label>
                    <select class="form-select @error('field_type') is-invalid @enderror" id="field_type" name="field_type" required>
                        @foreach($fieldTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('field_type', $field->field_type) == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('field_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3" id="optionsDiv" style="{{ in_array($field->field_type, ['select', 'multiselect']) ? 'display:block;' : 'display:none;' }}">
                    <label for="field_options" class="form-label">Options <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('field_options') is-invalid @enderror"
                              id="field_options" name="field_options" rows="5">{{ old('field_options', in_array($field->field_type, ['select', 'multiselect']) && $field->field_options ? implode("\n", json_decode($field->field_options, true) ?? []) : '') }}</textarea>
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Une option par ligne. Pour les types <strong>"Liste déroulante"</strong> ou <strong>"Liste déroulante (choix multiples)"</strong>.
                    </small>
                    @error('field_options')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="placeholder" class="form-label">Texte indicatif</label>
                    <input type="text" class="form-control" id="placeholder" name="placeholder" value="{{ old('placeholder', $field->placeholder) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="help_text" class="form-label">Texte d'aide</label>
                    <input type="text" class="form-control" id="help_text" name="help_text" value="{{ old('help_text', $field->help_text) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" id="is_required" name="is_required" value="1" {{ old('is_required', $field->is_required) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_required">
                            <i class="fas fa-asterisk text-danger me-1"></i> Champ obligatoire
                        </label>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $field->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            <i class="fas fa-check-circle text-success me-1"></i> Champ actif
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Mettre à jour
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
        } else {
            optionsDiv.style.display = 'none';
        }
    });
</script>
@endsection