@extends('layouts.app')

@section('title', 'Patients - ' . $project->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <span class="project-badge" style="background:{{ $project->color }}">{{ $project->project_key }}</span>
            {{ $project->name }}
        </h2>
        <p class="text-muted mb-0">Liste des patients</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('patients.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Ajouter un patient
        </a>
        <a href="{{ route('export.template') }}" class="btn btn-success" title="Télécharger le modèle d'importation">
            <i class="fas fa-file-excel me-1"></i> Modèle
        </a>
    </div>
</div>

<!-- BARRE DE RECHERCHE -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('patients.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-primary"></i></span>
                    <input type="text" class="form-control" name="search"
                           placeholder="Rechercher par nom, prénom, diagnostic, téléphone, email, numéro ou champs personnalisés..."
                           value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-4">
                <select class="form-select" name="field">
                    <option value="all" {{ request('field') == 'all' ? 'selected' : '' }}>
                        🔍 Tous les champs
                    </option>
                    <optgroup label="📋 Champs de base">
                        <option value="nom" {{ request('field') == 'nom' ? 'selected' : '' }}>Nom</option>
                        <option value="prenom" {{ request('field') == 'prenom' ? 'selected' : '' }}>Prénom</option>
                        <option value="diagnostic" {{ request('field') == 'diagnostic' ? 'selected' : '' }}>Diagnostic</option>
                        <option value="telephone" {{ request('field') == 'telephone' ? 'selected' : '' }}>Téléphone</option>
                        <option value="email" {{ request('field') == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="patient_number" {{ request('field') == 'patient_number' ? 'selected' : '' }}>Numéro</option>
                    </optgroup>
                    @if($project->activeFields->count() > 0)
                    <optgroup label="⚙️ Champs personnalisés">
                        @foreach($project->activeFields as $field)
                            <option value="{{ $field->field_name }}" {{ request('field') == $field->field_name ? 'selected' : '' }}>
                                {{ $field->field_name }}
                            </option>
                        @endforeach
                    </optgroup>
                    @endif
                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i> Rechercher
                </button>
            </div>
        </form>

        @if(request('search'))
            <div class="mt-2">
                <small class="text-muted">
                    <i class="fas fa-search me-1"></i>
                    Recherche :
                    <strong>"{{ request('search') }}"</strong>
                    @if(request('field') && request('field') != 'all')
                        dans le champ <strong>{{ request('field') }}</strong>
                    @else
                        dans <strong>tous les champs</strong>
                    @endif
                    <a href="{{ route('patients.index') }}" class="ms-2 text-danger">
                        <i class="fas fa-times"></i> Effacer
                    </a>
                </small>
            </div>
        @endif
    </div>
</div>

<!-- LISTE DES PATIENTS -->
<div class="card">
    <div class="card-body">
        @if($patients->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">Numéro</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th class="text-center">Âge</th>
                            <th class="text-center hide-on-mobile">Sexe</th>
                            @if($project->show_diagnostic)
                                <th>Diagnostic</th>
                            @endif
                            <th class="text-center" style="min-width:120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patients as $patient)
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $patient->patient_number }}</span>
                            </td>
                            <td><strong>{{ $patient->nom }}</strong></td>
                            <td>{{ $patient->prenom }}</td>
                            <td class="text-center">{{ $patient->age }} ans</td>
                            <td class="text-center hide-on-mobile">
                                @if($patient->sexe == 'Homme')
                                    <span class="badge bg-info"><i class="fas fa-male me-1"></i>Homme</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-female me-1"></i>Femme</span>
                                @endif
                            </td>
                            @if($project->show_diagnostic)
                                <td>{{ Str::limit($patient->diagnostic, 30) }}</td>
                            @endif
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('patients.show', $patient) }}" 
                                       class="btn btn-info" 
                                       title="Voir les détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('patients.edit', $patient) }}" 
                                       class="btn btn-warning" 
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('patients.destroy', $patient) }}" 
                                          method="POST" 
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger delete-confirm" 
                                                title="Supprimer">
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

            <!-- ============================================================ -->
            <!-- PAGINATION AVEC STYLES FORCÉS                                -->
            <!-- ============================================================ -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mt-4">
                <div class="text-muted small mb-2 mb-md-0">
                    Affichage de <strong>{{ $patients->firstItem() ?? 0 }}</strong> à <strong>{{ $patients->lastItem() ?? 0 }}</strong> sur <strong>{{ $patients->total() }}</strong> patient(s)
                </div>
                <div class="pagination-wrapper">
                    {{ $patients->withQueryString()->links() }}
                </div>
            </div>

        @else
            <div class="text-center py-5">
                <i class="fas fa-user-slash" style="font-size:3rem;color:#dee2e6;"></i>
                <h5 class="mt-3">Aucun patient</h5>
                @if(request('search'))
                    <p class="text-muted">Aucun résultat pour "{{ request('search') }}"</p>
                    <a href="{{ route('patients.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-times me-1"></i> Effacer la recherche
                    </a>
                @else
                    <p class="text-muted">Aucun patient trouvé dans ce projet</p>
                    <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Ajouter un patient
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

