<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog Kami')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .navbar { background-color: #1a202c; }
        .navbar-brand { font-weight: 700; color: #fff; letter-spacing: 1px; }
        .nav-link { color: #cbd5e1 !important; transition: color 0.3s; }
        .nav-link:hover { color: #fff !important; }
        .widget-title { font-weight: 600; font-size: 14px; text-transform: uppercase; color: #6c757d; border-bottom: 2px solid #e9ecef; padding-bottom: 10px; margin-bottom: 15px; }
        .category-link { text-decoration: none; color: #495057; display: block; padding: 8px 0; border-bottom: 1px solid #f1f3f5; transition: all 0.3s; }
        .category-link:hover { color: #0d6efd; padding-left: 5px; }
        .article-card { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .article-card:hover { transform: translateY(-5px); }
        .footer { background-color: #1a202c; color: #cbd5e1; padding: 20px 0; font-size: 14px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4 py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('public.index') }}">Blog Kami</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.index') }}">Beranda</a></li>
                    @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard CMS</a></li>
                    @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login CMS</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <div class="container min-vh-100">
        @yield('content')
    </div>
    <footer class="footer mt-5 text-center">
        <div class="container">
            &copy; 2026 Blog Kami. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>
