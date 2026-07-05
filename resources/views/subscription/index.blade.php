@extends('layouts.app')

@section('title', 'Abonnement - {{ config('app.name') }}')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h2 class="mb-0 fs-2 fs-md-1"><i class="fas fa-crown me-2"></i>Passer à l'illimité</h2>
                </div>
                <div class="card-body p-3 p-md-5">

                    @if(session('error'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- STATUT ACTUEL -->
                    <div class="text-center mb-4">
                        @if($isUnlimited)
                            <span class="badge bg-success fs-6 p-3 d-inline-block w-100 w-sm-auto">✅ Vous êtes déjà abonné à l'offre illimitée</span>
                            <p class="mt-3 text-muted">Profitez de tous les projets sans restriction.</p>
                        @else
                            <span class="badge bg-secondary fs-6 p-3 d-inline-block w-100 w-sm-auto">📊 Plan gratuit : {{ $remaining }} projet(s) restant(s)</span>
                        @endif
                    </div>

                    <!-- OFFRES -->
                    <div class="row g-4">
                        <!-- Offre gratuite -->
                        <div class="col-12 col-md-6">
                            <div class="card h-100 border-secondary">
                                <div class="card-header bg-secondary text-white text-center py-3">
                                    <h4 class="mb-0 fs-5">Gratuit</h4>
                                </div>
                                <div class="card-body text-center d-flex flex-column">
                                    <h2 class="display-4">0€</h2>
                                    <p class="text-muted">par mois</p>
                                    <ul class="list-unstyled text-start mx-auto">
                                        <li><i class="fas fa-check-circle text-success me-2"></i>3 projets inclus</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Patients illimités</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Champs personnalisés</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Export Excel</li>
                                    </ul>
                                    <div class="mt-auto">
                                        @if($isUnlimited)
                                            <button class="btn btn-secondary w-100" disabled>Plan actuel</button>
                                        @else
                                            <button class="btn btn-outline-secondary w-100" disabled>Vous êtes ici</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Offre illimitée -->
                        <div class="col-12 col-md-6">
                            <div class="card h-100 border-primary shadow-lg">
                                <div class="card-header bg-primary text-white text-center py-3">
                                    <h4 class="mb-0 fs-5"><i class="fas fa-star me-1"></i>Illimité</h4>
                                </div>
                                <div class="card-body text-center d-flex flex-column">
                                    <h2 class="display-4 text-primary">20$</h2>
                                    <p class="text-muted">par mois</p>
                                    <ul class="list-unstyled text-start mx-auto">
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Projets illimités</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Patients illimités</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Champs personnalisés</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Export Excel</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i><strong>Support prioritaire</strong></li>
                                    </ul>
                                    <div class="mt-auto">
                                        @if($isUnlimited)
                                            <button class="btn btn-success w-100" disabled>✅ Actif</button>
                                        @else
                                            <a href="{{ route('subscription.whatsapp') }}" class="btn btn-primary w-100" target="_blank">
                                                <i class="fab fa-whatsapp me-2"></i>Contacter l'admin via WhatsApp
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CONTACT DIRECT -->
                    <div class="mt-4 text-center">
                        <p class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            Après paiement, l'administrateur activera l'illimité sur votre compte.
                            <br>
                            Contactez-nous directement sur <strong>WhatsApp</strong> pour toute question.
                        </p>
                        <p class="text-muted small">
                            📧 Email : <a href="mailto:djossejomarie100@gmail.com">djossejomarie100@gmail.com</a>
                        </p>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Retour aux projets
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 16px;
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-4px);
    }
    .card-header {
        border-radius: 16px 16px 0 0 !important;
    }
    .badge.fs-6 {
        font-size: 1rem !important;
        padding: 10px 20px;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .display-4 {
            font-size: 2.5rem;
        }
        .card-body ul {
            font-size: 0.9rem;
        }
        .card-header h4 {
            font-size: 1.1rem;
        }
        .badge.fs-6 {
            font-size: 0.9rem !important;
            padding: 8px 16px;
        }
        .btn {
            font-size: 0.9rem;
            padding: 0.5rem 0.75rem;
        }
    }

    @media (max-width: 768px) {
        .card-body ul {
            font-size: 0.95rem;
        }
        .btn {
            font-size: 0.95rem;
        }
    }

    @media (min-width: 992px) {
        .display-4 {
            font-size: 3.5rem;
        }
    }
</style>
@endsection