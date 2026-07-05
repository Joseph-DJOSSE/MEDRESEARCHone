<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Gestion des patients')</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><g transform='translate(50,48) scale(0.55)'><rect x='-3' y='-35' width='6' height='70' rx='3' fill='%230d6efd'/><path d='M-25,-20 Q-10,-25 0,-15 Q10,-25 25,-20 Q15,-10 0,-15 Q-15,-10 -25,-20' fill='%230d6efd'/><path d='M-25,-20 Q-10,-15 0,-5 Q10,-15 25,-20 Q15,-10 0,-5 Q-15,-10 -25,-20' fill='%230d6efd'/><path d='M-25,-20 Q-30,-10 -25,0 Q-20,10 -15,5 Q-10,0 -8,-5' stroke='%230d6efd' stroke-width='3' fill='none'/><path d='M-25,-20 Q-35,-15 -30,-5 Q-25,5 -20,0 Q-15,-5 -13,-10' stroke='%230d6efd' stroke-width='3' fill='none'/><path d='M25,-20 Q30,-10 25,0 Q20,10 15,5 Q10,0 8,-5' stroke='%230d6efd' stroke-width='3' fill='none'/><path d='M25,-20 Q35,-15 30,-5 Q25,5 20,0 Q15,-5 13,-10' stroke='%230d6efd' stroke-width='3' fill='none'/></g></svg>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #0d6efd;
            --primary-dark: #0a58ca;
            --primary-light: #e3f2fd;
            --bg-light: #f4f6f9;
            --text-dark: #212529;
            --text-muted: #6c757d;
            --border-color: #e9ecef;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md: 0 8px 25px rgba(0,0,0,0.08);
            --radius: 12px;
            --transition: 0.3s ease;
        }

        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: var(--bg-light); overflow-x: hidden; }

        /* SIDEBAR DESKTOP */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            z-index: 1000;
            overflow-y: auto;
            transition: transform var(--transition);
        }

        .sidebar-brand { padding: 20px 20px 10px; border-bottom: 1px solid var(--border-color); }
        .sidebar-brand h4 { color: var(--primary-color); font-weight: 700; margin: 0; }
        .sidebar-brand small { color: var(--text-muted); font-size: 0.8rem; }

        .sidebar-user { padding: 15px 20px; border-bottom: 1px solid var(--border-color); }
        .sidebar-user .user-name { font-weight: 600; color: var(--text-dark); }
        .sidebar-user .user-email { font-size: 0.8rem; color: var(--text-muted); }

        .sidebar-nav { padding: 15px 10px; }
        .sidebar-nav .nav-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #adb5bd;
            font-weight: 600;
            padding: 10px 15px 5px;
            letter-spacing: 0.5px;
        }

        .sidebar-nav .nav-link {
            padding: 10px 15px;
            border-radius: 8px;
            color: #495057;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .sidebar-nav .nav-link:hover { background: #f1f3f5; color: var(--primary-color); }
        .sidebar-nav .nav-link.active { background: var(--primary-color); color: white; }
        .sidebar-nav .nav-link i { width: 24px; text-align: center; margin-right: 10px; }
        .sidebar-nav .nav-link .badge { margin-left: auto; }

        .sidebar-nav .btn-logout {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            color: #dc3545;
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .sidebar-nav .btn-logout:hover { background: #f8d7da; }

        /* NAVBAR MOBILE */
        .navbar-mobile {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-mobile-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
        }

        .navbar-brand-mobile {
            display: flex;
            align-items: center;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
        }
        .navbar-brand-mobile i { font-size: 1.3rem; margin-right: 8px; }

        .navbar-toggle {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            width: 30px;
            height: 24px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            transition: all 0.3s ease;
        }

        .navbar-toggle span {
            display: block;
            width: 100%;
            height: 3px;
            background: var(--primary-color);
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .navbar-toggle:hover { opacity: 0.8; }
        .navbar-toggle.active span:nth-child(1) { transform: translateY(10px) rotate(45deg); }
        .navbar-toggle.active span:nth-child(2) { opacity: 0; transform: scaleX(0); }
        .navbar-toggle.active span:nth-child(3) { transform: translateY(-10px) rotate(-45deg); }

        .navbar-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, opacity 0.3s ease;
            opacity: 0;
            background: white;
            border-top: 1px solid var(--border-color);
        }

        .navbar-menu.open {
            max-height: 85vh;
            opacity: 1;
            overflow-y: auto;
        }

        .navbar-menu .navbar-user { padding: 15px 20px; border-bottom: 1px solid var(--border-color); }
        .navbar-menu .navbar-user .user-name { font-weight: 600; color: var(--text-dark); }
        .navbar-menu .navbar-user .user-email { font-size: 0.8rem; color: var(--text-muted); }

        .navbar-menu .navbar-nav { padding: 15px 10px; }
        .navbar-menu .navbar-nav .nav-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #adb5bd;
            font-weight: 600;
            padding: 10px 15px 5px;
            letter-spacing: 0.5px;
        }

        .navbar-menu .navbar-nav .nav-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            border-radius: 8px;
            color: #495057;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .navbar-menu .navbar-nav .nav-link:hover { background: #f1f3f5; color: var(--primary-color); }
        .navbar-menu .navbar-nav .nav-link.active { background: var(--primary-color); color: white; }
        .navbar-menu .navbar-nav .nav-link i { width: 24px; text-align: center; margin-right: 10px; }

        .navbar-menu .navbar-nav .btn-logout {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            color: #dc3545;
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .navbar-menu .navbar-nav .btn-logout:hover { background: #f8d7da; }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 20px 30px;
        }

        /* STAT CARDS */
        .stat-card {
            background: white;
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            transition: transform var(--transition), box-shadow var(--transition);
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
        .stat-card .stat-number { font-size: 2rem; font-weight: 700; color: var(--text-dark); }
        .stat-card .stat-label { color: var(--text-muted); font-size: 0.85rem; font-weight: 500; }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        /* CARDS */
        .card { border: none; border-radius: var(--radius); box-shadow: var(--shadow-sm); }
        .card-header { background: transparent; border-bottom: 1px solid var(--border-color); padding: 15px 20px; font-weight: 600; }

        /* PROJECT BADGE */
        .project-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }

        /* ALERTS */
        .alert { border-radius: var(--radius); border: none; }

        /* TABLE */
        .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.05); }
        .table th { font-weight: 600; color: var(--text-dark); border-bottom: 2px solid var(--border-color); }

        /* FORM */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 10px 12px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
        .form-label { font-weight: 500; }

        /* BUTTONS */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
            transition: all var(--transition);
        }
        .btn-primary { background: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); transform: translateY(-1px); }

        .btn-info { background: #0dcaf0; border-color: #0dcaf0; color: #212529; }
        .btn-info:hover { background: #31d2f2; border-color: #25cff2; color: #212529; transform: translateY(-1px); }
        .btn-warning { background: #ffc107; border-color: #ffc107; color: #212529; }
        .btn-warning:hover { background: #ffca2c; border-color: #ffc720; color: #212529; transform: translateY(-1px); }
        .btn-danger { background: #dc3545; border-color: #dc3545; color: white; }
        .btn-danger:hover { background: #bb2d3b; border-color: #b02a37; color: white; transform: translateY(-1px); }

        .avatar-sm { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
        .avatar-md { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .avatar-lg { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; }

        /* SCROLLBAR */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: #f1f1f1; }
        .sidebar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: #a1a1a1; }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .navbar-mobile { display: block; }
            .sidebar { display: none !important; }
            .main-content { margin-left: 0; padding-top: 75px; padding-left: 15px; padding-right: 15px; padding-bottom: 20px; }
        }

        @media (max-width: 768px) {
            .stat-card .stat-number { font-size: 1.5rem; }
            .table-responsive { font-size: 0.85rem; }
            .btn-group-sm .btn { padding: 0.2rem 0.4rem; font-size: 0.75rem; }
            .hide-on-mobile { display: none !important; }
            .main-content { padding-top: 70px; padding-left: 10px; padding-right: 10px; }
            .navbar-brand-mobile { font-size: 1rem; }
            .navbar-toggle { width: 26px; height: 20px; }
            .navbar-toggle span { height: 2.5px; }
            .navbar-toggle.active span:nth-child(1) { transform: translateY(8.5px) rotate(45deg); }
            .navbar-toggle.active span:nth-child(3) { transform: translateY(-8.5px) rotate(-45deg); }
        }

        @media (max-width: 576px) {
            .stat-card { padding: 15px; }
            .stat-card .stat-number { font-size: 1.2rem; }
            .navbar-mobile-container { padding: 10px 15px; }
        }

        /* TOAST */
        .toast-container { position: fixed; bottom: 20px; right: 20px; z-index: 9999; }
        .toast { min-width: 300px; border-radius: var(--radius); box-shadow: var(--shadow-md); border: none; }

        /* MODAL IMPORT */
        .modal-import .alert { margin-bottom: 12px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); animation: none !important; }
        .modal-import .alert h6 { font-weight: 600; margin-bottom: 8px; }
        .modal-import .alert ul { padding-left: 20px; margin-bottom: 0; }
        .modal-import .alert ul li { margin-bottom: 3px; font-size: 0.9rem; }
        .modal-import .alert ul li:last-child { margin-bottom: 0; }
        .modal-import .alert .badge { font-size: 0.7rem; padding: 3px 8px; }
        .modal-import .modal-header { border-radius: 12px 12px 0 0; }
        .modal-import .modal-footer { border-radius: 0 0 12px 12px; background: #f8f9fa; }

        .btn-download-template {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-download-template:hover { background: #218838; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3); color: white; }
        .btn-download-template i { margin-right: 8px; }

        #filePreview { animation: slideIn 0.3s ease; }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <!-- NAVBAR MOBILE -->
    <nav class="navbar-mobile" id="navbarMobile">
        <div class="navbar-mobile-container">
            <a href="{{ route('dashboard') }}" class="navbar-brand-mobile">
                <i class="fas fa-heartbeat"></i> {{ config('app.name') }}
            </a>
            <button class="navbar-toggle" id="navbarToggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>

        <div class="navbar-menu" id="navbarMenu">
            @auth
            <div class="navbar-user">
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-email">{{ Auth::user()->email }}</div>
            </div>
            <div class="navbar-nav">
                <div class="nav-label">Navigation</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Tableau de bord
                </a>

                <div class="nav-label mt-3">Projets</div>
                <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                    <i class="fas fa-folder"></i> Mes projets
                </a>

                @if(!auth()->user()->isUnlimited())
                <div class="nav-label mt-3">Abonnement</div>
                <a href="{{ route('subscription.index') }}" class="nav-link {{ request()->routeIs('subscription.*') ? 'active' : '' }}">
                    <i class="fas fa-crown"></i> Passer à l'illimité
                    <span class="badge bg-warning ms-2">{{ auth()->user()->getRemainingProjects() }} projets restants</span>
                </a>
                @endif

                @if(session('active_project_id'))
                <div class="nav-label mt-3">Patients</div>
                <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.index') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Patients
                </a>
                <a href="{{ route('patients.create') }}" class="nav-link {{ request()->routeIs('patients.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i> Ajouter
                </a>
                <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-upload"></i> Importer
                </a>
                <a href="{{ route('export.excel') }}" class="nav-link">
                    <i class="fas fa-download"></i> Exporter
                </a>
                @endif

                @if(auth()->user()->isAdmin())
                <div class="nav-label mt-3">Administration</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i> Gérer les utilisateurs
                </a>
                <a href="{{ route('admin.users.pending') }}" class="nav-link {{ request()->routeIs('admin.users.pending') ? 'active' : '' }}">
                    <i class="fas fa-user-clock"></i> Comptes en attente
                    @php $pendingCount = App\Models\User::where('is_active', false)->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="badge bg-warning ms-2">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.activity-logs') }}" class="nav-link {{ request()->routeIs('admin.activity-logs') ? 'active' : '' }}">
                    <i class="fas fa-history"></i> Journal d'activité
                </a>
                @endif

                <!-- ==================== NOUVEAU BOUTON S'ÉDUQUER ==================== -->
                <div class="nav-label mt-3">Ressources</div>
                <a href="https://youtube.com/@medresearch" target="_blank" class="nav-link">
                    <i class="fab fa-youtube" style="color: #FF0000;"></i> S'éduquer
                    <span class="badge bg-danger ms-2">Nouveau</span>
                </a>

                <div class="nav-label mt-3">Compte</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <!-- SIDEBAR DESKTOP -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="fas fa-heartbeat me-2"></i>{{ config('app.name') }}</h4>
            <small>Recherche Clinique</small>
        </div>

        @auth
        <div class="sidebar-user">
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-email">{{ Auth::user()->email }}</div>
        </div>
        @endauth

        <div class="sidebar-nav">
            @auth
            <div class="nav-label">Navigation</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Tableau de bord
            </a>

            <div class="nav-label mt-3">Projets</div>
            <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="fas fa-folder"></i> Mes projets
            </a>

            @if(!auth()->user()->isUnlimited())
            <div class="nav-label mt-3">Abonnement</div>
            <a href="{{ route('subscription.index') }}" class="nav-link {{ request()->routeIs('subscription.*') ? 'active' : '' }}">
                <i class="fas fa-crown"></i> Passer à l'illimité
                <span class="badge bg-warning ms-2">{{ auth()->user()->getRemainingProjects() }} projets restants</span>
            </a>
            @endif

            @if(session('active_project_id'))
            <div class="nav-label mt-3">Patients</div>
            <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.index') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Patients
            </a>
            <a href="{{ route('patients.create') }}" class="nav-link {{ request()->routeIs('patients.create') ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i> Ajouter
            </a>
            <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-upload"></i> Importer
            </a>
            <a href="{{ route('export.excel') }}" class="nav-link">
                <i class="fas fa-download"></i> Exporter
            </a>
            @endif

            @if(auth()->user()->isAdmin())
            <div class="nav-label mt-3">Administration</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard Admin
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Gérer les utilisateurs
            </a>
            <a href="{{ route('admin.users.pending') }}" class="nav-link {{ request()->routeIs('admin.users.pending') ? 'active' : '' }}">
                <i class="fas fa-user-clock"></i> Comptes en attente
                @php $pendingCount = App\Models\User::where('is_active', false)->count(); @endphp
                @if($pendingCount > 0)
                    <span class="badge bg-warning ms-2">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.activity-logs') }}" class="nav-link {{ request()->routeIs('admin.activity-logs') ? 'active' : '' }}">
                <i class="fas fa-history"></i> Journal d'activité
            </a>
            @endif

            <!-- ==================== NOUVEAU BOUTON S'ÉDUQUER ==================== -->
            <div class="nav-label mt-3">Ressources</div>
            <a href="https://www.youtube.com/channel/UCDxd0te69jIEVG2Qchm5-rQ" target="_blank" class="nav-link">
                <i class="fab fa-youtube" style="color: #FF0000;"></i> S'éduquer
                <span class="badge bg-danger ms-2">Nouveau</span>
            </a>

            <div class="nav-label mt-3">Compte</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                </button>
            </form>
            @endauth
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{!! session('success') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>{!! session('warning') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- MODAL IMPORT -->
    <div class="modal fade modal-import" id="importModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <form action="{{ route('import.excel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header" style="background: #0d6efd; color: white;">
                        <h5 class="modal-title"><i class="fas fa-file-import me-2"></i>Importer des patients</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

                        <!-- TÉLÉCHARGER LE MODÈLE -->
                        <div class="alert alert-success" role="alert" style="border-left: 4px solid #28a745; background: #f0fff4;">
                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <div>
                                    <h6 class="alert-heading mb-1"><i class="fas fa-download me-2"></i><strong>TÉLÉCHARGER LE MODÈLE</strong></h6>
                                    <p class="mb-0 small">Téléchargez le modèle Excel pour voir le format attendu :</p>
                                </div>
                                <a href="{{ route('export.template') }}" class="btn btn-download-template mt-2 mt-sm-0" target="_blank">
                                    <i class="fas fa-file-excel"></i> Télécharger le modèle
                                </a>
                            </div>
                        </div>

                        <!-- CHAMP FICHIER -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="file" class="form-label"><i class="fas fa-file me-2"></i>Fichier à importer <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" name="file" accept=".csv,.txt,.xlsx,.xls" required>
                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Formats acceptés: .csv, .txt, .xlsx, .xls</small>
                            </div>
                        </div>

                        <hr>

                        <!-- CHAMPS OBLIGATOIRES -->
                        <div class="alert alert-danger" role="alert" style="border-left: 4px solid #dc3545;">
                            <h6 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i><strong>CHAMPS OBLIGATOIRES</strong> <span class="badge bg-danger ms-2">À renseigner impérativement</span></h6>
                            <ul class="mb-0">
                                <li><strong>nom</strong> - Nom du patient</li>
                                <li><strong>prenom</strong> - Prénom du patient</li>
                                <li><strong>sexe</strong> - Sexe du patient (Homme/Femme)</li>
                            </ul>
                        </div>

                        <!-- CHAMPS OPTIONNELS -->
                        <div class="alert alert-info" role="alert" style="border-left: 4px solid #0d6efd;">
                            <h6 class="alert-heading"><i class="fas fa-info-circle me-2"></i><strong>CHAMPS OPTIONNELS</strong> <span class="badge bg-info ms-2">Recommandés</span></h6>
                            <ul class="mb-0">
                                <li><strong>age</strong> - Âge du patient</li>
                                <li><strong>telephone</strong> - Numéro de téléphone</li>
                                <li><strong>email</strong> - Adresse email</li>
                                <li><strong>adresse</strong> - Adresse postale</li>
                                <li><strong>diagnostic</strong> - Diagnostic médical</li>
                                <li><strong>traitement</strong> - Traitement en cours</li>
                                <li><strong>observation</strong> - Observations</li>
                            </ul>
                        </div>

                        <!-- CHAMPS PERSONNALISÉS -->
                        @php
                            $project = null;
                            if(session('active_project_id')) {
                                $project = App\Models\Project::where('user_id', Auth::id())
                                    ->where('id', session('active_project_id'))
                                    ->first();
                            }
                        @endphp
                        @if($project && $project->activeFields->count() > 0)
                        <div class="alert alert-warning" role="alert" style="border-left: 4px solid #ffc107;">
                            <h6 class="alert-heading"><i class="fas fa-cogs me-2"></i><strong>CHAMPS PERSONNALISÉS DU PROJET</strong> <span class="badge bg-warning ms-2">Spécifiques</span></h6>
                            <ul class="mb-0">
                                @foreach($project->activeFields as $field)
                                    <li>
                                        <strong>{{ $field->field_name }}</strong>
                                        @if($field->is_required)
                                            <span class="badge bg-danger">Obligatoire</span>
                                        @else
                                            <span class="badge bg-secondary">Optionnel</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <!-- RÈGLES D'IMPORTATION -->
                        <div class="alert alert-dark" role="alert" style="border-left: 4px solid #212529;">
                            <h6 class="alert-heading"><i class="fas fa-list-check me-2"></i><strong>RÈGLES D'IMPORTATION</strong></h6>
                            <ul class="mb-0">
                                <li>La première ligne du fichier doit contenir les en-têtes</li>
                                <li>Les champs obligatoires (<strong>nom, prenom, sexe</strong>) doivent être renseignés</li>
                                <li>Le format du fichier doit être CSV ou Excel</li>
                                <li>Le sexe doit être <strong>"Homme"</strong> ou <strong>"Femme"</strong></li>
                                <li>L'âge doit être un nombre entre 0 et 150</li>
                                <li>Les champs personnalisés sont optionnels sauf mention contraire</li>
                            </ul>
                        </div>

                        <!-- PRÉVISUALISATION -->
                        <div class="mt-3" id="filePreview" style="display:none;">
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                Fichier sélectionné : <strong id="fileName"></strong>
                                (<span id="fileLines">0</span> lignes détectées)
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Annuler</button>
                        <button type="submit" class="btn btn-primary" id="importBtn"><i class="fas fa-upload me-1"></i> Importer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="toast-container">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="fas fa-bell me-2 text-primary"></i>
                <strong class="me-auto">Notification</strong>
                <small>maintenant</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastBody">Message de notification</div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // MENU MOBILE
        (function() {
            const navbarToggle = document.getElementById('navbarToggle');
            const navbarMenu = document.getElementById('navbarMenu');
            if (navbarToggle && navbarMenu) {
                navbarToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.classList.toggle('active');
                    navbarMenu.classList.toggle('open');
                });
                navbarMenu.querySelectorAll('.nav-link, .btn-logout').forEach(function(link) {
                    link.addEventListener('click', function() {
                        navbarToggle.classList.remove('active');
                        navbarMenu.classList.remove('open');
                    });
                });
                document.addEventListener('click', function(e) {
                    const navbarMobile = document.getElementById('navbarMobile');
                    if (navbarMobile && !navbarMobile.contains(e.target)) {
                        navbarToggle.classList.remove('active');
                        navbarMenu.classList.remove('open');
                    }
                });
            }
        })();

        // AUTO CLOSE ALERTS
        setTimeout(function() {
            document.querySelectorAll('.main-content .alert').forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() { alert.remove(); }, 500);
            });
        }, 8000);

        // CONFIRM DELETE
        document.querySelectorAll('.delete-confirm').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                if (!confirm('Confirmer la suppression ? Cette action est irréversible.')) {
                    e.preventDefault();
                }
            });
        });

        // TOAST
        function showToast(message, type = 'success') {
            const toastElement = document.getElementById('liveToast');
            const toastBody = document.getElementById('toastBody');
            const toastHeader = toastElement.querySelector('.toast-header');
            const colors = { success: 'text-success', danger: 'text-danger', warning: 'text-warning', info: 'text-info' };
            const icons = { success: 'fa-check-circle', danger: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
            toastHeader.querySelector('i').className = 'fas ' + icons[type] + ' me-2 ' + colors[type];
            toastBody.textContent = message;
            const toast = new bootstrap.Toast(toastElement);
            toast.show();
        }

        // PRÉVISUALISATION FICHIER
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.querySelector('input[name="file"]');
            const filePreview = document.getElementById('filePreview');
            const fileName = document.getElementById('fileName');
            const fileLines = document.getElementById('fileLines');
            const importBtn = document.getElementById('importBtn');
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        fileName.textContent = file.name;
                        filePreview.style.display = 'block';
                        const extension = file.name.split('.').pop().toLowerCase();
                        if (['csv', 'txt'].includes(extension)) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const lines = e.target.result.split('\n').filter(line => line.trim() !== '');
                                fileLines.textContent = lines.length > 0 ? lines.length - 1 : 0;
                            };
                            reader.readAsText(file);
                        } else {
                            fileLines.textContent = 'Excel - ' + (file.size / 1024).toFixed(1) + ' KB';
                        }
                        importBtn.disabled = false;
                        importBtn.classList.remove('disabled');
                    } else {
                        filePreview.style.display = 'none';
                        importBtn.disabled = true;
                        importBtn.classList.add('disabled');
                    }
                });
            }
        });
    </script>
</body>
</html>