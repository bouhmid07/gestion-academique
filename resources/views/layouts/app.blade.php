<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --secondary: #7c3aed;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #0ea5e9;
            --light-bg: #f8fafc;
            --dark-text: #1e293b;
        }

        * {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #f0fdf4 100%);
            color: var(--dark-text);
            min-height: 100vh;
        }

        /* ============ NAVBAR ============ */
        .navbar {
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .navbar-brand i {
            margin-right: 0.5rem;
        }

        .nav-link {
            margin: 0 0.5rem;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
            font-weight: 500;
            border-radius: 6px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            padding: 0.5rem 0;
        }

        .dropdown-item {
            padding: 0.75rem 1.25rem;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: var(--primary);
            color: white;
        }

        /* ============ MAIN CONTENT ============ */
        main {
            padding: 2rem 0;
        }

        .container {
            max-width: 1200px;
        }

        /* ============ CARDS ============ */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            transform: translateY(-5px);
        }

        .card-header {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 1.5rem;
            font-weight: 600;
        }

        .card-body {
            padding: 1.75rem;
        }

        /* ============ STAT CARDS ============ */
        .stat-card {
            padding: 1.75rem;
            border-radius: 12px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .stat-card:hover::before {
            transform: scale(1.5);
        }

        .stat-card-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        }

        .stat-card-success {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        }

        .stat-card-info {
            background: linear-gradient(135deg, var(--info) 0%, #0284c7 100%);
        }

        .stat-card-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .stat-label {
            font-size: 0.95rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            margin-top: 0.5rem;
        }

        .stat-icon {
            font-size: 3rem;
            opacity: 0.2;
            position: absolute;
            bottom: -10px;
            right: 10px;
        }

        /* ============ TABLES ============ */
        .table {
            border-collapse: separate;
            border-spacing: 0 0.75rem;
        }

        .table thead th {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-radius: 8px 8px 0 0;
        }

        .table tbody tr {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
            overflow: hidden;
        }

        .table tbody tr:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .table tbody td {
            padding: 1rem;
            border: none;
            vertical-align: middle;
        }

        .table tbody td:first-child {
            border-radius: 8px 0 0 8px;
        }

        .table tbody td:last-child {
            border-radius: 0 8px 8px 0;
        }

        /* ============ BUTTONS ============ */
        .btn {
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
            color: white;
        }

        .btn-success {
            background: linear-gradient(90deg, var(--success), #059669);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(90deg, var(--danger), #dc2626);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
            color: white;
        }

        .btn-sm {
            padding: 0.4rem 0.85rem;
            font-size: 0.85rem;
        }

        .btn i {
            margin-right: 0.35rem;
        }

        /* ============ FORMS ============ */
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-text);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        /* ============ ALERTS ============ */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: #047857;
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            color: #991b1b;
            border-left: 4px solid var(--danger);
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%);
            color: #92400e;
            border-left: 4px solid var(--warning);
        }

        .alert-info {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(14, 165, 233, 0.05) 100%);
            color: #0c4a6e;
            border-left: 4px solid var(--info);
        }

        .btn-close {
            opacity: 0.7;
            transition: all 0.2s ease;
        }

        .btn-close:hover {
            opacity: 1;
        }

        /* ============ BADGES ============ */
        .badge {
            padding: 0.5rem 0.85rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .bg-success {
            background: linear-gradient(90deg, var(--success), #059669) !important;
        }

        .bg-danger {
            background: linear-gradient(90deg, var(--danger), #dc2626) !important;
        }

        /* ============ PAGINATION ============ */
        .pagination {
            gap: 0.5rem;
        }

        .page-link {
            border: none;
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            color: var(--primary);
            transition: all 0.2s ease;
        }

        .page-link:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .page-item.active .page-link {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border: none;
        }

        /* ============ HEADINGS ============ */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            color: var(--dark-text);
        }

        h2 {
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 1rem;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 2px;
        }

        /* ============ ANIMATIONS ============ */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 768px) {
            .stat-card {
                margin-bottom: 1rem;
            }

            .table-responsive {
                border-radius: 12px;
            }

            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .navbar-brand {
                font-size: 1.25rem;
            }
        }

        /* ============ SCROLLBAR ============ */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>
    <!-- ============ NAVBAR ============ -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="bi bi-graph-up-arrow"></i>{{ config('app.name') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                @auth
                <div class="navbar-nav me-auto">
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link" href="{{ route('etudiants.index') }}">
                            <i class="bi bi-people"></i>Étudiants
                        </a>
                        <a class="nav-link" href="{{ route('professeurs.index') }}">
                            <i class="bi bi-person-check"></i>Professeurs
                        </a>
                        <a class="nav-link" href="{{ route('cours.index') }}">
                            <i class="bi bi-book"></i>Cours
                        </a>
                        <a class="nav-link" href="{{ route('notes.index') }}">
                            <i class="bi bi-file-earmark-text"></i>Notes
                        </a>
                    @elseif(auth()->user()->isProfesseur())
                        <a class="nav-link" href="{{ route('cours.index') }}">
                            <i class="bi bi-book"></i>Mes cours
                        </a>
                        <a class="nav-link" href="{{ route('inscriptions.index') }}">
                            <i class="bi bi-person-lines-fill"></i>Inscriptions
                        </a>
                        <a class="nav-link" href="{{ route('notes.index') }}">
                            <i class="bi bi-pencil-square"></i>Saisir notes
                        </a>
                    @else
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="bi bi-graph-up"></i>Tableau de bord
                        </a>
                        <a class="nav-link" href="{{ route('inscriptions.index') }}">
                            <i class="bi bi-person-badge"></i>Mes inscriptions
                        </a>
                    @endif
                </div>
                @endauth

                <div class="navbar-nav ms-auto">
                    @auth
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">
                                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Connexion
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ============ MAIN CONTENT ============ -->
    <main class="container py-4">
        <!-- Alerts -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h5 class="alert-heading"><i class="bi bi-exclamation-circle"></i> Erreurs !</h5>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Page Content -->
        @yield('content')
    </main>

    <!-- ============ FOOTER ============ -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 {{ config('app.name') }}. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fermer automatiquement les alertes après 5 secondes
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>