@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="container py-5">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Produk</h2>
                <p class="text-muted mb-0">Edit: <strong>{{ $product->name }}</strong></p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        {{-- Alert Messages --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>⚠️ Validasi Gagal!</strong>
                <ul class="mb-0 mt-2 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="row g-4">
                <div class="col-lg-8">
                    {{-- Card: Informasi Dasar --}}
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Informasi Produk</h5>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $product->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Kategori <span
                                            class="text-danger">*</span></label>
                                    <select name="category_id"
                                        class="form-select @error('category_id') is-invalid @enderror" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Harga (Rp) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        value="{{ old('price', $product->price) }}" min="0" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3 mt-3">
                                <label class="form-label fw-semibold">Deskripsi</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Card: Gambar & Pengaturan --}}
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Gambar & Pengaturan</h5>

                            <div class="row g-4">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold d-block mb-2">Gambar Produk</label>
                                    <div class="text-center p-3 border rounded bg-light">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                class="img-fluid rounded mb-2" style="max-height: 180px;">
                                            <p class="small text-muted mb-2">Gambar saat ini</p>
                                        @else
                                            <div class="py-4 text-muted">
                                                <i class="bi bi-image display-4"></i>
                                                <p class="small mt-2">Belum ada gambar</p>
                                            </div>
                                        @endif
                                        <input type="file" name="image" class="form-control form-control-sm"
                                            accept="image/*">
                                        <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengganti
                                            gambar</small>
                                        @error('image')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-7">
                                    <label class="form-label fw-semibold d-block mb-3">Pengaturan</label>

                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" name="is_available"
                                            id="is_available" value="1"
                                            {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="is_available">Produk
                                            Tersedia</label>
                                        <div class="form-text">Nonaktifkan jika produk sedang habis</div>
                                    </div>

                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" name="is_best_seller"
                                            id="is_best_seller" value="1"
                                            {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="is_best_seller">Tandai sebagai Best
                                            Seller</label>
                                        <div class="form-text">Produk akan muncul dengan badge khusus</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.products.index') }}"
                            class="btn btn-outline-secondary btn-lg px-4">Batal</a>
                    </div>
                </div>

                {{-- Sidebar: Preview --}}
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 sticky-top" style="top: 90px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">Preview</h6>
                            <div class="card border">
                                <div class="text-center p-3 bg-light" style="min-height: 150px;">
                                    <img id="preview-img"
                                        src="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                                        class="img-fluid rounded"
                                        style="max-height: 120px; display: {{ $product->image ? 'block' : 'none' }};">
                                    <i id="preview-placeholder" class="bi bi-cup-straw display-4 text-muted"
                                        style="display: {{ $product->image ? 'none' : 'block' }};"></i>
                                </div>
                                <div class="p-3">
                                    <div class="fw-bold mb-1" id="preview-name">{{ $product->name }}</div>
                                    <div class="text-success fw-bold" id="preview-price">Rp
                                        {{ number_format($product->price, 0, ',', '.') }}</div>
                                    <div class="mt-2">
                                        <span
                                            class="badge {{ $product->is_available ? 'bg-success' : 'bg-secondary' }} small">
                                            {{ $product->is_available ? 'Tersedia' : 'Habis' }}
                                        </span>
                                        @if ($product->is_best_seller)
                                            <span class="badge bg-danger small ms-1"><i class="bi bi-fire"></i></span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Script Preview Realtime --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Preview nama & harga
            document.querySelector('input[name="name"]')?.addEventListener('input', function(e) {
                document.getElementById('preview-name').textContent = e.target.value || '-';
            });
            document.querySelector('input[name="price"]')?.addEventListener('input', function(e) {
                const price = parseInt(e.target.value) || 0;
                document.getElementById('preview-price').textContent = 'Rp ' + price.toLocaleString(
                'id-ID');
            });

            // Preview gambar
            document.querySelector('input[name="image"]')?.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        const img = document.getElementById('preview-img');
                        const placeholder = document.getElementById('preview-placeholder');
                        img.src = ev.target.result;
                        img.style.display = 'block';
                        placeholder.style.display = 'none';
                    }
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        });
    </script>
@endsection
