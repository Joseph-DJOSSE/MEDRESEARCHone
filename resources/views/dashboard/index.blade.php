@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <span class="project-badge" style="background:{{ $project->color }}">{{ $project->project_key }}</span>
            {{ $project->name }}
        </h2>
        <p class="text-muted mb-0">Tableau de bord du projet</p>
    </div>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Ajouter un patient
    </a>
</div>

<!-- STATISTIQUES -->
<div class="row g-3">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $totalPatients }}</div>
                    <div class="stat-label">Total patients</div>
                </div>
                <div class="stat-icon" style="background:var(--primary-light);color:var(--primary-color);">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number" style="color:#28a745;">{{ $patientsToday }}</div>
                    <div class="stat-label">Aujourd'hui</div>
                </div>
                <div class="stat-icon" style="background:#d4edda;color:#28a745;">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number" style="color:#6f42c1;">{{ $femmes }}</div>
                    <div class="stat-label">Femmes</div>
                </div>
                <div class="stat-icon" style="background:#e8daef;color:#6f42c1;">
                    <i class="fas fa-female"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number" style="color:#fd7e14;">{{ $hommes }}</div>
                    <div class="stat-label">Hommes</div>
                </div>
                <div class="stat-icon" style="background:#ffe5d0;color:#fd7e14;">
                    <i class="fas fa-male"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ACTIONS RAPIDES -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Actions rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('patients.index') }}" class="btn btn-primary">
                        <i class="fas fa-list me-1"></i> Voir les patients
                    </a>
                    <a href="{{ route('patients.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i> Ajouter
                    </a>
                    <a href="{{ route('fields.index', $project) }}" class="btn btn-info">
                        <i class="fas fa-cogs me-1"></i> Gérer les champs
                    </a>
                    <a href="{{ route('export.excel') }}" class="btn btn-secondary">
                        <i class="fas fa-file-excel me-1"></i> Exporter
                    </a>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-file-import me-1"></i> Importer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations du projet</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th style="width:50%;">Statut</th>
                        <td>{!! $project->status_badge !!}</td>
                    </tr>
                    <tr>
                        <th>Champs personnalisés</th>
                        <td>{{ $project->fields()->count() }}</td>
                    </tr>
                    <tr>
                        <th>Créé le</th>
                        <td>{{ $project->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-link ps-0">
                    <i class="fas fa-arrow-right me-1"></i> Voir les détails du projet
                </a>
            </div>
        </div>
    </div>
</div>

<!-- DERNIERS PATIENTS -->
@if($recentPatients->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Derniers patients ajoutés</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Âge</th>
                        <th class="hide-on-mobile">Sexe</th>
                        <th class="hide-on-mobile">Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentPatients as $patient)
                    <tr>
                        <td><span class="badge bg-primary">{{ $patient->patient_number }}</span></td>
                        <td>{{ $patient->nom }}</td>
                        <td>{{ $patient->prenom }}</td>
                        <td>{{ $patient->age }} ans</td>
                        <td class="hide-on-mobile">{{ $patient->sexe }}</td>
                        <td class="hide-on-mobile">{{ $patient->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('patients.show', $patient) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection