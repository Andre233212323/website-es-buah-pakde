@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Header --}}
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 class="fw-bold mb-0"><i class="bi bi-plus-circle text-success me-2"></i> Tambah Produk Baru</h2>
                    <p class="text-muted mb-0 small">Isi form di bawah untuk menambahkan menu ke katalog Es Buah Pakde.</p>
                </div>
            </div>

            {{-- Form Card --}}
            <div class="card-custom p-4 p-md-5">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Nama & Harga --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold"><i class="bi bi-tag me-1 text-primary"></i> Nama Produk
                                *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Contoh: Es Buah Mix Pakde" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold"><i class="bi bi-cash me-1 text-success"></i> Harga (Rp)
                                *</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                                value="{{ old('price') }}" placeholder="15000" min="1000" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="bi bi-grid me-1 text-warning"></i> Kategori</label>
                        <div class="input-group">
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">-- Tanpa Kategori --</option>
                                @foreach ($categories ?? \App\Models\Category::latest()->get() as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary"
                                title="Kelola Kategori">
                                <i class="bi bi-gear"></i>
                            </a>
                        </div>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted mt-1 d-block">
                            <a href="{{ route('admin.categories.index') }}" target="_blank" class="text-decoration-none">+
                                Tambah kategori baru</a>
                        </small>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="bi bi-text-paragraph me-1 text-info"></i>
                            Deskripsi</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3"
                            placeholder="Jelaskan bahan, rasa, atau keunggulan produk...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Opsional. Maksimal 1000 karakter.</small>
                    </div>

                    {{-- Upload Gambar --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold"><i class="bi bi-image me-1 text-danger"></i> Gambar
                            Produk</label>
                        <div class="border rounded-3 p-3 bg-light">
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                accept="image/*" id="imageInput">
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle"></i> Format: JPG/PNG/WEBP. Maksimal 2MB.
                            </small>

                            {{-- Preview Gambar --}}
                            <div class="mt-3 text-center" id="imagePreviewContainer" style="display: none;">
                                <img id="imagePreview" src="" class="img-fluid rounded shadow-sm"
                                    style="max-height: 200px;">
                                <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearImage()">
                                    <i class="bi bi-trash"></i> Hapus Gambar
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Toggle Ketersediaan --}}
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_available" id="availability"
                                value="1" checked>
                            <label class="form-check-label fw-semibold" for="availability">
                                <i class="bi bi-toggle-on me-1 text-success"></i> Produk Tersedia & Aktif Ditampilkan
                            </label>

                        </div>
                        <small class="text-muted">Nonaktifkan jika produk sedang habis atau dalam persiapan.</small>
                    </div>
                    {{-- Checkbox Best Seller --}}
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_best_seller" id="is_best_seller"
                            value="1" {{ old('is_best_seller') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_best_seller">
                            <i class="bi bi-fire text-danger me-1"></i> Tandai sebagai Best Seller
                        </label>
                        <div class="form-text">Produk ini akan muncul dengan badge khusus di halaman depan.</div>
                    </div>
                    {{-- Action Buttons --}}
                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-fruit px-4 py-2">
                            <i class="bi bi-check-lg me-1"></i> Simpan Produk
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary px-4 py-2">
                            <i class="bi bi-x-lg me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Script Preview Gambar --}}
    @push('scripts')
        <script>
            document.getElementById('imageInput').addEventListener('change', function(e) {
                const file = e.target.files[0];
                const preview = document.getElementById('imagePreview');
                const container = document.getElementById('imagePreviewContainer');

                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran gambar maksimal 2MB!');
                        this.value = '';
                        container.style.display = 'none';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(event) {
                        preview.src = event.target.result;
                        container.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                }
            });

            function clearImage() {
                document.getElementById('imageInput').value = '';
                document.getElementById('imagePreviewContainer').style.display = 'none';
                document.getElementById('imagePreview').src = '';
            }
        </script>
    @endpush
@endsection
