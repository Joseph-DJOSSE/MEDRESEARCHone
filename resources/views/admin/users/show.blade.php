@extends('layouts.app')

@section('title', 'Détails de l\'utilisateur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-user me-2"></i>Détails de l'utilisateur</h2>
        <p class="text-muted mb-0">Informations et statistiques du compte</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i> Modifier
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Informations personnelles</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width:40%;">ID</th>
                        <td>#{{ $user->id }}</td>
                    </tr>
                    <tr>
                        <th>Nom</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Rôle</th>
                        <td>{!! $user->role_badge !!}</td>
                    </tr>
                    <tr>
                        <th>Statut</th>
                        <td>{!! $user->status_badge !!}</td>
                    </tr>
                    <tr>
                        <th>Inscrit le</th>
                        <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Dernière connexion</th>
                        <td>{{ $stats['last_login'] }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistiques</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['total_projects'] }}</div>
                            <div class="stat-label">Projets</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['total_patients'] }}</div>
                            <div class="stat-label">Patients</div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['total_logs'] }}</div>
                            <div class="stat-label">Actions réalisées</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($user->activityLogs->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Dernières actions</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($user->activityLogs->take(10) as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
                        <td>{{ $log->description }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection