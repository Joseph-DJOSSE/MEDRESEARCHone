@extends('layouts.app')

@section('title', 'Journal d\'activité')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-history me-2"></i>Journal d'activité</h2>
        <p class="text-muted mb-0">Historique des actions effectuées sur l'application</p>
    </div>
    <a href="{{ route('admin.activity-logs.export') }}" class="btn btn-success">
        <i class="fas fa-file-excel me-1"></i> Exporter en CSV
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($logs->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td style="white-space:nowrap;">
                            {{ $log->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            @if($log->user)
                                <strong>{{ $log->user->name }}</strong>
                            @else
                                <span class="text-muted">Système</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $log->action }}</span>
                        </td>
                        <td>{{ $log->description }}</td>
                        <td>{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center">
            {{ $logs->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-history" style="font-size:3rem;color:#dee2e6;"></i>
            <h5 class="mt-3">Aucune activité</h5>
            <p class="text-muted">Le journal d'activité est vide pour le moment.</p>
        </div>
        @endif
    </div>
</div>
@endsection