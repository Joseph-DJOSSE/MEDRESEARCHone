@extends('layouts.app')

@section('title', 'Gestion des champs - ' . $project->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <span class="project-badge" style="background:{{ $project->color }}">{{ $project->project_key }}</span>
            {{ $project->name }}
        </h2>
        <p class="text-muted mb-0">Gestion des champs personnalisés</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('fields.create', $project) }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Ajouter un champ
        </a>
        <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>
    Les champs personnalisés apparaîtront dans le formulaire d'ajout de patient.
    <strong>Types disponibles :</strong> Texte, Nombre, Date, Liste déroulante, Cases à cocher, Oui/Non, Zone de texte, Email, Téléphone.
</div>

@if($fields->count() > 0)
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width:50px;">Ordre</th>
                        <th>Nom du champ</th>
                        <th>Type</th>
                        <th>Options</th>
                        <th class="text-center">Obligatoire</th>
                        <th class="text-center">Actif</th>
                        <th style="width:120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fields as $field)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $field->field_order }}</span></td>
                        <td><strong>{{ $field->field_name }}</strong></td>
                        <td>
                            <span class="badge bg-info">
                                {{ App\Models\ProjectField::getFieldTypes()[$field->field_type] ?? $field->field_type }}
                            </span>
                        </td>
                        <td>
                            @if(in_array($field->field_type, ['select', 'checkbox_multiple']) && $field->field_options)
                                @php $options = json_decode($field->field_options, true); @endphp
                                <span class="badge bg-secondary">{{ count($options) }} options</span>
                                <small class="text-muted d-block">{{ implode(', ', array_slice($options, 0, 3)) }}{{ count($options) > 3 ? '...' : '' }}</small>
                            @elseif($field->field_type === 'checkbox_yesno')
                                <span class="badge bg-secondary">Oui / Non</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($field->is_required)
                                <span class="badge bg-danger">Oui</span>
                            @else
                                <span class="badge bg-secondary">Non</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($field->is_active)
                                <span class="badge bg-success">Actif</span>
                            @else
                                <span class="badge bg-secondary">Inactif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('fields.edit', $field) }}" class="btn btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('fields.destroy', $field) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger delete-confirm" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="text-center py-5">
    <i class="fas fa-cogs" style="font-size:4rem;color:#dee2e6;"></i>
    <h4 class="mt-3">Aucun champ personnalisé</h4>
    <p class="text-muted">Ajoutez des champs pour collecter des données spécifiques à votre projet</p>
    <a href="{{ route('fields.create', $project) }}" class="btn btn-primary mt-2">
        <i class="fas fa-plus me-1"></i> Ajouter un champ
    </a>
</div>
@endif
@endsection