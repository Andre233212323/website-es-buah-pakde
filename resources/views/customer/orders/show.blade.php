@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
    <div class="container py-5">
        {{-- Success Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-receipt text-primary-custom me-2"></i>Detail Pesanan</h2>
                <p class="text-muted mb-0">No: <strong class="text-dark">{{ $order->order_number }}</strong> |
                    {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="row g-4">
            {{-- Left Column --}}
            <div class="col-lg-8">
                {{-- Status Card --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <span
                                class="badge {{ $order->status === 'completed'
                                    ? 'bg-success'
                                    : ($order->status === 'processing'
                                        ? 'bg-info text-dark'
                                        : ($order->status === 'cancelled'
                                            ? 'bg-danger'
                                            : 'bg-warning text-dark')) }} fs-6 px-4 py-2 rounded-pill shadow-sm">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <p class="text-muted small mb-0"><i class="bi bi-clock me-1"></i> Pesanan dibuat
                            {{ $order->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                {{-- Items Table --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-box-seam me-2"></i>Produk Dipesan</h5>
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td class="fw-semibold">{{ $item->product->name }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td class="text-end fw-bold">Rp
                                                {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold fs-5">Total Pembayaran</td>
                                        <td class="text-end fw-bold text-success fs-4">Rp
                                            {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                @if ($order->notes)
                    <div class="card shadow-sm border-0 mb-4 bg-light">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-2"><i class="bi bi-chat-left-text me-2"></i>Catatan Pesanan</h6>
                            <p class="text-muted mb-0">{{ $order->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right Column --}}
            <div class="col-lg-4">
                {{-- Shipping Info --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Alamat Pengiriman</h5>
                        <p class="fw-semibold mb-1">{{ auth()->user()->name }}</p>
                        <p class="text-muted small mb-0">{{ $order->shipping_address }}</p>
                        <hr class="my-3">
                        <p class="mb-1"><strong>Telepon:</strong> {{ $order->phone }}</p>
                    </div>
                </div>

                {{-- Payment Info --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-wallet2 text-success me-2"></i>Pembayaran</h5>
                        <div class="mb-2">
                            <span class="text-muted small d-block">Metode:</span>
                            <div class="fw-bold">{{ ucfirst($order->payment_method) }}</div>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted small d-block">Status:</span>
                            <span
                                class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $order->payment_status === 'paid' ? '✅ Lunas' : '⏳ Menunggu Konfirmasi' }}
                            </span>
                        </div>

                        @if ($order->payment_proof)
                            <div class="mt-3">
                                <span class="text-muted small d-block mb-2">Bukti Pembayaran:</span>
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="d-block">
                                    <img src="{{ asset('storage/' . $order->payment_proof) }}"
                                        class="img-fluid rounded border shadow-sm"
                                        style="max-height: 180px; width: 100%; object-fit: cover;" alt="Bukti Transfer">
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="d-grid gap-2">
                    <a href="{{ route('customer.menu') }}" class="btn btn-fruit">
                        <i class="bi bi-cart-plus me-2"></i>Pesan Lagi
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20Pakde,%20saya%20mau%20tanya%20order%20{{ $order->order_number }}"
                        target="_blank" class="btn btn-outline-success">
                        <i class="bi bi-whatsapp me-2"></i>Hubungi Admin
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Auto Clear Cart setelah checkout sukses --}}
    @if (session('success'))
        <script>
            localStorage.removeItem('ebp_cart');
        </script>
    @endif
@endsection
