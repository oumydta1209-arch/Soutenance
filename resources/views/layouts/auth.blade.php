<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SenPME')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary-color: #008B8B; 
            --primary-dark: #006d6d;
            --primary-light: #e6f5f5;
            --accent-color: #F4A261; 
        }
        body { 
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif; 
            background: radial-gradient(circle at 10% 10%, rgba(0, 139, 139, 0.05), transparent 40%),
                        radial-gradient(circle at 90% 90%, rgba(244, 162, 97, 0.05), transparent 40%),
                        #f8fafc; 
            color: #1e293b;
            min-height: 100vh;
        }
        
        .btn-primary { 
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); 
            border: none;
            box-shadow: 0 4px 14px rgba(0, 139, 139, 0.25);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-primary:hover { 
            background: linear-gradient(135deg, var(--primary-dark), #005252); 
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(0, 139, 139, 0.35);
        }
        
        a { color: var(--primary-color); text-decoration: none; }
        a:hover { color: var(--primary-dark); }

        .auth-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: all 0.25s ease;
            text-decoration: none;
            margin-bottom: 1.5rem;
        }
        .auth-back-btn:hover {
            color: var(--primary-color);
            border-color: var(--primary-color);
            background: #ffffff;
            transform: translateX(-3px);
            box-shadow: 0 4px 12px rgba(0, 139, 139, 0.15);
        }

        .auth-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #eef2f6;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.05), 0 0 1px rgba(0,0,0,0.08);
            padding: 2.5rem;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 1.75rem 1.25rem;
                border-radius: 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="min-vh-100 d-flex flex-column justify-content-center py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-3 d-flex align-items-center">
                            <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3 d-flex align-items-center">
                            <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
                            <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Veuillez vérifier les champs suivants :</div>
                            <ul class="mb-0 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
