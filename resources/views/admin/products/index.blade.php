@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
    <div class="container py-5">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-box-seam text-primary me-2"></i>Manajemen Produk</h2>
                <p class="text-muted mb-0">Kelola semua produk Es Buah Pakde</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-fruit">
                <i class="bi bi-plus-lg me-2"></i>Tambah Produk
            </a>
        </div>

        {{-- Search & Filter --}}
        <div class="card-custom p-3 mb-4 shadow-sm">
            <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                            value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach (\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-fruit w-100"><i class="bi bi-funnel"></i></button>
                </div>
            </form>
        </div>

        {{-- Product Table --}}
        <div class="card-custom shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Best Seller</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            style="width: 50px; height: 50px; border-radius: 10px; overflow: hidden; background: linear-gradient(135deg, #ffecd2, #fcb69f); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" class="w-100 h-100"
                                                    style="object-fit: cover;">
                                            @else
                                                <i class="bi bi-cup-straw text-white"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $product->name }}</div>
                                            <small class="text-muted">{{ Str::limit($product->description, 40) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span
                                        class="badge bg-light text-dark small">{{ $product->category->name ?? '-' }}</span>
                                </td>
                                <td class="text-end fw-bold text-success">Rp
                                    {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $product->is_available ? '✅' : '❌' }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $product->is_available ? 'bg-success' : 'bg-danger' }} small">
                                        {{ $product->is_available ? 'Tersedia' : 'Habis' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($product->is_best_seller)
                                        <span class="badge bg-danger small"><i class="bi bi-fire me-1"></i>Yes</span>
                                    @else
                                        <span class="badge bg-light text-muted small">No</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin hapus produk ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox display-4 d-block mb-2 opacity-50"></i>
                                    Belum ada produk. <a href="{{ route('admin.products.create') }}"
                                        class="text-primary">Tambah produk pertama</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($products->hasPages())
                <div class="p-3 border-top">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
