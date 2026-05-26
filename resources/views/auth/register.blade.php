@extends('layouts.app')

@section('title', 'Daftar Akun')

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
                        <h1 class="display-4 fw-bold mb-3">Bergabung dengan Kami</h1>
                        <p class="lead mb-4">Daftar sekarang dan nikmati kesegaran es buah pilihan Pakde langsung dari
                            rumah!</p>

                        <div class="row g-3 justify-content-center mt-5">
                            <div class="col-4">
                                <div class="p-3">
                                    <i class="bi bi-gift-fill display-6 mb-2 d-block"></i>
                                    <small>Promo Spesial</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3">
                                    <i class="bi bi-box-seam-fill display-6 mb-2 d-block"></i>
                                    <small>Gratis Ongkir</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3">
                                    <i class="bi bi-star-fill display-6 mb-2 d-block"></i>
                                    <small>Best Seller</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Benefits --}}
                    <div class="mt-5 p-4 bg-white bg-opacity-10 rounded-4 backdrop-blur">
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
                            <div class="text-start">
                                <strong>Akses Menu Lengkap</strong>
                                <p class="mb-0 small opacity-75">Pilih dari 20+ varian es buah segar</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
                            <div class="text-start">
                                <strong>Tracking Pesanan</strong>
                                <p class="mb-0 small opacity-75">Pantau pesanan real-time</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
                            <div class="text-start">
                                <strong>Member Exclusive</strong>
                                <p class="mb-0 small opacity-75">Dapatkan diskon & promo khusus</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Decorative Circles --}}
                <div class="position-absolute bottom-0 end-0 rounded-circle bg-white bg-opacity-10"
                    style="width: 300px; height: 300px; margin: -150px;"></div>
                <div class="position-absolute top-0 start-0 rounded-circle bg-white bg-opacity-10"
                    style="width: 200px; height: 200px; margin: -100px;"></div>
            </div>

            {{-- Right Side - Register Form --}}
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
                        <h2 class="fw-bold mb-2" style="color: #FF6B35;">Buat Akun Baru</h2>
                        <p class="text-muted mb-0">Isi data di bawah untuk mendaftar</p>
                    </div>

                    {{-- Validation Errors --}}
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

                    {{-- Register Form --}}
                    <form action="{{ route('register') }}" method="POST" novalidate>
                        @csrf

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small text-uppercase text-muted">
                                <i class="bi bi-person me-1"></i> Nama Lengkap
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-person text-muted"></i>
                                </span>
                                <input type="text" name="name" id="name"
                                    class="form-control border-start-0 @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="John Doe" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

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
                                    value="{{ old('email') }}" placeholder="nama@email.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold small text-uppercase text-muted">
                                <i class="bi bi-telephone me-1"></i> Nomor Telepon
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-telephone text-muted"></i>
                                </span>
                                <input type="tel" name="phone" id="phone"
                                    class="form-control border-start-0 @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}" placeholder="0812-3456-7890">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small text-uppercase text-muted">
                                <i class="bi bi-lock me-1"></i> Password
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" id="password"
                                    class="form-control border-start-0 @error('password') is-invalid @enderror"
                                    placeholder="Minimal 8 karakter" required>
                                <button type="button" class="btn btn-outline-secondary border-start-0"
                                    onclick="togglePassword('password', 'toggleIcon1')">
                                    <i class="bi bi-eye" id="toggleIcon1"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Minimal 8 karakter, kombinasi huruf & angka</small>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label for="password_confirmation"
                                class="form-label fw-semibold small text-uppercase text-muted">
                                <i class="bi bi-lock-fill me-1"></i> Konfirmasi Password
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-lock-fill text-muted"></i>
                                </span>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control border-start-0" placeholder="Ulangi password" required>
                                <button type="button" class="btn btn-outline-secondary border-start-0"
                                    onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                                    <i class="bi bi-eye" id="toggleIcon2"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Terms & Conditions --}}
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                <label class="form-check-label text-muted small" for="terms">
                                    Saya menyetujui <a href="#" class="text-fruit text-decoration-none">Syarat &
                                        Ketentuan</a>
                                    dan <a href="#" class="text-fruit text-decoration-none">Kebijakan Privasi</a> Es
                                    Buah Pakde
                                </label>
                            </div>
                            @error('terms')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" class="btn btn-fruit btn-lg w-100 py-3 mb-3 shadow-sm">
                            <i class="bi bi-person-plus-fill me-2"></i> Daftar Sekarang
                        </button>

                        {{-- Divider --}}
                        <div class="position-relative my-4">
                            <hr class="text-muted opacity-25">
                            <span
                                class="position-absolute top-50 start-50 translate-middle px-3 bg-white text-muted small">
                                sudah punya akun?
                            </span>
                        </div>

                        {{-- Login Link --}}
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #FF6B35;">
                                ← Login di sini
                            </a>
                        </div>
                    </form>

                    {{-- Footer --}}
                    <div class="mt-5 text-center">
                        <small class="text-muted">
                            <i class="bi bi-shield-check me-1"></i>
                            Data Anda aman dan terlindungi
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
            function togglePassword(inputId, iconId) {
                const passwordInput = document.getElementById(inputId);
                const toggleIcon = document.getElementById(iconId);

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
