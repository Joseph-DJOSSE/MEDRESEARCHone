@extends('layouts.app')

@section('title', 'Mes Projets')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-folder-open me-2"></i>Mes Projets de Recherche</h2>
        <p class="text-muted mb-0">Gérez vos projets et vos études cliniques</p>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Nouveau projet
    </a>
</div>

@if($activeProjectData)
<div class="alert alert-info d-flex justify-content-between align-items-center">
    <div>
        <i class="fas fa-check-circle me-2"></i>
        <strong>Projet actif :</strong>
        <span class="project-badge mx-2" style="background:{{ $activeProjectData->color }}">{{ $activeProjectData->project_key }}</span>
        {{ $activeProjectData->name }}
        {!! $activeProjectData->status_badge !!}
    </div>
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-arrow-right me-1"></i> Accéder
        </a>
        <form action="{{ route('projects.deselect') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-times"></i>
            </button>
        </form>
    </div>
</div>
@endif

@if($projects->count() > 0)
<div class="row">
    @foreach($projects as $project)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100 project-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="project-badge" style="background:{{ $project->color }}">
                            {{ $project->project_key }}
                        </span>
                    </div>
                    {!! $project->status_badge !!}
                </div>

                <h5 class="card-title">{{ $project->name }}</h5>
                <p class="card-text text-muted small">
                    {{ $project->description ? Str::limit($project->description, 100) : 'Aucune description' }}
                </p>

                <div class="row text-center mt-3">
                    <div class="col-6">
                        <div style="font-size:1.5rem;font-weight:700;color:var(--primary-color);">
                            {{ $project->total_patients }}
                        </div>
                        <div class="text-muted small">Patients</div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:1.5rem;font-weight:700;color:#28a745;">
                            {{ $project->patients_today }}
                        </div>
                        <div class="text-muted small">Aujourd'hui</div>
                    </div>
                </div>

                @if($project->fields()->count() > 0)
                <div class="mt-2 text-center">
                    <span class="badge bg-info">{{ $project->fields()->count() }} champs personnalisés</span>
                </div>
                @endif
            </div>

            <div class="card-footer bg-transparent d-flex gap-2 flex-wrap">
                @if($project->status === 'actif')
                    @if($activeProjectData && $activeProjectData->id === $project->id)
                        <button class="btn btn-success btn-sm disabled" style="flex:1;">
                            <i class="fas fa-check me-1"></i> Actif
                        </button>
                    @else
                        <form action="{{ route('projects.select', $project) }}" method="POST" style="flex:1;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm w-100 py-1 px-2" style="font-size:0.8rem;">
                                <i class="fas fa-play me-1"></i> Sélectionner
                            </button>
                        </form>
                    @endif
                @else
                    <button class="btn btn-secondary btn-sm disabled" style="flex:1;">
                        <i class="fas fa-lock me-1"></i> {{ ucfirst($project->status) }}
                    </button>
                @endif

                <a href="{{ route('projects.show', $project) }}" class="btn btn-info btn-sm" title="Détails">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning btn-sm" title="Modifier">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm delete-confirm" title="Supprimer le projet">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="text-center py-5">
    <i class="fas fa-folder-open" style="font-size:4rem;color:#dee2e6;"></i>
    <h4 class="mt-3">Aucun projet</h4>
    <p class="text-muted">Créez votre premier projet de recherche</p>
    <a href="{{ route('projects.create') }}" class="btn btn-primary mt-2">
        <i class="fas fa-plus me-1"></i> Créer un projet
    </a>
</div>
@endif
@endsection