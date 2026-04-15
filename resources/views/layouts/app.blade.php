<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - SimAset</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        html, body {
            height: 100%;
            background-color: #f8fafc;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
            flex-direction: row;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            height: 100vh;
            padding: 0;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1030;
            overflow-y: auto;
            /* SCROLLBAR CUSTOM */
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.5) rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.8);
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.2);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
            font-size: 22px;
            font-weight: 700;
            line-height: 1;
        }

        .sidebar-logo i {
            font-size: 28px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            padding: 8px;
            border-radius: 8px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-section {
            margin-bottom: 24px;
        }

        .menu-section-title {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 20px 8px;
            display: block;
            cursor: pointer;
            user-select: none;
        }

        .menu-section-title:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .menu-section-title::after {
            content: ' ▼';
            float: right;
            transition: transform 0.3s ease;
            font-size: 10px;
        }

        .menu-section-title.collapsed::after {
            transform: rotate(-90deg);
        }

        .menu-section-content {
            max-height: 1000px;
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
        }

        .menu-section-content.collapsed {
            max-height: 0;
            opacity: 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
            margin: 4px 10px;
            border-radius: 8px;
        }

        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transform: translateX(4px);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .sidebar-divider {
            margin: 16px 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logout {
            padding: 20px;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logout .btn {
            width: 100%;
            padding: 10px;
            background-color: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
            transition: all 0.3s ease;
        }

        .sidebar-logout .btn:hover {
            background-color: #ef4444;
            border-color: #dc2626;
            color: white;
        }

        .main-content {
            margin-left: 280px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .hamburger {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            cursor: pointer;
            padding: 0;
            background: none;
            border: none;
            color: #1e293b;
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .hamburger:hover {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border-radius: 8px;
        }

        .topbar-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }

        .user-role {
            font-size: 12px;
            color: #64748b;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 4px;
            display: inline-block;
            width: fit-content;
            text-transform: capitalize;
        }

        .btn-topbar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #1e293b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-topbar:hover {
            background-color: #e2e8f0;
            border-color: #cbd5e1;
            color: #3b82f6;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.1);
        }

        .content-area {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
        }

        .footer {
            background: white;
            border-top: 1px solid #e2e8f0;
            padding: 20px 32px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-left: 280px;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                z-index: 1040;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1035;
                display: none;
            }
            .sidebar-overlay.active {
                display: block;
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .hamburger {
                display: flex !important;
            }
            .footer {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-logo">
                <i class="fas fa-cube"></i>
                <span>SimAset</span>
            </a>
        </div>

        <div class="sidebar-menu">
            <!-- DASHBOARD -->
            <div class="menu-section">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <!-- MASTER DATA COLLAPSIBLE -->
            <div class="menu-section">
                <span class="menu-section-title" onclick="toggleSection(this)">
                    <i class="fas fa-database" style="margin-right: 6px;"></i>Master Data
                </span>
                <div class="menu-section-content">
                    <a href="{{ route('barang.index') }}" class="sidebar-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i>
                        <span>Data Barang</span>
                    </a>
                    <a href="{{ route('kategori.index') }}" class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span>Kategori</span>
                    </a>
                    <a href="{{ route('ruangan.index') }}" class="sidebar-link {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
                        <i class="fas fa-door-open"></i>
                        <span>Ruangan</span>
                    </a>
                    <a href="{{ route('kondisi.index') }}" class="sidebar-link {{ request()->routeIs('kondisi.*') ? 'active' : '' }}">
                        <i class="fas fa-check-circle"></i>
                        <span>Kondisi</span>
                    </a>
                    <a href="{{ route('aset.index') }}" class="sidebar-link {{ request()->routeIs('aset.*') ? 'active' : '' }}">
                        <i class="fas fa-laptop"></i>
                        <span>Data Aset</span>
                    </a>
                </div>
            </div>

            <!-- TRANSAKSI COLLAPSIBLE -->
            <div class="menu-section">
                <span class="menu-section-title" onclick="toggleSection(this)">
                    <i class="fas fa-exchange-alt" style="margin-right: 6px;"></i>Transaksi
                </span>
                <div class="menu-section-content">
                    <a href="{{ route('barang-masuk.index') }}" class="sidebar-link {{ request()->routeIs('barang-masuk.*') ? 'active' : '' }}">
                        <i class="fas fa-arrow-down"></i>
                        <span>Barang Masuk</span>
                    </a>
                    <a href="{{ route('barang-keluar.index') }}" class="sidebar-link {{ request()->routeIs('barang-keluar.*') ? 'active' : '' }}">
                        <i class="fas fa-arrow-up"></i>
                        <span>Barang Keluar</span>
                    </a>
                    <a href="{{ route('qrcode.scanner') }}" class="sidebar-link {{ request()->routeIs('qrcode.*') ? 'active' : '' }}">
                        <i class="fas fa-qrcode"></i>
                        <span>Scan QR</span>
                    </a>
                    <a href="{{ route('import.create') }}" class="sidebar-link {{ request()->routeIs('import.*') ? 'active' : '' }}">
                        <i class="fas fa-upload"></i>
                        <span>Import Data</span>
                    </a>
                </div>
            </div>

            <!-- LAPORAN COLLAPSIBLE -->
            <div class="menu-section">
                <span class="menu-section-title" onclick="toggleSection(this)">
                    <i class="fas fa-chart-bar" style="margin-right: 6px;"></i>Laporan
                </span>
                <div class="menu-section-content">
                    <a href="{{ route('laporan.aset') }}" class="sidebar-link {{ request()->routeIs('laporan.aset') ? 'active' : '' }}">
                        <i class="fas fa-table-list"></i>
                        <span>Laporan Aset</span>
                    </a>
                    <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.index') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Laporan Hub</span>
                    </a>
                    <a href="{{ route('search.index') }}" class="sidebar-link {{ request()->routeIs('search.*') ? 'active' : '' }}">
                        <i class="fas fa-search"></i>
                        <span>Advanced Search</span>
                    </a>
                </div>
            </div>

            <!-- SISTEM COLLAPSIBLE -->
            <div class="menu-section">
                <span class="menu-section-title" onclick="toggleSection(this)">
                    <i class="fas fa-cog" style="margin-right: 6px;"></i>Sistem
                </span>
                <div class="menu-section-content">
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Kelola User</span>
                    </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="fas fa-user"></i>
                        <span>Profil</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-divider"></div>
        </div>

        <!-- LOGOUT -->
        <div class="sidebar-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- OVERLAY MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button class="hamburger" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="topbar-title">@yield('title')</h1>
            </div>
            <div class="topbar-right">
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="btn-topbar">
                    <i class="fas fa-users"></i> Kelola User
                </a>
                @endif
                <div class="user-info">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div>
                        <div>{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ auth()->user()->role }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-area">
            @yield('content')
        </div>

        <footer class="footer">
            <p>© 2026 SimAset RBTV Bengkulu</p>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sidebar mobile toggle
    document.getElementById('sidebarToggle').onclick = () => {
        document.querySelector('.sidebar').classList.toggle('active');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    };

    document.getElementById('sidebarOverlay').onclick = () => {
        document.querySelector('.sidebar').classList.remove('active');
        document.getElementById('sidebarOverlay').classList.remove('active');
    };

    // Collapsible toggle
    document.querySelectorAll('.menu-section-title').forEach(title => {
        title.onclick = () => {
            const content = title.nextElementSibling;
            title.classList.toggle('collapsed');
            content.classList.toggle('collapsed');
        };
    });
</script>

@stack('scripts')
</body>
</html>