<!-- STYLES FORCÉS POUR LA PAGINATION -->
<style>
/* Conteneur de la pagination */
.pagination-wrapper .pagination {
    display: flex;
    gap: 6px;
    margin: 0;
    padding: 0;
    justify-content: center;
    flex-wrap: wrap;
}

.pagination-wrapper .pagination .page-item {
    list-style: none;
    margin: 0;
}

.pagination-wrapper .pagination .page-link {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 38px !important;
    height: 38px !important;
    padding: 0 14px !important;
    border: none !important;
    border-radius: 10px !important;
    background: #f8f9fa !important;
    color: #495057 !important;
    font-size: 0.9rem !important;
    font-weight: 500 !important;
    transition: all 0.25s ease !important;
    text-decoration: none !important;
    cursor: pointer;
    box-shadow: none !important;
}

.pagination-wrapper .pagination .page-link i {
    font-size: 0.75rem !important;
}

.pagination-wrapper .pagination .page-link:hover {
    background: rgba(13, 110, 253, 0.08) !important;
    color: #0d6efd !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06) !important;
}

.pagination-wrapper .pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #0d6efd, #0a58ca) !important;
    color: #fff !important;
    box-shadow: 0 4px 16px rgba(13, 110, 253, 0.35) !important;
    transform: translateY(-2px) !important;
    border-radius: 10px !important;
}

.pagination-wrapper .pagination .page-item.active .page-link:hover {
    box-shadow: 0 6px 24px rgba(13, 110, 253, 0.45) !important;
    transform: translateY(-3px) !important;
}

.pagination-wrapper .pagination .page-item.disabled .page-link {
    background: transparent !important;
    color: #adb5bd !important;
    cursor: default !important;
    transform: none !important;
    box-shadow: none !important;
    opacity: 0.6 !important;
}

/* Flèches précédent/suivant */
.pagination-wrapper .pagination .page-item:first-child .page-link,
.pagination-wrapper .pagination .page-item:last-child .page-link {
    background: #e9ecef !important;
    color: #495057 !important;
    border-radius: 10px !important;
    padding: 0 18px !important;
    font-weight: 600 !important;
}

.pagination-wrapper .pagination .page-item:first-child .page-link:hover,
.pagination-wrapper .pagination .page-item:last-child .page-link:hover {
    background: #dee2e6 !important;
    color: #0d6efd !important;
}

/* Version mobile */
@media (max-width: 576px) {
    .pagination-wrapper .pagination .page-link {
        min-width: 32px !important;
        height: 32px !important;
        padding: 0 8px !important;
        font-size: 0.8rem !important;
        border-radius: 8px !important;
    }

    .pagination-wrapper .pagination .page-item:first-child .page-link,
    .pagination-wrapper .pagination .page-item:last-child .page-link {
        padding: 0 10px !important;
        border-radius: 8px !important;
    }
}

@media (max-width: 400px) {
    .pagination-wrapper .pagination .page-link {
        min-width: 28px !important;
        height: 28px !important;
        padding: 0 6px !important;
        font-size: 0.7rem !important;
    }
}

/* Animation d'entrée */
.pagination-wrapper .pagination .page-item {
    animation: fadeInUp 0.3s ease forwards;
    opacity: 0;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

@endsection