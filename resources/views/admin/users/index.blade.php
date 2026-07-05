@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-users-cog me-2"></i>Gestion des utilisateurs</h2>
        <p class="text-muted mb-0">Gérer les comptes des chercheurs et administrateurs</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus me-1"></i> Ajouter un utilisateur
    </a>
</div>

<!-- STATISTIQUES -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total utilisateurs</div>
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
                    <div class="stat-number" style="color:#dc3545;">{{ $stats['admins'] }}</div>
                    <div class="stat-label">Administrateurs</div>
                </div>
                <div class="stat-icon" style="background:#f8d7da;color:#dc3545;">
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
                    <div class="stat-number" style="color:#28a745;">{{ $stats['active'] }}</div>
                    <div class="stat-label">Comptes actifs</div>
                </div>
                <div class="stat-icon" style="background:#d4edda;color:#28a745;">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RECHERCHE -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" name="search" 
                       placeholder="Rechercher par nom ou email..." 
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="role">
                    <option value="">Tous les rôles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateurs</option>
                    <option value="researcher" {{ request('role') == 'researcher' ? 'selected' : '' }}>Chercheurs</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i> Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- LISTE -->
<div class="card">
    <div class="card-body">
        @if($users->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Abonnement</th>  <!-- NOUVEAU -->
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" 
                                 style="width:35px;height:35px;border-radius:50%;object-fit:cover;">
                        </td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{!! $user->role_badge !!}</td>
                        <td>{!! $user->status_badge !!}</td>
                        <td>
                            @if($user->isUnlimited())
                                <span class="badge bg-success">Illimité</span>
                            @else
                                <span class="badge bg-secondary">Gratuit ({{ $user->getRemainingProjects() }} restants)</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-{{ $user->is_active ? 'secondary' : 'success' }}" 
                                                title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}">
                                            <i class="fas fa-{{ $user->is_active ? 'user-slash' : 'user-check' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger delete-confirm" title="Supprimer">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center">
            {{ $users->withQueryString()->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-users-slash" style="font-size:3rem;color:#dee2e6;"></i>
            <h5 class="mt-3">Aucun utilisateur</h5>
            <p class="text-muted">Aucun utilisateur ne correspond à votre recherche.</p>
        </div>
        @endif
    </div>
</div>
@endsection