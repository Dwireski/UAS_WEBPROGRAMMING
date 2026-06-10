<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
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
        
        /* ================= Sidebar ================= */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 50%, #1e1b4b 100%);
            padding: 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            overflow-y: auto;
        }
        
        .sidebar-brand {
            color: white;
            font-size: 1.3rem;
            font-weight: 800;
            padding: 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            letter-spacing: -0.5px;
        }
        
        .sidebar-brand i {
            font-size: 1.8rem;
            background: linear-gradient(135deg, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .sidebar-section {
            padding: 1.5rem 0 0.5rem;
        }
        
        .sidebar-label {
            color: rgba(255,255,255,0.4);
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .nav-item {
            margin: 0.25rem 0.75rem;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.1);
            transform: translateX(4px);
        }
        
        .nav-link.active {
            color: white;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }
        
        .nav-link i {
            font-size: 1.15rem;
            width: 22px;
            text-align: center;
        }
        
        /* ================= Main Content ================= */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        /* ================= Top Navbar ================= */
        .top-navbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: var(--shadow-sm);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 900;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .page-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--gray-800);
            margin: 0;
            letter-spacing: -0.5px;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background: var(--gray-50);
            border-radius: 50px;
            border: 1px solid var(--gray-200);
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .user-name {
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .btn-logout {
            color: var(--danger);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }
        
        .btn-logout:hover {
            color: white;
            background: var(--danger);
        }
        
        /* ================= Content Area ================= */
        .content-area {
            padding: 2rem;
        }
        
        /* ================= Stats Cards ================= */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1.25rem;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, var(--primary), #8b5cf6);
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        
        .stat-icon.blue { 
            background: linear-gradient(135deg, #dbeafe, #bfdbfe); 
            color: #2563eb; 
        }
        .stat-icon.green { 
            background: linear-gradient(135deg, #dcfce7, #bbf7d0); 
            color: #16a34a; 
        }
        .stat-icon.yellow { 
            background: linear-gradient(135deg, #fef3c7, #fde68a); 
            color: #d97706; 
        }
        .stat-icon.purple { 
            background: linear-gradient(135deg, #f3e8ff, #e9d5ff); 
            color: #9333ea; 
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--gray-800);
            line-height: 1;
            margin-bottom: 0.25rem;
            letter-spacing: -1px;
        }
        
        .stat-label {
            color: var(--gray-500);
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        /* ================= Table Card ================= */
        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid var(--gray-200);
        }
        
        .table-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--gray-50);
        }
        
        .table-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--gray-800);
            margin: 0;
            letter-spacing: -0.3px;
        }
        
        .table {
            margin: 0;
        }
        
        .table thead th {
            background-color: var(--gray-50);
            font-weight: 600;
            color: var(--gray-600);
            border: none;
            padding: 1rem 1.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .table tbody td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-color: var(--gray-200);
            color: var(--gray-700);
            font-size: 0.9rem;
        }
        
        .table tbody tr {
            transition: all 0.2s;
        }
        
        .table tbody tr:hover {
            background-color: var(--gray-50);
        }
        
        .badge-status {
            padding: 0.4rem 0.85rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        
        .badge-status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }
        
        .badge-publish { 
            background: #dcfce7; 
            color: #166534; 
        }
        
        .badge-draft { 
            background: #fef3c7; 
            color: #92400e; 
        }
        
        .btn-action {
            padding: 0.4rem 0.85rem;
            font-size: 0.8rem;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s;
        }
        
        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }
        
        /* ================= Buttons ================= */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.4);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            border: none;
            color: white;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #f87171, var(--danger));
            border: none;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, var(--danger), #dc2626);
        }
        
        /* ================= Alerts ================= */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            font-weight: 500;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #166534;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
        }
        
        /* ================= Form ================= */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid var(--gray-200);
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        /* ================= Card ================= */
        .card {
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow);
        }
        
        /* ================= Responsive ================= */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- ================= Sidebar ================= -->
    <div class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="bi bi-speedometer2"></i> 
            <div>
                <div>Admin Panel</div>
                <div style="font-size: 0.7rem; font-weight: 400; opacity: 0.7;">Blog Kami CMS</div>
            </div>
        </a>
        
        <div class="sidebar-section">
            <div class="sidebar-label">Menu Utama</div>
            <nav class="nav flex-column">
                <div class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door-fill"></i> Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.artikel.index') }}" 
                       class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text-fill"></i> Artikel
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.kategori.index') }}" 
                       class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-folder-fill"></i> Kategori
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.penulis.index') }}" 
                       class="nav-link {{ request()->routeIs('admin.penulis.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i> Penulis
                    </a>
                </div>
            </nav>
        </div>
        
        <div class="sidebar-section">
            <div class="sidebar-label">Lainnya</div>
            <nav class="nav flex-column">
                <div class="nav-item">
                    <a href="{{ route('guest.index') }}" target="_blank" class="nav-link">
                        <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                    </a>
                </div>
            </nav>
        </div>
    </div>

    <!-- ================= Main Content ================= -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
            
            <div class="user-menu">
                <div class="user-badge">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-link btn-logout text-decoration-none">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>