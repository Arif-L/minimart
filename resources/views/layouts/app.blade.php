<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - ViaMart Retail System</title>
    
    <!-- Google Fonts: Inter untuk kesan formal & modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --via-primary: #0f294a;    /* Navy Corporate */
            --via-secondary: #1e4273;  /* Hover Navy */
            --via-accent: #e63946;     /* Merah Ritel */
            --via-gold: #ffb703;       /* Aksen Kuning */
            --bg-light: #f4f6f9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: #333;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            min-height: 100vh;
            background: var(--via-primary);
            color: #fff;
            transition: all 0.3s;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            background: rgba(0, 0, 0, 0.15);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand h4 {
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .sidebar-brand span {
            color: var(--via-gold);
        }

        .nav-section-title {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8fa6c4;
            padding: 1.2rem 1.25rem 0.4rem;
            font-weight: 600;
        }

        #sidebar .nav-link {
            color: #d1d9e6;
            padding: 0.7rem 1.25rem;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 3px solid transparent;
            transition: 0.2s;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background: var(--via-secondary);
            color: #fff;
            border-left-color: var(--via-gold);
        }

        /* Top Navbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.5rem;
        }

        /* Card & Table Formal */
        .card-formal {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .badge-role {
            background-color: var(--via-accent);
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <nav id="sidebar">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <i class="bi bi-shop-window fs-3 text-warning"></i>
            <div>
                <h4>Via<span>Mart</span></h4>
                <small class="text-light opacity-75" style="font-size: 0.72rem;">Retail Management System</small>
            </div>
        </div>

        <ul class="nav flex-column mt-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard Utama
                </a>
            </li>

            <!-- MENU OPERASIONAL (Kasir & Admin) -->
            <div class="nav-section-title">Operasional Toko</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('kasir') ? 'active' : '' }}" href="{{ url('/kasir') }}">
                    <i class="bi bi-cart-check-fill"></i> Kasir (Point of Sale)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('transaksi') ? 'active' : '' }}" href="{{ url('/transaksi') }}">
                    <i class="bi bi-receipt"></i> Riwayat Transaksi
                </a>
            </li>

            <!-- MENU INVENTORY (Gudang & Admin) -->
            <div class="nav-section-title">Manajemen Inventaris</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('barang') ? 'active' : '' }}" href="{{ url('/barang') }}">
                    <i class="bi bi-box-seam-fill"></i> Data Barang
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('kategori') ? 'active' : '' }}" href="{{ url('/kategori') }}">
                    <i class="bi bi-tags-fill"></i> Kategori Barang
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('supplier') ? 'active' : '' }}" href="{{ url('/supplier') }}">
                    <i class="bi bi-truck"></i> Data Supplier
                </a>
            </li>

            <!-- MENU ADMINISTRATOR & RBAC (Khusus Admin) -->
            <div class="nav-section-title">Kontrol Akses (RBAC)</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('pengguna') ? 'active' : '' }}" href="{{ url('/pengguna') }}">
                    <i class="bi bi-people-fill"></i> Manajemen Pengguna
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('rbac') ? 'active' : '' }}" href="{{ url('/rbac') }}">
                    <i class="bi bi-shield-lock-fill"></i> Role & Hak Akses
                </a>
            </li>
        </ul>
    </nav>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="flex-grow-1 d-flex flex-column">
        <!-- TOPBAR -->
        <header class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Ringkasan Operasional')</h5>
                <small class="text-muted">Cabang: VM-014 - Tangerang Selatan | Shift Pagi</small>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <div class="fw-semibold small text-dark">{{ Auth::user()->username }}</div>
                    <span class="badge bg-secondary text-uppercase">{{ Auth::user()->role }}</span>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light border rounded-circle p-2" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-fill fs-5 text-secondary"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item small" href="#"><i class="bi bi-person-gear me-2"></i>Profil Akun</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                 @csrf
                                 <button type="submit" class="dropdown-item small text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar Sistem
                                </button>
                            </form>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="bg-white border-top py-3 px-4 text-muted small d-flex justify-content-between">
            <span>&copy; {{ date('Y') }} PT ViaMart Ritel Indonesia. All rights reserved.</span>
            <span>Sistem Informasi Minimarket v1.0</span>
        </footer>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>