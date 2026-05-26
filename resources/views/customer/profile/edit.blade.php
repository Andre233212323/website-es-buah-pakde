@extends('layouts.app')
@section('title', 'Edit Profil')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- Header --}}
                <div class="d-flex align-items-center gap-3 mb-4 animate-fade-in">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                    <div>
                        <h2 class="fw-bold mb-0"><i class="bi bi-person-gear text-primary-custom me-2"></i>Edit Profil</h2>
                        <p class="text-muted mb-0 small">Kelola informasi akun dan keamanan Anda.</p>
                    </div>
                </div>

                {{-- Alerts --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Tabs --}}
                <ul class="nav nav-pills mb-4 bg-white p-2 rounded-3 shadow-sm" id="profileTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active px-4" id="info-tab" data-bs-toggle="pill" data-bs-target="#info"
                            type="button" role="tab">
                            <i class="bi bi-person me-1"></i> Informasi Akun
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-4" id="security-tab" data-bs-toggle="pill" data-bs-target="#security"
                            type="button" role="tab">
                            <i class="bi bi-shield-lock me-1"></i> Keamanan
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    {{-- Info Tab --}}
                    <div class="tab-pane fade show active" id="info" role="tabpanel">
                        <div class="card-custom p-4 p-md-5">
                            <form action="{{ route('customer.profile.update') }}" method="POST">
                                @csrf @method('PUT')

                                <div class="text-center mb-4">
                                    <div class="icon-circle orange mx-auto mb-2"
                                        style="width: 80px; height: 80px; font-size: 2rem;">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                    <p class="text-muted small mb-0">Foto profil akan tersedia di update berikutnya</p>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">Nama Lengkap
                                            *</label>
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', $user->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">Email
                                            *</label>
                                        <input type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', $user->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">Nomor
                                            Telepon</label>
                                        <input type="tel" name="phone"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone', $user->phone) }}" placeholder="0812-3456-7890">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">Alamat
                                            Lengkap</label>
                                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3"
                                            placeholder="Jl. Contoh No. 12, RT/RW, Kelurahan, Kecamatan, Kota">{{ old('address', $user->address) }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex gap-2 pt-4 mt-3 border-top">
                                    <button type="submit" class="btn btn-fruit px-4"><i class="bi bi-check-lg me-1"></i>
                                        Simpan Perubahan</button>
                                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4"><i
                                            class="bi bi-x-lg me-1"></i> Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Security Tab --}}
                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <div class="card-custom p-4 p-md-5">
                            <form action="{{ route('customer.profile.password') }}" method="POST">
                                @csrf @method('PUT')
                                <div class="alert alert-info small mb-4 border-0 bg-light">
                                    <i class="bi bi-info-circle-fill me-1 text-primary-custom"></i>
                                    Gunakan password minimal 8 karakter dengan kombinasi huruf dan angka.
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-uppercase text-muted">Password Saat Ini
                                        *</label>
                                    <input type="password" name="current_password"
                                        class="form-control @error('current_password') is-invalid @enderror" required>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">Password Baru
                                            *</label>
                                        <input type="password" name="new_password"
                                            class="form-control @error('new_password') is-invalid @enderror" required>
                                        @error('new_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-uppercase text-muted">Konfirmasi
                                            Password *</label>
                                        <input type="password" name="new_password_confirmation" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 pt-4 mt-3 border-top">
                                    <button type="submit" class="btn btn-fruit px-4"><i class="bi bi-check-lg me-1"></i>
                                        Ubah Password</button>
                                    <button type="reset" class="btn btn-outline-secondary px-4"><i
                                            class="bi bi-arrow-counterclockwise me-1"></i> Reset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Danger Zone --}}
                <div class="card-custom border-danger mt-4 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h5 class="text-danger fw-bold mb-1"><i class="bi bi-exclamation-triangle me-2"></i>Zona
                                    Berbahaya</h5>
                                <p class="text-muted small mb-0">Setelah menghapus akun, semua data pesanan dan riwayat
                                    akan hilang permanen.</p>
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm px-4" data-bs-toggle="modal"
                                data-bs-target="#deleteAccountModal">
                                <i class="bi bi-trash me-1"></i> Hapus Akun Saya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteAccountModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('customer.profile.destroy') }}" method="POST">
                    @csrf @method('DELETE')
                    <div class="modal-header border-danger">
                        <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi
                            Hapus Akun</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3">Apakah Anda yakin ingin menghapus akun
                            <strong>{{ auth()->user()->name }}</strong>?</p>
                        <div class="alert alert-warning small border-0">
                            <i class="bi bi-info-circle-fill me-1"></i> <strong>Perhatian:</strong> Semua data pesanan,
                            riwayat, dan poin akan hilang permanen.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i
                                class="bi bi-x-lg me-1"></i> Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Ya, Hapus
                            Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
