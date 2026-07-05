@extends('layouts.app')

@section('title', 'Modifier l\'utilisateur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-user-edit me-2"></i>Modifier l'utilisateur</h2>
        <p class="text-muted mb-0">Modifier les informations du compte</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="fas fa-user-edit me-2"></i>Modifier l'utilisateur</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Nom complet -->
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Rôle -->
                <div class="col-md-6 mb-3">
                    <label for="role" class="form-label">Rôle <span class="text-danger">*</span></label>
                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                        <option value="researcher" {{ old('role', $user->role) == 'researcher' ? 'selected' : '' }}>Chercheur</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Compte actif -->
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" 
                               {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            <i class="fas fa-check-circle text-success me-1"></i> Compte actif
                        </label>
                    </div>
                </div>

                <!-- Statut d'abonnement (NOUVEAU) -->
                <div class="col-md-6 mb-3">
                    <label for="subscription_status" class="form-label">Statut d'abonnement</label>
                    <select class="form-select @error('subscription_status') is-invalid @enderror" id="subscription_status" name="subscription_status">
                        <option value="free" {{ old('subscription_status', $user->subscription_status) == 'free' ? 'selected' : '' }}>
                            Gratuit (3 projets)
                        </option>
                        <option value="unlimited" {{ old('subscription_status', $user->subscription_status) == 'unlimited' ? 'selected' : '' }}>
                            Illimité
                        </option>
                    </select>
                    @error('subscription_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Séparateur pour le mot de passe -->
                <div class="col-md-12">
                    <hr>
                    <h6 class="mb-3"><i class="fas fa-key me-2"></i>Réinitialiser le mot de passe</h6>
                    <p class="text-muted small">Laissez vide pour conserver le mot de passe actuel.</p>
                </div>

                <!-- Nouveau mot de passe -->
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Nouveau mot de passe</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirmation du mot de passe -->
                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" class="form-control" 
                           id="password_confirmation" name="password_confirmation">
                </div>
            </div>

            <!-- Boutons -->
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection