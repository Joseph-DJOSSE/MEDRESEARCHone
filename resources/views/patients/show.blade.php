@extends('layouts.app')

@section('title', 'Détails du patient - ' . $project->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <span class="project-badge" style="background:{{ $project->color }}">{{ $project->project_key }}</span>
            {{ $project->name }}
        </h2>
        <p class="text-muted mb-0">Détails du patient #{{ $patient->patient_number }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning" title="Modifier le patient">
            <i class="fas fa-edit me-1"></i> Modifier
        </a>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary" title="Retour à la liste">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5 class="border-bottom pb-2"><i class="fas fa-user me-2"></i>Informations personnelles</h5>
                <table class="table table-bordered">
                    <tr>
                        <th style="width:40%;">Numéro</th>
                        <td><span class="badge bg-primary">{{ $patient->patient_number }}</span></td>
                    </tr>
                    @if($project->show_nom)
                    <tr>
                        <th>Nom</th>
                        <td>{{ $patient->nom }}</td>
                    </tr>
                    @endif
                    @if($project->show_prenom)
                    <tr>
                        <th>Prénom</th>
                        <td>{{ $patient->prenom }}</td>
                    </tr>
                    @endif
                    @if($project->show_age)
                    <tr>
                        <th>Âge</th>
                        <td>{{ $patient->age }} ans</td>
                    </tr>
                    @endif
                    @if($project->show_birth_date)
                    <tr>
                        <th>Date de naissance</th>
                        <td>{{ $patient->birth_date ? $patient->birth_date->format('d/m/Y') : 'Non renseignée' }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Sexe</th>
                        <td>{{ $patient->sexe }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <h5 class="border-bottom pb-2"><i class="fas fa-address-card me-2"></i>Coordonnées</h5>
                <table class="table table-bordered">
                    @if($project->show_telephone)
                    <tr>
                        <th>Téléphone</th>
                        <td>{{ $patient->telephone ?? 'Non renseigné' }}</td>
                    </tr>
                    @endif
                    @if($project->show_email)
                    <tr>
                        <th>Email</th>
                        <td>{{ $patient->email ?? 'Non renseigné' }}</td>
                    </tr>
                    @endif
                    @if($project->show_adresse)
                    <tr>
                        <th>Adresse</th>
                        <td>{{ $patient->adresse ?? 'Non renseignée' }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Projet</th>
                        <td>
                            <span class="project-badge" style="background:{{ $project->color }}">{{ $project->project_key }}</span>
                            {{ $project->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>Date d'ajout</th>
                        <td>{{ $patient->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Dernière modification</th>
                        <td>{{ $patient->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($project->show_diagnostic)
        <div class="row mt-3">
            <div class="col-md-12">
                <h5 class="border-bottom pb-2"><i class="fas fa-stethoscope me-2"></i>Diagnostic</h5>
                <p>{{ $patient->diagnostic ?? 'Non renseigné' }}</p>
            </div>
        </div>
        @endif

        @if($project->show_traitement)
        <div class="row">
            <div class="col-md-12">
                <h5 class="border-bottom pb-2"><i class="fas fa-pills me-2"></i>Traitement</h5>
                <p>{{ $patient->traitement ?? 'Non renseigné' }}</p>
            </div>
        </div>
        @endif

        @if($project->show_observation)
        <div class="row">
            <div class="col-md-12">
                <h5 class="border-bottom pb-2"><i class="fas fa-comment me-2"></i>Observation</h5>
                <p>{{ $patient->observation ?? 'Non renseigné' }}</p>
            </div>
        </div>
        @endif

        <!-- CHAMPS PERSONNALISÉS -->
        @php $customFields = $project->activeFields; @endphp
        @if($customFields->count() > 0)
        <div class="row mt-3">
            <div class="col-md-12">
                <h5 class="border-bottom pb-2"><i class="fas fa-cogs me-2"></i>Champs personnalisés</h5>
                <div class="row">
                    @foreach($customFields as $field)
                    <div class="col-md-6">
                        <div class="mb-3 p-2 bg-light rounded">
                            <strong>{{ $field->field_name }}</strong>
                            <p class="text-muted mb-0">
                                @php
                                    $rawValue = $patient->getFieldValue($field->id);
                                    $displayValue = $rawValue;

                                    if ($field->field_type === 'checkbox_multiple') {
                                        $decoded = json_decode($rawValue, true);
                                        if (is_array($decoded) && !empty($decoded)) {
                                            $displayValue = '<span class="badge bg-success me-1">' . implode('</span> <span class="badge bg-success me-1">', $decoded) . '</span>';
                                        } else {
                                            $displayValue = '<span class="text-muted">Aucune option sélectionnée</span>';
                                        }
                                    } elseif ($field->field_type === 'checkbox_yesno') {
                                        $displayValue = $rawValue == 1 ? '<span class="badge bg-success">Oui</span>' : ($rawValue === '0' ? '<span class="badge bg-danger">Non</span>' : '<span class="text-muted">Non renseigné</span>');
                                    }

                                    $displayValue = $displayValue ?: '<span class="text-muted">Non renseigné</span>';
                                @endphp
                                {!! $displayValue !!}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection