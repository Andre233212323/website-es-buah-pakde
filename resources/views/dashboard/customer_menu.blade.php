@extends('layouts.app')
@section('title', 'Menu Es Buah')

@section('content')
    <div class="container py-4 py-lg-5">
        {{-- Header --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 animate-fade-in">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-grid-3x3-gap-fill text-primary-custom me-2"></i>Menu Es Buah</h2>
                <p class="text-muted mb-0">Pilih kesegaran favoritmu dan tambahkan ke keranjang.</p>
            </div>
            <button class="btn btn-fruit position-relative d-flex align-items-center gap-2 px-4 py-2" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
                <i class="bi bi-cart3"></i> Keranjang
                <span id="cart-badge"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">0</span>
            </button>
        </div>

        {{-- Category Filter --}}
        <div class="card-custom p-3 mb-4 shadow-sm">
            <div class="d-flex gap-2 overflow-auto pb-1" id="category-filters">
                <button class="btn btn-sm btn-fruit active" data-category="all">Semua</button>
                @php $categories = \App\Models\Category::whereHas('products', fn($q) => $q->where('is_available', true))->get(); @endphp
                @foreach ($categories as $cat)
                    <button class="btn btn-sm btn-outline-fruit"
                        data-category="{{ $cat->id }}">{{ $cat->name }}</button>
                @endforeach
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="row g-4" id="product-grid">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3 product-item" data-category="{{ $product->category_id ?? '' }}">
                    <div class="card-custom overflow-hidden h-100 d-flex flex-column hover-scale">
                        <div class="position-relative"
                            style="height: 200px; background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); overflow: hidden;">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="w-100 h-100" style="object-fit: cover;">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-cup-straw display-4 text-white opacity-75"></i>
                                </div>
                            @endif

                            {{-- Badge tetap ada --}}
                            @if ($loop->first)
                                <span
                                    class="position-absolute top-0 start-0 m-3 badge bg-danger text-white small shadow-sm">
                                    <i class="bi bi-fire me-1"></i>Best Seller
                                </span>
                            @endif
                        </div>
                        <div class="p-3 flex-grow-1 d-flex flex-column">
                            <h5 class="fw-bold mb-1 small">{{ $product->name }}</h5>
                            <p class="text-muted small mb-3 flex-grow-1"
                                style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $product->description }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold text-success">Rp
                                    {{ number_format($product->price, 0, ',', '.') }}</span>
                                <button class="btn btn-sm btn-outline-fruit btn-add-cart rounded-pill px-3"
                                    data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}">
                                    <i class="bi bi-plus-lg"></i> Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted opacity-50"></i>
                    <p class="mt-3 text-muted">Menu sedang dalam persiapan.</p>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="mt-4 d-flex justify-content-center">{{ $products->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>

    {{-- Cart Offcanvas --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas">
        <div class="offcanvas-header border-bottom bg-light">
            <h5 class="offcanvas-title fw-bold"><i class="bi bi-cart3 me-2"></i>Keranjang</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div id="cart-items" class="flex-grow-1 overflow-auto mb-3"></div>
            <div class="border-top pt-3 mt-auto">
                <div class="d-flex justify-content-between fw-bold mb-3 fs-5">
                    <span>Total:</span>
                    <span class="text-success" id="cart-total">Rp 0</span>
                </div>
                <form action="{{ route('customer.checkout') }}" method="GET" id="checkout-form">
                    <input type="hidden" name="cart_data" id="cart-data-input">
                    <button type="submit" class="btn btn-fruit w-100 py-2" id="btn-checkout" disabled>
                        <i class="bi bi-box-arrow-in-right me-2"></i> Lanjut ke Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .hover-scale {
                transition: transform 0.2s;
            }

            .hover-scale:hover {
                transform: translateY(-4px);
            }

            .product-item {
                display: block;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                let cart = JSON.parse(localStorage.getItem('ebp_cart')) || [];
                updateCartUI();

                document.querySelectorAll('#category-filters button').forEach(btn => {
                    btn.addEventListener('click', function() {
                        document.querySelectorAll('#category-filters button').forEach(b => b.classList
                            .remove('btn-fruit', 'active'));
                        document.querySelectorAll('#category-filters button').forEach(b => b.classList
                            .add('btn-outline-fruit'));
                        this.classList.remove('btn-outline-fruit');
                        this.classList.add('btn-fruit', 'active');

                        const cat = this.dataset.category;
                        document.querySelectorAll('.product-item').forEach(item => {
                            item.style.display = (cat === 'all' || item.dataset.category ==
                                cat) ? 'block' : 'none';
                        });
                    });
                });

                document.querySelectorAll('.btn-add-cart').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.dataset.id);
                        const existing = cart.find(i => i.id === id);
                        if (existing) existing.qty++;
                        else cart.push({
                            id,
                            name: this.dataset.name,
                            price: parseFloat(this.dataset.price),
                            qty: 1
                        });
                        saveCart();

                        const orig = this.innerHTML;
                        this.innerHTML = '<i class="bi bi-check-lg"></i>';
                        this.classList.replace('btn-outline-fruit', 'btn-fruit');
                        setTimeout(() => {
                            this.innerHTML = orig;
                            this.classList.replace('btn-fruit', 'btn-outline-fruit');
                        }, 1000);
                    });
                });

                function saveCart() {
                    localStorage.setItem('ebp_cart', JSON.stringify(cart));
                    updateCartUI();
                }

                function updateCartUI() {
                    const container = document.getElementById('cart-items');
                    const badge = document.getElementById('cart-badge');
                    const totalEl = document.getElementById('cart-total');
                    const btn = document.getElementById('btn-checkout');
                    const input = document.getElementById('cart-data-input');

                    if (cart.length === 0) {
                        container.innerHTML =
                            '<div class="text-center text-muted py-5"><i class="bi bi-cart-x display-4 opacity-50"></i><p class="mt-2">Keranjang kosong</p></div>';
                        badge?.classList.add('d-none');
                        totalEl.textContent = 'Rp 0';
                        btn.disabled = true;
                        return;
                    }

                    let html = '',
                        total = 0,
                        count = 0;
                    cart.forEach((item, i) => {
                        const sub = item.price * item.qty;
                        total += sub;
                        count += item.qty;
                        html += `<div class="d-flex justify-content-between align-items-start mb-3 p-2 bg-light rounded">
                <div class="flex-grow-1 pe-2">
                    <div class="fw-semibold small">${item.name}</div>
                    <small class="text-muted">Rp ${item.price.toLocaleString('id-ID')}</small>
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="changeQty(${i}, -1)">-</button>
                        <span class="fw-bold small">${item.qty}</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="changeQty(${i}, 1)">+</button>
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-bold small">Rp ${sub.toLocaleString('id-ID')}</div>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 mt-1" onclick="removeItem(${i})"><i class="bi bi-trash"></i></button>
                </div>
            </div>`;
                    });

                    container.innerHTML = html;
                    if (badge) {
                        badge.textContent = count;
                        badge.classList.remove('d-none');
                    }
                    totalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
                    btn.disabled = false;
                    if (input) input.value = JSON.stringify(cart);
                }

                window.changeQty = (i, d) => {
                    if (cart[i]) {
                        cart[i].qty += d;
                        if (cart[i].qty <= 0) cart.splice(i, 1);
                        saveCart();
                    }
                };
                window.removeItem = (i) => {
                    cart.splice(i, 1);
                    saveCart();
                };
            });
        </script>
    @endpush
@endsection
