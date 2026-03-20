<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Plateforme de Stage Académique')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a3a5c;
            --accent: #e67e22;
            --sidebar-w: 250px;
        }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; }
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--primary);
            position: fixed;
            left: 0; top: 0;
            display: flex; flex-direction: column;
            z-index: 100;
        }
        .sidebar-logo {
            padding: 20px;
            background: rgba(255,255,255,0.05);
            text-align: center;
        }
        .sidebar-logo .logo-icon { font-size: 2rem; color: var(--accent); }
        .sidebar-logo h6 { color: #fff; margin: 5px 0 0; font-size: 0.85rem; }
        .sidebar-nav { flex: 1; padding: 20px 0; }
        .nav-section { font-size: 0.7rem; color: rgba(255,255,255,0.4);
            padding: 10px 20px 5px; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.75);
            padding: 10px 20px;
            display: flex; align-items: center; gap: 10px;
            border-radius: 0; transition: all 0.2s;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.1);
            border-left: 3px solid var(--accent);
        }
        .sidebar-nav .nav-link i { width: 18px; text-align: center; }
        .sidebar-user {
            padding: 15px 20px;
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.8);
            font-size: 0.85rem;
        }
        .sidebar-user .role-badge {
            display: inline-block;
            background: var(--accent);
            color: #fff;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            margin-top: 3px;
        }
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            padding: 12px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
        }
        .content-area { padding: 24px; }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            display: flex; align-items: center; gap: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon {
            width: 55px; height: 55px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--primary); }
        .stat-label { font-size: 0.85rem; color: #6c757d; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f4f8; font-weight: 600; }
        .badge-en_attente  { background: #fef3c7; color: #92400e; }
        .badge-approuve    { background: #d1fae5; color: #065f46; }
        .badge-rejete      { background: #fee2e2; color: #991b1b; }
        .badge-accepte     { background: #dbeafe; color: #1e40af; }
        .badge-refuse      { background: #fee2e2; color: #991b1b; }
        .badge-valide_chef { background: #d1fae5; color: #065f46; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #254b73; border-color: #254b73; }
        .btn-accent { background: var(--accent); border-color: var(--accent); color: #fff; }
    </style>
</head>
<body>
    @auth
    <div class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
            <h6>Stage Académique</h6>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Menu Principal</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Tableau de bord
            </a>
            <a href="{{ route('offres.index') }}" class="nav-link {{ request()->routeIs('offres.*') ? 'active' : '' }}">
                <i class="fas fa-briefcase"></i> Offres de stage
            </a>

            @if(auth()->user()->isEtudiant())
                <div class="nav-section">Étudiant</div>
                <a href="{{ route('candidatures.etudiant') }}" class="nav-link {{ request()->routeIs('candidatures.etudiant') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i> Mes candidatures
                </a>
            @endif

            @if(auth()->user()->isEntreprise())
                <div class="nav-section">Entreprise</div>
                <a href="{{ route('offres.create') }}" class="nav-link {{ request()->routeIs('offres.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i> Publier une offre
                </a>
                <a href="{{ route('candidatures.entreprise') }}" class="nav-link {{ request()->routeIs('candidatures.entreprise') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Candidatures reçues
                </a>
            @endif

           @if(auth()->user()->isChefDept())
    <div class="nav-section">Chef Département</div>
    <a href="{{ route('candidatures.chef') }}" class="nav-link {{ request()->routeIs('candidatures.chef') ? 'active' : '' }}">
        <i class="fas fa-check-circle"></i> Validations
    </a>
    <a href="{{ route('stages.index') }}" class="nav-link {{ request()->routeIs('stages.*') ? 'active' : '' }}">
        <i class="fas fa-chart-line"></i> Suivi des stages
    </a>
@endif

            @if(auth()->user()->isAdmin())
                <div class="nav-section">Administration</div>
                <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i> Utilisateurs
                </a>
                <a href="{{ route('admin.offres') }}" class="nav-link {{ request()->routeIs('admin.offres') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i> Gérer les offres
                </a>
            @endif
        </nav>
        <div class="sidebar-user">
            <div><strong>{{ auth()->user()->name }}</strong></div>
            <span class="role-badge">
                {{ match(auth()->user()->role) {
                    'admin'             => '🛡️ Admin',
                    'etudiant'          => '🎓 Étudiant',
                    'entreprise'        => '🏢 Entreprise',
                    'chef_departement'  => '👨‍🏫 Chef Dépt',
                    default             => auth()->user()->role
                } }}
            </span>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h5 class="mb-0 fw-bold">@yield('page-title', 'Tableau de bord')</h5>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </button>
            </form>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    @foreach($errors->all() as $error) {{ $error }}<br> @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
    @else
        @yield('content')
    @endauth
<form action="{{ route('logout') }}" method="POST" class="d-inline">
    @csrf
    <button class="btn btn-outline-danger btn-sm">
        <i class="fas fa-sign-out-alt"></i> Déconnexion
    </button>
</form>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
