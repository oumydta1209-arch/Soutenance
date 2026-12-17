<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SenPME')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { 
            --primary-color: #008B8B; 
            --primary-dark: #006d6d;
            --accent-color: #F4A261; 
        }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
        
        .navbar-brand { 
            font-weight: 800; 
            color: var(--primary-color) !important;
            font-size: 1.4rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .navbar-brand:hover {
            transform: translateY(-2px) scale(1.03);
            color: var(--primary-dark) !important;
        }

        /* Liens de la barre de navigation avec effet interactif au survol */
        .navbar-nav .nav-link {
            font-weight: 500;
            color: #4b5563;
            padding: 0.5rem 0.9rem !important;
            border-radius: 25px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
        }
        .navbar-nav .nav-link i {
            transition: transform 0.25s ease, color 0.25s ease;
        }
        .navbar-nav .nav-link:hover {
            color: var(--primary-color) !important;
            background-color: rgba(0, 139, 139, 0.08);
            transform: translateY(-2px);
        }
        .navbar-nav .nav-link:hover i {
            transform: scale(1.15) translateY(-1px);
            color: var(--primary-color);
        }
        .navbar-nav .nav-link.active {
            color: var(--primary-color) !important;
            background-color: rgba(0, 139, 139, 0.1);
            font-weight: 700;
        }

        /* Bouton Connexion avec animation au survol */
        .btn-nav-login {
            color: var(--primary-color) !important;
            border: 1.5px solid var(--primary-color);
            border-radius: 25px;
            padding: 0.45rem 1.2rem !important;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: transparent;
        }
        .btn-nav-login:hover {
            background-color: var(--primary-color) !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 139, 139, 0.25);
        }

        /* Bouton Inscription avec animation au survol */
        .btn-nav-register {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: #ffffff !important;
            border-radius: 25px;
            padding: 0.5rem 1.35rem !important;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border: none;
            box-shadow: 0 4px 14px rgba(0, 139, 139, 0.25);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-nav-register:hover {
            background: linear-gradient(135deg, var(--primary-dark), #004d4d);
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 22px rgba(0, 139, 139, 0.4);
            color: #ffffff !important;
        }

        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #006d6d; border-color: #006d6d; }
        a { color: var(--primary-color); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fa-solid fa-briefcase"></i> SenPME
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">
                                <i class="fa-solid fa-house me-1"></i> Accueil
                            </a>
                        </li>
                    @endguest
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('recherche') ? 'active fw-bold' : '' }}" href="{{ route('recherche') }}">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Rechercher une PME
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('comment') ? 'active fw-bold' : '' }}" href="{{ route('comment') }}">
                            <i class="fa-solid fa-circle-question me-1"></i> Comment ça marche
                        </a>
                    </li>

                    @guest
                        <li class="nav-item">
                            <a class="btn-nav-login ms-lg-1" href="{{ route('login') }}">
                                <i class="fa-solid fa-right-to-bracket"></i> Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn-nav-register ms-lg-1" href="{{ route('register') }}">
                                <i class="fa-solid fa-user-plus"></i> Inscription
                            </a>
                        </li>
                    @else
                        {{-- Dropdown Notifications --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative px-2" href="#" role="button" id="appNotifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-bell fs-5"></i>
                                @if(auth()->user()->unreadNotifications->count())
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">{{ auth()->user()->unreadNotifications->count() }}</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-2 shadow-sm border-0" aria-labelledby="appNotifDropdown" style="min-width: 290px;">
                                <li class="mb-2 pb-2 border-bottom d-flex justify-content-between align-items-center">
                                    <strong class="small">Notifications</strong>
                                    @if(auth()->user()->unreadNotifications->count())
                                        <form method="POST" action="{{ route('notifications.markAllRead') }}" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-link p-0 text-decoration-none" style="font-size:0.75rem;">Tout marquer lu</button>
                                        </form>
                                    @endif
                                </li>
                                @forelse(auth()->user()->unreadNotifications->take(4) as $notification)
                                    @php $data = $notification->data; @endphp
                                    <li>
                                        <a href="{{ route('notifications.readAndRedirect', $notification->id) }}" class="dropdown-item small py-2 px-2 text-wrap rounded">
                                            <div class="fw-bold text-dark">{{ $data['message'] ?? 'Nouvelle action' }}</div>
                                            <div class="text-muted" style="font-size:0.75rem;">{{ $notification->created_at->diffForHumans() }}</div>
                                        </a>
                                    </li>
                                @empty
                                    <li class="dropdown-item small text-muted py-3 text-center">Aucune nouvelle notification.</li>
                                @endforelse
                                <li class="border-top pt-2 mt-1 text-center">
                                    <a href="{{ route('notifications.index') }}" class="small fw-bold text-decoration-none">
                                        Voir tout <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Administration</a></li>
                        @elseif (auth()->user()->role === 'pme')
                            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.pme') }}">Mon tableau de bord</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.client') }}">Mon espace</a></li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm ms-lg-2">Déconnexion</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    @if (request()->routeIs('home'))
    <footer class="site-footer mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold text-white mb-2">SenPME</h5>
                    <p class="small">La première plateforme de mise en relation entre particuliers et professionnels certifiés au Sénégal.</p>
                    <div class="mt-3 socials">
                        <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <h6>Pour les clients</h6>
                    <a href="{{ route('recherche') }}">Rechercher un pro</a>
                    <a href="{{ route('comment') }}">Comment ça marche</a>
                    <a href="{{ route('register') }}">Créer un compte</a>
                    <a href="{{ route('login') }}">Se connecter</a>
                    
                    <a href="{{ route('charte') }}">Charte d'utilisation</a>
                    
                </div>
                <div class="col-md-2 col-6">
                    <h6>Pour les PME</h6>
                    <a href="{{ route('register') }}">Inscrire mon entreprise</a>
                    <a href="{{ route('comment') }}">Comment ça marche</a>
                    <a href="{{ route('login') }}">Se connecter</a>
                    <a href="{{ route('pme.services') }}">Publier un service</a>
                    <a href="{{ route('charte') }}">Charte d'utilisation</a>

                </div>
                <div class="col-md-4">
                    <h6>Contact</h6>
                    <p class="small mb-1"><i class="fa-solid fa-location-dot me-2"></i>Dakar, Sénégal</p>
                    <p class="small mb-1"><i class="fa-solid fa-envelope me-2"></i>oumydta1209@gmail.com</p>
                    <p class="small mb-0"><i class="fa-solid fa-phone me-2"></i>+221 78 456 07 80</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <p class="text-center small mb-0">&copy; {{ date('Y') }} SenPME. Tous droits réservés.</p>
        </div>
    </footer>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
