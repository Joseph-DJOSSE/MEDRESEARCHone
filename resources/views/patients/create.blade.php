@extends('layouts.app')

@section('title', 'Ajouter un patient - ' . $project->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <span class="project-badge" style="background:{{ $project->color }}">{{ $project->project_key }}</span>
            {{ $project->name }}
        </h2>
        <p class="text-muted mb-0">Ajouter un patient</p>
    </div>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h4 class="mb-0"><i class="fas fa-user-plus me-2 text-primary"></i>Nouveau patient</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('patients.store') }}" method="POST">
            @csrf

            <!-- SECTION : INFORMATIONS PERSONNELLES -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2 text-primary">
                    <i class="fas fa-id-card me-2"></i>Informations personnelles
                </h5>
                <div class="row g-3 mt-2">
                    <!-- NOM -->
                    <div class="col-md-6">
                        <label for="nom" class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                               id="nom" name="nom" value="{{ old('nom') }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- PRÉNOM -->
                    <div class="col-md-6">
                        <label for="prenom" class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                               id="prenom" name="prenom" value="{{ old('prenom') }}" required>
                        @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- ÂGE -->
                    @if($project->show_age)
                    <div class="col-md-3">
                        <label for="age" class="form-label fw-semibold">Âge</label>
                        <input type="number" class="form-control @error('age') is-invalid @enderror"
                               id="age" name="age" value="{{ old('age') }}" min="0" max="150">
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <!-- SEXE -->
                    <div class="col-md-3">
                        <label for="sexe" class="form-label fw-semibold">Sexe <span class="text-danger">*</span></label>
                        <select class="form-select @error('sexe') is-invalid @enderror" id="sexe" name="sexe" required>
                            <option value="">Sélectionner</option>
                            <option value="Homme" {{ old('sexe') == 'Homme' ? 'selected' : '' }}>Homme</option>
                            <option value="Femme" {{ old('sexe') == 'Femme' ? 'selected' : '' }}>Femme</option>
                        </select>
                        @error('sexe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- DATE DE NAISSANCE -->
                    @if($project->show_birth_date)
                    <div class="col-md-3">
                        <label for="birth_date" class="form-label fw-semibold">Date de naissance
                            @if($project->required_birth_date)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                               id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                               {{ $project->required_birth_date ? 'required' : '' }}>
                        @error('birth_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <!-- TÉLÉPHONE -->
                    @if($project->show_telephone)
                    <div class="col-md-3">
                        <label for="telephone" class="form-label fw-semibold">Téléphone
                            @if($project->required_telephone)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input type="tel" class="form-control @error('telephone') is-invalid @enderror"
                               id="telephone" name="telephone" value="{{ old('telephone') }}"
                               {{ $project->required_telephone ? 'required' : '' }}>
                        @error('telephone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif
                </div>
            </div>

            <!-- SECTION : COORDONNÉES -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2 text-primary">
                    <i class="fas fa-address-card me-2"></i>Coordonnées
                </h5>
                <div class="row g-3 mt-2">
                    <!-- EMAIL -->
                    @if($project->show_email)
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email
                            @if($project->required_email)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}"
                               {{ $project->required_email ? 'required' : '' }}>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <!-- ADRESSE -->
                    @if($project->show_adresse)
                    <div class="col-md-12">
                        <label for="adresse" class="form-label fw-semibold">Adresse
                            @if($project->required_adresse)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <textarea class="form-control @error('adresse') is-invalid @enderror"
                                  id="adresse" name="adresse" rows="2"
                                  {{ $project->required_adresse ? 'required' : '' }}>{{ old('adresse') }}</textarea>
                        @error('adresse')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif
                </div>
            </div>

            <!-- SECTION : INFORMATIONS MÉDICALES -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2 text-primary">
                    <i class="fas fa-stethoscope me-2"></i>Informations médicales
                </h5>
                <div class="row g-3 mt-2">
                    <!-- DIAGNOSTIC -->
                    @if($project->show_diagnostic)
                    <div class="col-md-12">
                        <label for="diagnostic" class="form-label fw-semibold">Diagnostic
                            @if($project->required_diagnostic)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input type="text" class="form-control @error('diagnostic') is-invalid @enderror"
                               id="diagnostic" name="diagnostic" value="{{ old('diagnostic') }}"
                               {{ $project->required_diagnostic ? 'required' : '' }}>
                        @error('diagnostic')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <!-- TRAITEMENT -->
                    @if($project->show_traitement)
                    <div class="col-md-12">
                        <label for="traitement" class="form-label fw-semibold">Traitement
                            @if($project->required_traitement)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <textarea class="form-control @error('traitement') is-invalid @enderror"
                                  id="traitement" name="traitement" rows="3"
                                  {{ $project->required_traitement ? 'required' : '' }}>{{ old('traitement') }}</textarea>
                        @error('traitement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <!-- OBSERVATION -->
                    @if($project->show_observation)
                    <div class="col-md-12">
                        <label for="observation" class="form-label fw-semibold">Observation
                            @if($project->required_observation)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <textarea class="form-control @error('observation') is-invalid @enderror"
                                  id="observation" name="observation" rows="3"
                                  {{ $project->required_observation ? 'required' : '' }}>{{ old('observation') }}</textarea>
                        @error('observation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif
                </div>
            </div>

            <!-- SECTION : CHAMPS PERSONNALISÉS -->
            @if($fields->count() > 0)
            <div class="mb-4">
                <h5 class="border-bottom pb-2 text-primary">
                    <i class="fas fa-cogs me-2"></i>Champs personnalisés
                </h5>
                <div class="row g-3 mt-2">
                    @foreach($fields as $field)
                        <div class="col-md-6">
                            {!! $field->input_html !!}
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- BOUTONS -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Enregistrer
                </button>
                <a href="{{ route('patients.index') }}" class="btn btn-secondary px-4">
                    <i class="fas fa-times me-1"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection