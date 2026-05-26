@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-grid-1x2-fill text-primary me-2"></i> Manajemen Kategori</h2>
            <p class="text-muted mb-0">Kelola kategori menu untuk memudahkan pengelompokan produk.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    <div class="row g-4">
        {{-- Form Tambah Kategori --}}
        <div class="col-lg-4">
            <div class="card-custom p-4 sticky-lg-top" style="top: 90px;">
                <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle text-success me-2"></i> Tambah Kategori</h5>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="bi bi-tag me-1"></i> Nama Kategori *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Contoh: Es Buah, Jus Segar" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Nama harus unik, tidak boleh sama dengan kategori lain.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold"><i class="bi bi-emoji-smile me-1"></i> Icon (Bootstrap
                            Icons)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi {{ old('icon', 'bi-tag') }}"
                                    id="iconPreview"></i></span>
                            <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror"
                                value="{{ old('icon', 'bi-tag') }}" placeholder="bi-cup-straw" id="iconInput">
                        </div>
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Gunakan nama class Bootstrap Icons.
                            <a href="https://icons.getbootstrap.com/" target="_blank" class="text-decoration-none">Lihat
                                daftar icon</a>
                        </small>
                    </div>

                    <button type="submit" class="btn btn-fruit w-100">
                        <i class="bi bi-check-lg me-1"></i> Simpan Kategori
                    </button>
                </form>
            </div>
        </div>

        {{-- List Kategori --}}
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-list-ul text-warning me-2"></i> Daftar Kategori</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th width="60">Icon</th>
                                <th>Nama</th>
                                <th>Slug</th>
                                <th width="120">Produk</th>
                                <th width="100" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td>
                                        <div class="icon-circle blue d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            <i class="{{ $category->icon ?? 'bi-tag' }}"></i>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $category->name }}</div>
                                        <small class="text-muted">Dibuat
                                            {{ $category->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <code class="small">{{ $category->slug }}</code>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $category->products->count() }} produk
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Hapus kategori \"{{ $category->name }}\"? Pastikan tidak ada produk yang menggunakan kategori ini.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                {{ $category->products->count() > 0 ? 'disabled title="Tidak dapat dihapus karena masih ada produk"' : '' }}
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox display-6"></i><br>
                                        Belum ada kategori.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="mt-3">
                        {{ $categories->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Script Preview Icon --}}
    <script>
        document.getElementById('iconInput').addEventListener('input', function() {
            const iconClass = this.value.trim() || 'bi-tag';
            document.getElementById('iconPreview').className = iconClass;
        });
    </script>
@endsection
