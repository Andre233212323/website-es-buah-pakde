@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">
                    <i class="bi bi-wallet2 text-primary me-2"></i>Pembayaran
                </h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('customer.checkout.store') }}" method="POST" enctype="multipart/form-data"
                    id="checkout-form" onsubmit="return prepareCartData()">
                    @csrf
                    <input type="hidden" name="cart_data" id="cart-data-input" value="[]">

                    {{-- Alamat --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Alamat Pengiriman
                            </h5>
                            <textarea name="shipping_address" class="form-control mb-3" rows="3" required>{{ old('shipping_address', auth()->user()->address ?? '') }}</textarea>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Telepon *</label>
                                    <input type="tel" name="phone" class="form-control"
                                        value="{{ old('phone', auth()->user()->phone ?? '') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-credit-card-2-front text-warning me-2"></i>Metode
                                Pembayaran</h5>

                            <div class="mb-3">
                                <label class="form-check p-3 border rounded-3 mb-2 d-block">
                                    <input type="radio" name="payment_method" value="cod" class="me-2"
                                        {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                                        onchange="togglePayment('cod')">
                                    <strong>COD (Bayar di Tempat)</strong>
                                    <br><small class="text-muted">Bayar saat pesanan diterima</small>
                                </label>

                                <label class="form-check p-3 border rounded-3 mb-2 d-block">
                                    <input type="radio" name="payment_method" value="transfer" class="me-2"
                                        {{ old('payment_method') === 'transfer' ? 'checked' : '' }}
                                        onchange="togglePayment('transfer')">
                                    <strong>Transfer Bank</strong>
                                    <br><small class="text-muted">BCA, Mandiri, BNI, BRI</small>
                                </label>

                                <label class="form-check p-3 border rounded-3 d-block">
                                    <input type="radio" name="payment_method" value="qris" class="me-2"
                                        {{ old('payment_method') === 'qris' ? 'checked' : '' }}
                                        onchange="togglePayment('qris')">
                                    <strong>QRIS / E-Wallet</strong>
                                    <br><small class="text-muted">GoPay, OVO, Dana, ShopeePay</small>
                                </label>
                            </div>

                            {{-- Informasi Pembayaran --}}
                            <div id="payment_box" class="p-3 bg-light rounded-3 border mt-3"
                                style="{{ in_array(old('payment_method'), ['transfer', 'qris']) ? '' : 'display:none;' }}">

                                <div id="info_transfer"
                                    style="{{ old('payment_method') === 'transfer' ? '' : 'display:none;' }}">
                                    <p class="mb-2"><strong>Bank:</strong> BCA<br>
                                        <strong>No. Rekening:</strong> 1234567890<br>
                                        <strong>Atas Nama:</strong> PT Es Buah Pakde
                                    </p>
                                </div>

                                <div id="info_qris" style="{{ old('payment_method') === 'qris' ? '' : 'display:none;' }}">
                                    <p class="mb-2">Scan QRIS dengan aplikasi e-wallet Anda</p>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fw-semibold">Upload Bukti Pembayaran *</label>
                                    <input type="file" name="payment_proof" class="form-control" accept="image/*,.pdf"
                                        id="proof_file"
                                        {{ in_array(old('payment_method'), ['transfer', 'qris']) ? 'required' : '' }}>
                                </div>

                                <div id="proof_preview" style="display:none;">
                                    <img src="" class="img-fluid rounded border mt-2" style="max-height:150px;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2"></i>Catatan</h5>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    {{-- Terms --}}
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agree" required>
                            <label class="form-check-label text-muted small" for="agree">Saya setuju <a href="#"
                                    class="text-primary">Syarat & Ketentuan</a></label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-fruit btn-lg w-100 py-3">
                        <i class="bi bi-check-circle-fill me-2"></i>Konfirmasi & Bayar
                    </button>
                </form>
            </div>

            {{-- Ringkasan --}}
            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top:100px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-receipt text-primary me-2"></i>Ringkasan</h5>
                        <div id="cart_items"></div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total:</span>
                            <span class="text-success" id="cart_total">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ===== TOGGLE PAYMENT INFO =====
        function togglePayment(method) {
            var box = document.getElementById('payment_box');
            var transfer = document.getElementById('info_transfer');
            var qris = document.getElementById('info_qris');
            var proof = document.getElementById('proof_file');

            if (method === 'cod') {
                box.style.display = 'none';
                if (proof) proof.required = false;
            } else {
                box.style.display = 'block';
                if (proof) proof.required = true;
                if (method === 'transfer') {
                    transfer.style.display = 'block';
                    qris.style.display = 'none';
                } else {
                    transfer.style.display = 'none';
                    qris.style.display = 'block';
                }
            }
        }

        // ===== PREPARE CART DATA BEFORE SUBMIT =====
        function prepareCartData() {
            console.log('Preparing cart data for submit...');

            let cart = [];
            try {
                var stored = localStorage.getItem('ebp_cart');
                if (stored) cart = JSON.parse(stored);
            } catch (e) {
                console.error('Failed to parse cart:', e);
            }

            var cartInput = document.getElementById('cart-data-input');
            if (cartInput) {
                cartInput.value = JSON.stringify(cart);
                console.log('Cart data set:', cartInput.value);
            }

            if (cart.length === 0) {
                alert('Keranjang belanja kosong!');
                return false;
            }

            return true;
        }

        // ===== RENDER CART SUMMARY =====
        (function renderCart() {
            var cart = [];
            try {
                var data = localStorage.getItem('ebp_cart');
                if (data) cart = JSON.parse(data);
            } catch (e) {}

            var div = document.getElementById('cart_items');
            var total = document.getElementById('cart_total');

            if (!cart || cart.length === 0) {
                div.innerHTML = '<p class="text-muted">Keranjang kosong</p>';
                total.textContent = 'Rp 0';
                return;
            }

            var html = '',
                sum = 0;
            cart.forEach(function(i) {
                var s = i.price * i.qty;
                sum += s;
                html += '<div class="d-flex justify-content-between mb-2 small">' +
                    '<div><div class="fw-semibold">' + i.name + '</div>' +
                    '<small class="text-muted">' + i.qty + ' × Rp ' + i.price.toLocaleString('id-ID') +
                    '</small></div>' +
                    '<div class="fw-bold">Rp ' + s.toLocaleString('id-ID') + '</div></div>';
            });

            div.innerHTML = html;
            total.textContent = 'Rp ' + sum.toLocaleString('id-ID');

            // Also update hidden input
            var cartInput = document.getElementById('cart-data-input');
            if (cartInput) cartInput.value = JSON.stringify(cart);
        })();

        // ===== FILE PREVIEW =====
        var proof = document.getElementById('proof_file');
        if (proof) {
            proof.onchange = function(e) {
                var file = e.target.files[0];
                var prev = document.getElementById('proof_preview');
                if (!file) {
                    prev.style.display = 'none';
                    return;
                }
                if (file.size > 2097152) {
                    alert('Max 2MB');
                    this.value = '';
                    prev.style.display = 'none';
                    return;
                }
                var r = new FileReader();
                r.onload = function(ev) {
                    prev.querySelector('img').src = ev.target.result;
                    prev.style.display = 'block';
                };
                r.readAsDataURL(file);
            };
        }

        // ===== FORM VALIDATION =====
        document.querySelector('form').onsubmit = function(e) {
            if (!document.getElementById('agree').checked) {
                e.preventDefault();
                alert('Setujui syarat & ketentuan');
                return false;
            }
            // Cart validation handled by prepareCartData()
        };
    </script>
@endsection
