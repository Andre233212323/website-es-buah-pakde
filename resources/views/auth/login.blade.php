@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row min-vh-100">
            {{-- Left Side - Hero Section --}}
            <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center position-relative overflow-hidden"
                style="background: linear-gradient(135deg, #FF6B35 0%, #FF8C42 50%, #FFB347 100%);">

                {{-- Animated Background Shapes --}}
                <div class="position-absolute top-0 start-0 w-100 h-100">
                    <div class="floating-shape shape-1"></div>
                    <div class="floating-shape shape-2"></div>
                    <div class="floating-shape shape-3"></div>
                    <div class="floating-shape shape-4"></div>
                </div>

                {{-- Content --}}
                <div class="position-relative z-2 text-white text-center px-5">
                    <div class="mb-4">
                        <div class="display-1 mb-3 floating">
                            <i class="bi bi-cup-straw"></i>
                        </div>
                        <h1 class="display-4 fw-bold mb-3">Es Buah Pakde</h1>
                        <p class="lead mb-4">Kesegaran buah tropis dalam setiap tegukan. Sehat, lezat, dan menyegarkan!</p>

                        <div class="row g-3 justify-content-center mt-5">
                            <div class="col-4">
                                <div class="p-3">
                                    <i class="bi bi-heart-fill display-6 mb-2 d-block"></i>
                                    <small>100% Alami</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3">
                                    <i class="bi bi-lightning-fill display-6 mb-2 d-block"></i>
                                    <small>Cepat & Segar</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3">
                                    <i class="bi bi-award-fill display-6 mb-2 d-block"></i>
                                    <small>Terpercaya</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Testimonial --}}
                    <div class="mt-5 p-4 bg-white bg-opacity-10 rounded-4 backdrop-blur">
                        <i class="bi bi-quote display-4 opacity-50 mb-2 d-block"></i>
                        <p class="mb-2 fst-italic">"Es buah terenak yang pernah saya coba! Segar dan buahnya melimpah."</p>
                        <small class="opacity-75">— Budi Santoso, Pelanggan Setia</small>
                    </div>
                </div>

                {{-- Decorative Circles --}}
                <div class="position-absolute bottom-0 end-0 rounded-circle bg-white bg-opacity-10"
                    style="width: 300px; height: 300px; margin: -150px;"></div>
                <div class="position-absolute top-0 start-0 rounded-circle bg-white bg-opacity-10"
                    style="width: 200px; height: 200px; margin: -100px;"></div>
            </div>

            {{-- Right Side - Login Form --}}
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5"
                style="background: linear-gradient(135deg, #FFF5F0 0%, #FFF9F5 100%);">

                <div class="w-100" style="max-width: 450px;">
                    {{-- Mobile Logo --}}
                    <div class="d-lg-none text-center mb-4">
                        <div class="icon-circle orange mx-auto mb-3" style="width: 64px; height: 64px;">
                            <i class="bi bi-cup-straw fs-2"></i>
                        </div>
                    </div>

                    {{-- Header --}}
                    <div class="mb-4">
                        <h2 class="fw-bold mb-2" style="color: #FF6B35;">Selamat Datang Kembali</h2>
                        <p class="text-muted mb-0">Silakan masuk ke akun Anda untuk melanjutkan</p>
                    </div>

                    {{-- Alerts --}}
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Validasi Gagal!</strong>
                            <ul class="mb-0 mt-2 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Login Form --}}
                    <form action="{{ route('login') }}" method="POST" novalidate>
                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-uppercase text-muted">
                                <i class="bi bi-envelope me-1"></i> Email
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-envelope text-muted"></i>
                                </span>
                                <input type="email" name="email" id="email"
                                    class="form-control border-start-0 @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small text-uppercase text-muted">
                                <i class="bi bi-lock me-1"></i> Password
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" id="password"
                                    class="form-control border-start-0 @error('password') is-invalid @enderror"
                                    placeholder="••••••••" required>
                                <button type="button" class="btn btn-outline-secondary border-start-0"
                                    onclick="togglePassword()">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Remember Me --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                    {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted small" for="remember">
                                    Ingat saya
                                </label>
                            </div>
                            {{-- <a href="#" class="text-decoration-none small" style="color: #FF6B35;">Lupa password?</a> --}}
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" class="btn btn-fruit btn-lg w-100 py-3 mb-3 shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                        </button>

                        {{-- Divider --}}
                        <div class="position-relative my-4">
                            <hr class="text-muted opacity-25">
                            <span
                                class="position-absolute top-50 start-50 translate-middle px-3 bg-white text-muted small">
                                atau
                            </span>
                        </div>

                        {{-- Register Link --}}
                        <div class="text-center">
                            <p class="text-muted mb-0">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="text-decoration-none fw-bold"
                                    style="color: #FF6B35;">
                                    Daftar gratis →
                                </a>
                            </p>
                        </div>
                    </form>

                    {{-- Footer --}}
                    <div class="mt-5 text-center">
                        <small class="text-muted">
                            <i class="bi bi-shield-check me-1"></i>
                            Akun Anda aman dan terlindungi
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Custom CSS for Animations --}}
    @push('styles')
        <style>
            .floating-shape {
                position: absolute;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                animation: float 20s infinite ease-in-out;
            }

            .shape-1 {
                width: 200px;
                height: 200px;
                top: 10%;
                left: 10%;
                animation-delay: 0s;
            }

            .shape-2 {
                width: 150px;
                height: 150px;
                top: 60%;
                right: 10%;
                animation-delay: 2s;
            }

            .shape-3 {
                width: 100px;
                height: 100px;
                bottom: 20%;
                left: 20%;
                animation-delay: 4s;
            }

            .shape-4 {
                width: 120px;
                height: 120px;
                top: 30%;
                right: 25%;
                animation-delay: 6s;
            }

            @keyframes float {

                0%,
                100% {
                    transform: translateY(0) rotate(0deg);
                }

                33% {
                    transform: translateY(-30px) rotate(120deg);
                }

                66% {
                    transform: translateY(30px) rotate(240deg);
                }
            }

            .backdrop-blur {
                backdrop-filter: blur(10px);
            }

            .btn-fruit {
                background: linear-gradient(135deg, #FF6B35 0%, #FF8C42 100%);
                border: none;
                color: white;
                transition: all 0.3s ease;
            }

            .btn-fruit:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(255, 107, 53, 0.4);
                color: white;
            }

            .input-group-text {
                border-color: #dee2e6;
            }

            .form-control:focus {
                border-color: #FF6B35;
                box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.15);
            }

            .form-control.is-invalid:focus {
                border-color: #dc3545;
                box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15);
            }
        </style>
    @endpush

    {{-- Script Toggle Password --}}
    @push('scripts')
        <script>
            function togglePassword() {
                const passwordInput = document.getElementById('password');
                const toggleIcon = document.getElementById('toggleIcon');

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.classList.remove('bi-eye');
                    toggleIcon.classList.add('bi-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.classList.remove('bi-eye-slash');
                    toggleIcon.classList.add('bi-eye');
                }
            }
        </script>
    @endpush
@endsection
