@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <span class="project-badge" style="background:{{ $project->color }}">{{ $project->project_key }}</span>
            {{ $project->name }}
        </h2>
        <p class="text-muted mb-0">{{ $project->description }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i> Modifier
        </a>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card text-center">
            <div class="stat-number">{{ $totalPatients }}</div>
            <div class="stat-label">Total patients</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card text-center">
            <div class="stat-number" style="color:#28a745;">{{ $patientsToday }}</div>
            <div class="stat-label">Aujourd'hui</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card text-center">
            <div class="stat-number" style="color:#6f42c1;">{{ $femmes }}</div>
            <div class="stat-label">Femmes</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card text-center">
            <div class="stat-number" style="color:#fd7e14;">{{ $hommes }}</div>
            <div class="stat-label">Hommes</div>
        </div>
    </div>
</div>

<!-- SECTION PARTAGE -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-share-alt me-2"></i>Partager ce projet</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('projects.share', $project) }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-6">
                <select class="form-select" name="user_id" required>
                    <option value="">Sélectionner un utilisateur...</option>
                    @foreach($availableUsers as $user)
                        @if(!$project->sharedUsers->contains($user->id) && $user->id != $project->user_id)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="permission" required>
                    <option value="view">🔍 Consultation</option>
                    <option value="edit">✏️ Édition</option>
                    <option value="admin">👑 Administration</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-user-plus me-1"></i> Partager
                </button>
            </div>
        </form>

        <hr>
        <h6 class="mb-3">Utilisateurs ayant accès à ce projet</h6>

        @if($project->sharedUsers->count() > 0 || $project->user_id == auth()->id())
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Rôle</th>
                        <th>Permission</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>{{ $project->user->name }}</strong>
                            <span class="badge bg-primary ms-2">Propriétaire</span>
                        </td>
                        <td>{{ $project->user->role }}</td>
                        <td><span class="badge bg-danger">👑 Admin</span></td>
                        <td>-</td>
                    </tr>
                    @foreach($project->sharedUsers as $sharedUser)
                    <tr>
                        <td>{{ $sharedUser->name }}</td>
                        <td>{{ $sharedUser->role }}</td>
                        <td>
                            <span class="badge {{ $sharedUser->pivot->permission == 'admin' ? 'bg-danger' : ($sharedUser->pivot->permission == 'edit' ? 'bg-warning' : 'bg-info') }}">
                                @if($sharedUser->pivot->permission == 'admin') 👑 Admin
                                @elseif($sharedUser->pivot->permission == 'edit') ✏️ Édition
                                @else 🔍 Consultation @endif
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <form action="{{ route('projects.update-permission', [$project, $sharedUser]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <select name="permission" class="form-select form-select-sm d-inline-block" style="width:auto;display:inline-block;" onchange="this.form.submit()">
                                        <option value="view" {{ $sharedUser->pivot->permission == 'view' ? 'selected' : '' }}>🔍 Consultation</option>
                                        <option value="edit" {{ $sharedUser->pivot->permission == 'edit' ? 'selected' : '' }}>✏️ Édition</option>
                                        <option value="admin" {{ $sharedUser->pivot->permission == 'admin' ? 'selected' : '' }}>👑 Admin</option>
                                    </select>
                                </form>
                                <form action="{{ route('projects.remove-access', [$project, $sharedUser]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Retirer l\'accès à cet utilisateur ?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-muted">Aucun utilisateur partagé.</p>
        @endif
    </div>
</div>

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
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection