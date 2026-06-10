<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechBlog - @yield('title', 'Beranda')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #e0e7ff;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --dark: #1e293b;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: var(--gray-100);
            color: var(--gray-700);
        }
        
        /* ================= Navbar ================= */
        .navbar {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%) !important;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white !important;
            letter-spacing: -0.5px;
        }
        
        .navbar-brand:hover {
            color: white !important;
        }
        
        .tagline {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.7);
            margin-top: -5px;
            font-weight: 400;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.2s;
            border-radius: 8px;
        }
        
        .nav-link:hover {
            color: white !important;
            background: rgba(255,255,255,0.1);
        }
        
        .nav-link.active {
            color: white !important;
            background: rgba(255,255,255,0.15);
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--success), #059669);
            color: white !important;
            padding: 0.5rem 1.25rem !important;
            border-radius: 10px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
            color: white !important;
        }
        
        /* ================= Card Styling ================= */
        .article-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            background: white;
            border: 1px solid var(--gray-200);
        }
        
        .article-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }
        
        .article-img {
            height: 300px;
            object-fit: cover;
            width: 100%;
        }
        
        .article-detail-img {
            height: 400px;
            object-fit: cover;
            width: 100%;
            border-radius: 16px;
            margin-bottom: 2rem;
        }
        
        /* ================= Badge Kategori ================= */
        .badge-kategori {
            display: inline-block;
            padding: 0.4rem 0.85rem;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1rem;
        }
        
        /* ================= Author Avatar ================= */
        .author-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
            margin-right: 0.75rem;
        }
        
        .author-info {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .author-name {
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            font-size: 0.95rem;
        }
        
        .article-meta {
            font-size: 0.85rem;
            color: var(--gray-500);
        }
        
        /* ================= Typography ================= */
        .article-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
            line-height: 1.3;
            letter-spacing: -0.5px;
        }
        
        .article-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .article-title a:hover {
            color: var(--primary);
        }
        
        .article-excerpt {
            color: var(--gray-600);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }
        
        /* ================= Button ================= */
        .btn-baca {
            background: linear-gradient(135deg, var(--success), #059669);
            border: none;
            padding: 0.65rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        .btn-baca:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
            color: white;
        }
        
        /* ================= Sidebar ================= */
        .sidebar-widget {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
            border: 1px solid var(--gray-200);
        }
        
        .sidebar-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--gray-200);
            letter-spacing: -0.3px;
        }
        
        /* ================= Kategori List ================= */
        .kategori-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .kategori-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.85rem 1rem;
            margin-bottom: 0.5rem;
            background-color: var(--gray-50);
            border-radius: 10px;
            transition: all 0.2s;
            text-decoration: none;
            color: var(--gray-700);
            font-weight: 500;
        }
        
        .kategori-item:hover {
            background-color: var(--primary-light);
            color: var(--primary);
            transform: translateX(4px);
        }
        
        .kategori-item.active {
            background: linear-gradient(135deg, var(--success), #059669);
            color: white;
            font-weight: 600;
        }
        
        .kategori-count {
            background-color: var(--gray-200);
            padding: 0.25rem 0.7rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .kategori-item:hover .kategori-count {
            background-color: white;
            color: var(--primary);
        }
        
        .kategori-item.active .kategori-count {
            background-color: rgba(255,255,255,0.3);
            color: white;
        }
        
        /* ================= Artikel Terkait ================= */
        .artikel-terkait-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--gray-200);
            text-decoration: none;
            color: inherit;
            transition: all 0.2s;
        }
        
        .artikel-terkait-item:last-child {
            border-bottom: none;
        }
        
        .artikel-terkait-item:hover {
            opacity: 0.8;
        }
        
        .artikel-terkait-img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        
        .artikel-terkait-title {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-800);
            margin-bottom: 0.25rem;
            line-height: 1.4;
        }
        
        .artikel-terkait-date {
            font-size: 0.8rem;
            color: var(--gray-500);
        }
        
        /* ================= Breadcrumb ================= */
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        
        .breadcrumb-item a {
            color: var(--success);
            text-decoration: none;
            font-weight: 500;
        }
        
        .breadcrumb-item.active {
            color: var(--gray-500);
        }
        
        /* ================= Article Content ================= */
        .article-content {
            color: var(--gray-700);
            line-height: 1.8;
            font-size: 1rem;
        }
        
        .article-content p {
            margin-bottom: 1.5rem;
        }
        
        /* ================= Footer ================= */
        footer {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            margin-top: 4rem;
            color: rgba(255,255,255,0.8);
        }
        
        /* ================= Responsive ================= */
        @media (max-width: 768px) {
            .article-img { height: 200px; }
            .article-detail-img { height: 250px; }
            .article-title { font-size: 1.25rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- ================= Navbar ================= -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <div>
                <a class="navbar-brand" href="{{ route('guest.index') }}">TechBlog</a>
                <div class="tagline">Artikel terbaru seputar teknologi dan pemrograman</div>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('guest.index') ? 'active' : '' }}" 
                           href="{{ route('guest.index') }}">
                            <i class="bi bi-house-door"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('guest.artikel') ? 'active' : '' }}" 
                           href="{{ route('guest.artikel') }}">
                            <i class="bi bi-file-text"></i> Artikel
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('guest.kategori') ? 'active' : '' }}" 
                           href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-folder"></i> Kategori
                        </a>
                        <ul class="dropdown-menu">
                            @foreach(\App\Models\KategoriArtikel::all() as $kat)
                                <li>
                                    <a class="dropdown-item" href="{{ route('guest.kategori', $kat->slug) }}">
                                        {{ $kat->nama_kategori }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('guest.tentang') ? 'active' : '' }}" 
                           href="{{ route('guest.tentang') }}">
                            <i class="bi bi-info-circle"></i> Tentang
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link btn-login" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Login Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ================= Main Content ================= -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- ================= Footer ================= -->
    <footer class="text-center py-4 mt-auto">
        <div class="container">
            <p class="mb-1" style="font-weight: 600;">© 2026 TechBlog. Seluruh hak cipta dilindungi.</p>
            <p class="mb-0 small" style="opacity: 0.7;">Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> menggunakan Laravel</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>