<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Es Buah Pakde') - Segar & Lezat</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🥤</text></svg>">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- Custom CSS --}}
    <style>
        :root {
            --primary: #FF6B35;
            --secondary: #FF8C42;
            --accent: #FFB347;
            --dark: #2D3436;
            --light: #FFF5F0;
            --white: #FFFFFF;
            --success: #00b894;
            --danger: #d63031;
            --warning: #fdcb6e;
            --info: #0984e3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ========== NAVBAR ========== */
        .navbar-custom {
            background: var(--white);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar-custom.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--primary) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            font-size: 1.8rem;
        }

        .nav-link {
            color: var(--dark) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            margin: 0 0.2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary) !important;
            background: rgba(255, 107, 53, 0.1);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }

        .btn-nav {
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-login {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-login:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: var(--white);
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
            color: var(--white);
        }

        /* ========== BUTTONS ========== */
        .btn-fruit {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: var(--white);
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
        }

        .btn-fruit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
            color: var(--white);
        }

        .btn-outline-fruit {
            border: 2px solid var(--primary);
            color: var(--primary);
            font-weight: 600;
            padding: 0.65rem 1.8rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: transparent;
        }

        .btn-outline-fruit:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* ========== CARDS ========== */
        .card-custom {
            background: var(--white);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
        }

        /* ========== ICONS ========== */
        .icon-circle {
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
        }

        .icon-circle.orange {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .icon-circle.green {
            background: linear-gradient(135deg, var(--success), #55efc4);
        }

        .icon-circle.blue {
            background: linear-gradient(135deg, var(--info), #74b9ff);
        }

        .icon-circle.purple {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
        }

        /* ========== FORMS ========== */
        .form-control,
        .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.15);
        }

        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        /* ========== ALERTS ========== */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.25rem;
            font-weight: 500;
        }

        /* ========== HERO BOX ========== */
        .hero-box {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            padding: 2.5rem;
            color: var(--white);
            box-shadow: 0 15px 50px rgba(255, 107, 53, 0.3);
        }

        /* ========== BADGES ========== */
        .badge-fruit {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
        }

        /* ========== FOOTER ========== */
        .footer-custom {
            background: var(--white);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 2rem 0;
            margin-top: 4rem;
        }

        /* ========== UTILITIES ========== */
        .text-primary-custom {
            color: var(--primary) !important;
        }

        .bg-primary-custom {
            background: var(--primary) !important;
        }

        .bg-gradient-fruit {
            background: linear-gradient(135deg, var(--primary), var(--secondary)) !important;
        }

        /* ========== ANIMATIONS ========== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }

        /* ========== DROPDOWN ========== */
        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 0.5rem;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 0.6rem 1rem;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: rgba(255, 107, 53, 0.1);
            color: var(--primary);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: var(--white);
                padding: 1rem;
                border-radius: 12px;
                margin-top: 1rem;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .nav-link {
                padding: 0.75rem 1rem !important;
                margin: 0.2rem 0;
            }

            .btn-nav {
                display: block;
                width: 100%;
                margin: 0.3rem 0;
                text-align: center;
            }
        }

        /* ========== LOADING SPINNER ========== */
        .spinner-fruit {
            color: var(--primary);
        }
    </style>

    @stack('styles')
</head>

<body>
    {{-- ========== NAVBAR ========== --}}
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top" id="navbar">
        <div class="container">
            {{-- Brand --}}
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-cup-straw"></i>
                <span>Es Buah Pakde</span>
            </a>

            {{-- Toggler --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Nav Links --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    @guest
                        {{-- Guest Links --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="bi bi-house-door me-1"></i>Beranda
                            </a>
                        </li>
                        </li>
                        </li>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-nav btn-login" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-nav btn-register" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>Daftar
                            </a>
                        </li>
                    @else
                        {{-- Authenticated Links --}}
                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                    href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                                    href="{{ route('admin.products.index') }}">
                                    <i class="bi bi-box-seam me-1"></i>Produk
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                                    href="{{ route('admin.orders.index') }}">
                                    <i class="bi bi-cart-check me-1"></i>Pesanan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                                    href="{{ route('admin.reports.index') }}">
                                    <i class="bi bi-graph-up me-1"></i>Laporan
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                    href="{{ route('dashboard') }}">
                                    <i class="bi bi-house-door me-1"></i>Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.menu') ? 'active' : '' }}"
                                    href="{{ route('customer.menu') }}">
                                    <i class="bi bi-menu-button me-1"></i>Menu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}"
                                    href="{{ route('customer.orders.index') }}">
                                    <i class="bi bi-clock-history me-1"></i>Pesanan
                                </a>
                            </li>
                        @endif

                        {{-- User Dropdown --}}
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="icon-circle orange" style="width: 36px; height: 36px; font-size: 0.9rem;">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="d-none d-lg-block">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('customer.profile.edit') }}">
                                        <i class="bi bi-person-gear me-2"></i>Profil Saya
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- ========== MAIN CONTENT ========== --}}
    <main>
        @yield('content')
    </main>

    {{-- ========== FOOTER (Guest Only) ========== --}}
    @guest
        <footer class="footer-custom">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-cup-straw text-primary-custom me-2"></i>Es Buah Pakde
                        </h5>
                        <p class="text-muted">Kesegaran buah tropis dalam setiap tegukan. Sehat, lezat, dan menyegarkan!
                        </p>
                    </div>
                    <div class="col-lg-4">
                        <h6 class="fw-bold mb-3">Menu Cepat</h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="{{ route('home') }}"
                                    class="text-decoration-none text-muted">Beranda</a></li>
                            <li class="mb-2"><a href="#about" class="text-decoration-none text-muted">Tentang Kami</a>
                            </li>
                            <li class="mb-2"><a href="#menu" class="text-decoration-none text-muted">Menu</a></li>
                            <li><a href="#contact" class="text-decoration-none text-muted">Kontak</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        <h6 class="fw-bold mb-3">Hubungi Kami</h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="bi bi-geo-alt text-primary-custom me-2"></i>Jl. Buah Segar No.
                                123</li>
                            <li class="mb-2"><i class="bi bi-telephone text-primary-custom me-2"></i>0812-3456-7890</li>
                            <li><i class="bi bi-envelope text-primary-custom me-2"></i>info@esbuahpakde.com</li>
                        </ul>
                    </div>
                </div>
                <hr class="my-4">
                <div class="text-center text-muted">
                    <small>&copy; {{ date('Y') }} Es Buah Pakde. All rights reserved.</small>
                </div>
            </div>
        </footer>
    @endguest

    {{-- ========== BOOTSTRAP JS ========== --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- ========== CUSTOM JS ========== --}}
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
