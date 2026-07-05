<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Créer un compte</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><g transform='translate(50,48) scale(0.55)'><rect x='-3' y='-35' width='6' height='70' rx='3' fill='%230d6efd'/><path d='M-25,-20 Q-10,-25 0,-15 Q10,-25 25,-20 Q15,-10 0,-15 Q-15,-10 -25,-20' fill='%230d6efd'/><path d='M-25,-20 Q-10,-15 0,-5 Q10,-15 25,-20 Q15,-10 0,-5 Q-15,-10 -25,-20' fill='%230d6efd'/><path d='M-25,-20 Q-30,-10 -25,0 Q-20,10 -15,5 Q-10,0 -8,-5' stroke='%230d6efd' stroke-width='3' fill='none'/><path d='M-25,-20 Q-35,-15 -30,-5 Q-25,5 -20,0 Q-15,-5 -13,-10' stroke='%230d6efd' stroke-width='3' fill='none'/><path d='M25,-20 Q30,-10 25,0 Q20,10 15,5 Q10,0 8,-5' stroke='%230d6efd' stroke-width='3' fill='none'/><path d='M25,-20 Q35,-15 30,-5 Q25,5 20,0 Q15,-5 13,-10' stroke='%230d6efd' stroke-width='3' fill='none'/></g></svg>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0d6efd;
            --bg-gradient-start: #667eea;
            --bg-gradient-end: #764ba2;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            padding: 20px;
        }

        .register-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card .logo {
            text-align: center;
            margin-bottom: 10px;
        }

        .register-card .logo i {
            font-size: 2.5rem;
            color: var(--primary-color);
        }

        .register-card h1 {
            color: #333;
            font-size: 2rem;
            font-weight: 700;
            text-align: center;
        }

        .register-card .subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 30px;
            font-weight: 400;
        }

        .register-card .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e9ecef;
        }

        .register-card .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        .register-card .form-label {
            font-weight: 500;
        }

        .btn-register {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            border: none;
            width: 100%;
            color: white;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-login-link {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            background: transparent;
            border: 2px solid var(--primary-color);
            width: 100%;
            color: var(--primary-color);
            transition: all 0.2s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-login-link:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e9ecef;
        }

        .divider span {
            padding: 0 15px;
            color: #6c757d;
            font-size: 0.85rem;
        }

        .alert {
            border-radius: 10px;
        }

        .password-hint {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .register-card .form-text {
            font-size: 0.8rem;
            color: #6c757d;
        }

        @media (max-width: 576px) {
            .register-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="logo">
            <i class="fas fa-heartbeat"></i>
        </div>
        <h1>{{ config('app.name') }}</h1>
        <p class="subtitle">Créer un compte chercheur</p>

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <!-- NOM COMPLET (PLACEHOLDER MODIFIÉ) -->
            <div class="mb-3">
                <label for="name" class="form-label">Nom complet</label>
                <input type="text" class="form-control" id="name" name="name"
                       placeholder="Joseph DJOSSE"
                       value="{{ old('name') }}" required>
                <small class="form-text">Entrez votre nom complet</small>
            </div>

            <!-- EMAIL (PLACEHOLDER MODIFIÉ) -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       placeholder="josephdjosse@gmail.com"
                       value="{{ old('email') }}" required>
            </div>

            <!-- MOT DE PASSE -->
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="Min 8 caractères">
                <small class="password-hint">Minimum 8 caractères</small>
            </div>

            <!-- CONFIRMATION MOT DE PASSE -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus me-2"></i>Créer mon compte
            </button>
        </form>

        <div class="divider">
            <span>ou</span>
        </div>

        <a href="{{ route('login') }}" class="btn-login-link">
            <i class="fas fa-sign-in-alt me-2"></i>J'ai déjà un compte
        </a>
    </div>
</body>
</html>