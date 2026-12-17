<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tableau de bord - SenPME')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary-color: #008B8B; --accent-color: #F4A261; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f8; }
        .sidebar {
            width: 250px; min-height: 100vh; background: #fff;
            border-right: 1px solid #eee; position: fixed; top: 0; left: 0; padding: 1.5rem 1rem;
        }
        .sidebar .brand { font-weight: bold; font-size: 1.3rem; color: var(--primary-color); }
        .sidebar .nav-link {
            color: #444; border-radius: 8px; padding: 0.65rem 0.9rem; margin-bottom: 0.2rem;
            display: flex; align-items: center; gap: 0.6rem;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background: #e6f5f5; color: var(--primary-color); }
        .main-content { margin-left: 250px; padding: 2rem; }
        .content-wrapper { max-width: 1100px; margin: 0 auto; }
        .stat-card { background: #fff; border-radius: 12px; padding: 1.2rem; display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .stat-card { transition: transform .12s ease, box-shadow .12s ease; }
        .stat-card:hover { transform: translateY(-6px); box-shadow: 0 8px 24px rgba(16,24,40,.08); }
        .stat-link { color: inherit; }
        .avatar-circle {
            width: 42px; height: 42px; border-radius: 50%; background: var(--primary-color); color: #fff;
            display: flex; align-items: center; justify-content: center; font-weight: bold;
        }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #006d6d; border-color: #006d6d; }
        a { color: var(--primary-color); }
        @media (max-width: 768px) {
            .sidebar { position: static; width: 100%; min-height: auto; }
            .main-content { margin-left: 0; padding: 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar d-flex flex-column">
        <div class="brand mb-4"><a href="{{ route('home') }}" class="text-decoration-none" style="color: var(--primary-color);">SenPME</a></div>

        <nav class="nav flex-column flex-grow-1">
            @yield('sidebar')
        </nav>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100">
                <i class="fa-solid fa-right-from-bracket me-1"></i> Déconnexion
            </button>
        </form>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">@yield('page-title', 'Tableau de bord')</h3>
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a class="btn btn-light position-relative py-1 px-2" href="#" role="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-regular fa-bell fs-5 text-muted"></i>
                        @if(auth()->user()->unreadNotifications->count())
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ auth()->user()->unreadNotifications->count() }}</span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-2 shadow-sm border-0" aria-labelledby="notifDropdown" style="min-width: 290px;">
                        <li class="mb-2 pb-2 border-bottom d-flex justify-content-between align-items-center">
                            <strong class="small">Notifications</strong>
                            @if(auth()->user()->unreadNotifications->count())
                                <form method="POST" action="{{ route('notifications.markAllRead') }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-link p-0 text-decoration-none" style="font-size:0.75rem;">Tout marquer lu</button>
                                </form>
                            @endif
                        </li>
                        @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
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
                                Voir toutes les notifications <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </li>
                    </ul>
                </div>

                @php
                    $profileRoute = auth()->user()->isPme()
                        ? route('pme.profile')
                        : (auth()->user()->role === 'client'
                            ? route('client.profile')
                            : route('admin.dashboard'));
                    $userAvatar = auth()->user()->avatar;
                    if (!$userAvatar && auth()->user()->isPme() && auth()->user()->pme) {
                        $userAvatar = auth()->user()->pme->logo;
                    }
                @endphp
                @if ($userAvatar)
                    <a href="{{ $profileRoute }}" title="Mon profil">
                        <img src="{{ $userAvatar }}" alt="{{ auth()->user()->name }}" class="avatar-circle shadow-sm" style="object-fit: cover; border: 2px solid var(--primary-color);">
                    </a>
                @else
                    <a href="{{ $profileRoute }}" class="avatar-circle" title="Mon profil">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</a>
                @endif
            </div>
        </div>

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

        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
