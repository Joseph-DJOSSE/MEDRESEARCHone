@extends('layouts.app')

@section('title', 'Dashboard Administrateur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Administrateur</h2>
        <p class="text-muted mb-0">Vue d'ensemble de l'application</p>
    </div>
</div>

<!-- STATISTIQUES GLOBALES -->
<div class="row g-3">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['users'] }}</div>
                    <div class="stat-label">Utilisateurs</div>
                </div>
                <div class="stat-icon" style="background:var(--primary-light);color:var(--primary-color);">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number" style="color:#6f42c1;">{{ $stats['admins'] }}</div>
                    <div class="stat-label">Administrateurs</div>
                </div>
                <div class="stat-icon" style="background:#e8daef;color:#6f42c1;">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number" style="color:#0d6efd;">{{ $stats['researchers'] }}</div>
                    <div class="stat-label">Chercheurs</div>
                </div>
                <div class="stat-icon" style="background:var(--primary-light);color:var(--primary-color);">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number" style="color:#28a745;">{{ $stats['active_users'] }}</div>
                    <div class="stat-label">Comptes actifs</div>
                </div>
                <div class="stat-icon" style="background:#d4edda;color:#28a745;">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['projects'] }}</div>
                    <div class="stat-label">Projets</div>
                </div>
                <div class="stat-icon" style="background:#fff3cd;color:#ffc107;">
                    <i class="fas fa-folder"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['patients'] }}</div>
                    <div class="stat-label">Patients</div>
                </div>
                <div class="stat-icon" style="background:#f8d7da;color:#dc3545;">
                    <i class="fas fa-heartbeat"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number" style="color:#ffc107;">{{ $stats['pending_users'] }}</div>
                    <div class="stat-label">Comptes en attente</div>
                </div>
                <div class="stat-icon" style="background:#fff3cd;color:#ffc107;">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DERNIERS UTILISATEURS ET ACTIVITÉS -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Derniers utilisateurs inscrits</h5>
            </div>
            <div class="card-body">
                @if($recentUsers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{!! $user->role_badge !!}</td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center">Aucun utilisateur inscrit</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Dernières activités</h5>
            </div>
            <div class="card-body">
                @if($recentLogs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Action</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentLogs as $log)
                            <tr>
                                <td>{{ $log->user ? $log->user->name : 'Système' }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $log->action }}</span>
                                    <small class="d-block text-muted">{{ Str::limit($log->description, 50) }}</small>
                                </td>
                                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center">Aucune activité récente</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
                <i class="fas fa-users-cog me-1"></i> Gérer les utilisateurs
            </a>
            <a href="{{ route('admin.users.pending') }}" class="btn btn-warning">
                <i class="fas fa-user-clock me-1"></i> Comptes en attente
                @if($stats['pending_users'] > 0)
                    <span class="badge bg-danger ms-1">{{ $stats['pending_users'] }}</span>
                @endif
            </a>
            <a href="{{ route('admin.activity-logs') }}" class="btn btn-secondary">
                <i class="fas fa-history me-1"></i> Voir tout le journal
            </a>
        </div>
    </div>
</div>
@endsection