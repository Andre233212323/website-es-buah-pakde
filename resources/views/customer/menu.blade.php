@extends('layouts.app')

@section('title', 'Menu Es Buah Pakde')

@section('content')
    <div class="container py-5">
        {{-- Header --}}
        <div class="text-center mb-5">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-cup-straw text-primary-custom me-2"></i>Menu Kami
            </h1>
            <p class="text-muted mb-0">Pilih minuman segar favoritmu hari ini! 🍊</p>
        </div>

        {{-- Filter Kategori --}}
        <div class="d-flex justify-content-center gap-2 mb-4 flex-wrap" id="category-filters">
            <button class="btn btn-fruit-outline active" data-filter="all">
                <i class="bi bi-grid me-1"></i>Semua
            </button>
            @foreach ($categories as $category)
                <button class="btn btn-fruit-outline" data-filter="{{ $category->id }}">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        {{-- Product Grid --}}
        <div class="row g-4" id="product-grid">
            @forelse($products as $product)
                <div class="col-md-6 col-lg-4 col-xl-3 product-item" data-category="{{ $product->category_id }}">
                    <div class="card-custom h-100 shadow-sm border-0 overflow-hidden">
                        {{-- Gambar Produk --}}
                        <div class="position-relative"
                            style="height: 200px; background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            @if ($product->is_best_seller)
                                <span class="position-absolute top-0 start-0 m-2 badge bg-danger text-white shadow-sm">
                                    <i class="bi bi-fire me-1"></i>Best Seller
                                </span>
                            @endif

                            @if ($product->category)
                                <span class="position-absolute top-0 end-0 m-2 badge bg-white text-dark shadow-sm">
                                    {{ $product->category->name }}
                                </span>
                            @endif

                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-100 h-100"
                                    style="object-fit: contain; padding: 15px;" alt="{{ $product->name }}">
                            @else
                                <i class="bi bi-cup-straw display-4 text-white opacity-75"></i>
                            @endif
                        </div>

                        {{-- Info Produk --}}
                        <div class="p-4">
                            <h5 class="fw-bold mb-1">{{ $product->name }}</h5>
                            <p class="text-muted small mb-3">{{ Str::limit($product->description, 50) }}</p>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold text-success fs-5">Rp
                                    {{ number_format($product->price, 0, ',', '.') }}</span>
                                @if (!$product->is_available)
                                    <span class="badge bg-secondary">Habis</span>
                                @endif
                            </div>

                            @if ($product->is_available)
                                <button class="btn btn-fruit w-100 add-to-cart" data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}" data-price="{{ $product->price }}"
                                    data-image="{{ $product->image ?? '' }}">
                                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                </button>
                            @else
                                <button class="btn btn-outline-secondary w-100" disabled>
                                    <i class="bi bi-x-circle me-2"></i>Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-emoji-frown display-1 text-muted opacity-50"></i>
                    <p class="mt-3 text-muted">Belum ada produk tersedia.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($products->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- ========================================== --}}
    {{--  FLOATING CART BUTTON & OFFCANVAS PANEL  --}}
    {{-- ========================================== --}}
    <button
        class="btn btn-fruit rounded-circle shadow-lg position-fixed bottom-0 end-0 m-4 d-flex align-items-center justify-content-center"
        style="width: 64px; height: 64px; z-index: 1050; transition: transform 0.2s;"
        onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'"
        data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
        <i class="bi bi-cart3 fs-3"></i>
        <span
            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-2 border-white"
            id="cart-badge" style="font-size: 0.75rem; display: none;">0</span>
    </button>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header bg-light border-bottom">
            <h5 class="offcanvas-title fw-bold" id="cartOffcanvasLabel">
                <i class="bi bi-bag-check-fill text-primary-custom me-2"></i>Keranjang Belanja
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column p-0">
            <div id="cart-items-list" class="flex-grow-1 overflow-auto p-3">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-cart-x display-4 opacity-50"></i>
                    <p class="mt-2 mb-0">Keranjang masih kosong</p>
                </div>
            </div>

            <div class="border-top p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold">Total Pembayaran:</span>
                    <span class="fw-bold text-success fs-5" id="cart-total">Rp 0</span>
                </div>
                <a href="{{ route('customer.checkout') }}" class="btn btn-fruit w-100 py-2 fw-bold" id="checkout-btn"
                    disabled>
                    <i class="bi bi-credit-card me-2"></i>Lanjut ke Pembayaran
                </a>
                <button class="btn btn-outline-danger btn-sm w-100 mt-2 d-none" id="clear-cart-btn" onclick="clearCart()">
                    <i class="bi bi-trash3 me-1"></i>Kosongkan Keranjang
                </button>
            </div>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
        <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive"
            aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <span id="toastMessage">Produk ditambahkan!</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .btn-fruit-outline {
            border: 2px solid var(--primary, #ff6b35);
            color: var(--primary, #ff6b35);
            background: transparent;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-fruit-outline:hover,
        .btn-fruit-outline.active {
            background: var(--primary, #ff6b35);
            color: white;
        }

        .product-item {
            transition: all 0.3s ease;
        }

        .product-item.filtered {
            display: none !important;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }
    </style>
@endpush

@push('scripts')
    <script>
        // ==========================================
        // KERANJANG BELANJA (LocalStorage)
        // ==========================================
        let cart = JSON.parse(localStorage.getItem('ebp_cart')) || [];

        function updateCartUI() {
            const badge = document.getElementById('cart-badge');
            const list = document.getElementById('cart-items-list');
            const totalEl = document.getElementById('cart-total');
            const checkoutBtn = document.getElementById('checkout-btn');
            const clearBtn = document.getElementById('clear-cart-btn');

            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            badge.textContent = totalQty;
            badge.style.display = totalQty > 0 ? 'inline-flex' : 'none';

            checkoutBtn.disabled = cart.length === 0;
            clearBtn.classList.toggle('d-none', cart.length === 0);

            if (cart.length === 0) {
                list.innerHTML = `
                <div class="text-center text-muted py-5">
                    <i class="bi bi-cart-x display-4 opacity-50"></i>
                    <p class="mt-2 mb-0">Keranjang masih kosong</p>
                </div>`;
                totalEl.textContent = 'Rp 0';
                return;
            }

            let html = '';
            let total = 0;
            cart.forEach((item, index) => {
                const subtotal = item.price * item.qty;
                total += subtotal;
                html += `
                <div class="d-flex align-items-center gap-3 mb-3 p-2 border rounded bg-white">
                    <div class="fw-bold text-primary-custom" style="min-width: 32px;">${item.qty}×</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small mb-1">${item.name}</div>
                        <small class="text-muted">Rp ${item.price.toLocaleString('id-ID')}</small>
                    </div>
                    <div class="fw-bold text-end me-2" style="min-width: 70px;">Rp ${subtotal.toLocaleString('id-ID')}</div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary px-2" onclick="changeQty(${index}, -1)">−</button>
                        <button class="btn btn-outline-secondary px-2" onclick="changeQty(${index}, 1)">+</button>
                    </div>
                    <button class="btn btn-sm btn-outline-danger px-2" onclick="removeFromCart(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>`;
            });

            list.innerHTML = html;
            totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        function addToCart(productData) {
            const existing = cart.find(item => item.id == productData.id);
            if (existing) {
                existing.qty++;
            } else {
                cart.push({
                    ...productData,
                    qty: 1
                });
            }
            saveCart();
            updateCartUI();
        }

        function changeQty(index, delta) {
            cart[index].qty += delta;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            saveCart();
            updateCartUI();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            saveCart();
            updateCartUI();
        }

        function clearCart() {
            if (confirm('Yakin ingin mengosongkan keranjang?')) {
                cart = [];
                saveCart();
                updateCartUI();
            }
        }

        function saveCart() {
            localStorage.setItem('ebp_cart', JSON.stringify(cart));
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Tombol Tambah ke Keranjang
            document.querySelectorAll('.add-to-cart').forEach(btn => {
                btn.addEventListener('click', function() {
                    addToCart({
                        id: this.dataset.id,
                        name: this.dataset.name,
                        price: parseInt(this.dataset.price),
                        image: this.dataset.image
                    });

                    const toastEl = document.getElementById('cartToast');
                    document.getElementById('toastMessage').textContent =
                        `✅ ${this.dataset.name} ditambahkan!`;
                    bootstrap.Toast.getOrCreateInstance(toastEl).show();
                });
            });

            // Filter Kategori
            document.querySelectorAll('#category-filters button').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('#category-filters button').forEach(b => b.classList
                        .remove('active'));
                    this.classList.add('active');

                    const filter = this.dataset.filter;
                    document.querySelectorAll('.product-item').forEach(item => {
                        item.classList.toggle('filtered', filter !== 'all' && item.dataset
                            .category != filter);
                    });
                });
            });

            // Render awal
            updateCartUI();
        });
    </script>
@endpush
