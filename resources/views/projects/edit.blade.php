@extends('layouts.app')

@section('title', 'Modifier le projet')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Modifier le projet #{{ $project->project_key }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="name" class="form-label">Nom du projet <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name', $project->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="color" class="form-label">Couleur</label>
                    <input type="color" class="form-control" id="color" name="color" value="{{ old('color', $project->color) }}">
                </div>

                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description" name="description" rows="4">{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Statut</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                        <option value="actif" {{ $project->status === 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="archivé" {{ $project->status === 'archivé' ? 'selected' : '' }}>Archivé</option>
                        <option value="terminé" {{ $project->status === 'terminé' ? 'selected' : '' }}>Terminé</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>
            <h5 class="mb-3"><i class="fas fa-toggle-on me-2"></i>Configuration des champs de base</h5>
            <p class="text-muted small">Cochez les champs que vous souhaitez afficher pour ce projet</p>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Champ</th>
                            <th class="text-center" style="width:120px;">Afficher</th>
                            <th class="text-center" style="width:120px;">Obligatoire</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Nom</strong></td>
                            <td class="text-center"><span class="badge bg-success">Toujours</span></td>
                            <td class="text-center"><span class="badge bg-danger">Toujours</span></td>
                        </tr>
                        <tr>
                            <td><strong>Prénom</strong></td>
                            <td class="text-center"><span class="badge bg-success">Toujours</span></td>
                            <td class="text-center"><span class="badge bg-danger">Toujours</span></td>
                        </tr>
                        <tr>
                            <td><strong>Âge</strong></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="show_age" value="1"
                                       {{ old('show_age', $project->show_age) ? 'checked' : '' }}>
                            </td>
                            <td class="text-center"><span class="badge bg-secondary">Optionnel</span></td>
                        </tr>
                        <tr>
                            <td><strong>Sexe</strong></td>
                            <td class="text-center"><span class="badge bg-success">Toujours</span></td>
                            <td class="text-center"><span class="badge bg-danger">Toujours</span></td>
                        </tr>
                        <tr>
                            <td><strong>Téléphone</strong></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="show_telephone" value="1"
                                       {{ old('show_telephone', $project->show_telephone) ? 'checked' : '' }}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="required_telephone" value="1"
                                       {{ old('required_telephone', $project->required_telephone) ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="show_email" value="1"
                                       {{ old('show_email', $project->show_email) ? 'checked' : '' }}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="required_email" value="1"
                                       {{ old('required_email', $project->required_email) ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Adresse</strong></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="show_adresse" value="1"
                                       {{ old('show_adresse', $project->show_adresse) ? 'checked' : '' }}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="required_adresse" value="1"
                                       {{ old('required_adresse', $project->required_adresse) ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Date de naissance</strong></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="show_birth_date" value="1"
                                       {{ old('show_birth_date', $project->show_birth_date) ? 'checked' : '' }}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="required_birth_date" value="1"
                                       {{ old('required_birth_date', $project->required_birth_date) ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Diagnostic</strong></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="show_diagnostic" value="1"
                                       {{ old('show_diagnostic', $project->show_diagnostic) ? 'checked' : '' }}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="required_diagnostic" value="1"
                                       {{ old('required_diagnostic', $project->required_diagnostic) ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Traitement</strong></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="show_traitement" value="1"
                                       {{ old('show_traitement', $project->show_traitement) ? 'checked' : '' }}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="required_traitement" value="1"
                                       {{ old('required_traitement', $project->required_traitement) ? 'checked' : '' }}>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Observation</strong></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="show_observation" value="1"
                                       {{ old('show_observation', $project->show_observation) ? 'checked' : '' }}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="required_observation" value="1"
                                       {{ old('required_observation', $project->required_observation) ? 'checked' : '' }}>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection