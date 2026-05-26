@extends('layouts.app')

@section('title', 'Dashboard Customer')

@section('content')
    {{-- Hero Welcome Section --}}
    <div class="container py-4 py-lg-5">
        <div class="hero-box mb-4 animate-fade-in">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-2">
                        👋 Halo, {{ auth()->user()->name }}!
                    </h1>
                    <p class="lead mb-0 opacity-75">
                        Siap menikmati kesegaran es buah hari ini? Yuk, pesan sekarang!
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-20 px-4 py-2 rounded-pill">
                        <i class="bi bi-star-fill text-warning"></i>
                        <span class="fw-semibold text-dark">Member Aktif</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="row g-4 mb-5">
            @php
                $userId = auth()->id();
                $myOrders = \App\Models\Order::where('user_id', $userId)->get();
                $stats = [
                    [
                        'label' => 'Total Pesanan',
                        'value' => $myOrders->count(),
                        'icon' => 'bi-receipt',
                        'color' => 'blue',
                        'desc' => 'Semua transaksi',
                    ],
                    [
                        'label' => 'Diproses',
                        'value' => $myOrders->whereIn('status', ['pending', 'processing'])->count(),
                        'icon' => 'bi-hourglass-split',
                        'color' => 'orange',
                        'desc' => 'Sedang disiapkan',
                    ],
                    [
                        'label' => 'Selesai',
                        'value' => $myOrders->where('status', 'completed')->count(),
                        'icon' => 'bi-check-circle',
                        'color' => 'green',
                        'desc' => 'Sudah diterima',
                    ],
                    [
                        'label' => 'Total Belanja',
                        'value' =>
                            'Rp ' .
                            number_format($myOrders->where('status', 'completed')->sum('total_amount') / 1000, 0) .
                            'k',
                        'icon' => 'bi-wallet2',
                        'color' => 'purple',
                        'desc' => 'Pengeluaran bulan ini',
                    ],
                ];
            @endphp

            @foreach ($stats as $stat)
                <div class="col-6 col-lg-3">
                    <div class="card-custom p-4 h-100 animate-fade-in" style="animation-delay: {{ $loop->index * 0.1 }}s">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="icon-circle {{ $stat['color'] }}" style="width: 48px; height: 48px;">
                                <i class="{{ $stat['icon'] }} fs-5"></i>
                            </div>
                            @if ($loop->first)
                                <span class="badge bg-light text-dark small">Bulan Ini</span>
                            @endif
                        </div>
                        <h3 class="fw-bold mb-1">{{ $stat['value'] }}</h3>
                        <p class="text-muted small mb-0">{{ $stat['label'] }}</p>
                        <p class="text-muted small opacity-75 mb-0">{{ $stat['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Quick Actions & Recent Orders --}}
        <div class="row g-4">
            {{-- Quick Actions --}}
            <div class="col-lg-4">
                <div class="card-custom p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-lightning-charge text-warning me-2"></i>Aksi Cepat
                        </h5>
                    </div>

                    <div class="d-grid gap-3">
                        <a href="{{ route('customer.menu') }}" class="btn btn-outline-fruit text-start py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-circle orange" style="width: 40px; height: 40px;">
                                    <i class="bi bi-menu-button"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Pesan Sekarang</div>
                                    <small class="text-muted">Lihat menu lengkap</small>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-fruit text-start py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-circle blue" style="width: 40px; height: 40px;">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Riwayat Pesanan</div>
                                    <small class="text-muted">Cek status pesanan</small>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('customer.profile.edit') }}" class="btn btn-outline-fruit text-start py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-circle purple" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-gear"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Profil Saya</div>
                                    <small class="text-muted">Kelola akun & alamat</small>
                                </div>
                            </div>
                        </a>

                        <a href="https://wa.me/6281234567890" target="_blank"
                            class="btn btn-outline-success text-start py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-circle green" style="width: 40px; height: 40px;">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Hubungi Admin</div>
                                    <small class="text-muted">Butuh bantuan?</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- Promo Card --}}
                    <div class="mt-4 p-4 rounded-4 bg-gradient-fruit text-white">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <i class="bi bi-gift-fill display-6"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Promo Spesial!</h6>
                                <small class="opacity-75">Diskon 10% pesanan pertama</small>
                            </div>
                        </div>
                        <code class="d-block mt-2 bg-white bg-opacity-20 px-3 py-2 rounded w-fit">
                            KODE: <strong>ESBUAH10</strong>
                        </code>
                    </div>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="col-lg-8">
                <div class="card-custom p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-list-ul text-primary me-2"></i>Pesanan Terbaru
                        </h5>
                        <a href="{{ route('customer.orders.index') }}" class="btn btn-sm btn-fruit">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>No. Order</th>
                                    <th>Tanggal</th>
                                    <th>Item</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $recentOrders = \App\Models\Order::with('items.product')
                                        ->where('user_id', auth()->id())
                                        ->latest()
                                        ->take(5)
                                        ->get();
                                @endphp

                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold small">{{ $order->order_number }}</span>
                                        </td>
                                        <td>
                                            <div>{{ $order->created_at->format('d M') }}</div>
                                            <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <ul class="list-unstyled mb-0 small">
                                                @foreach ($order->items->take(2) as $item)
                                                    <li>• {{ $item->product->name }}</li>
                                                @endforeach
                                                @if ($order->items->count() > 2)
                                                    <li class="text-muted">+{{ $order->items->count() - 2 }} lainnya</li>
                                                @endif
                                            </ul>
                                        </td>
                                        <td class="fw-semibold text-success">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span
                                                class="badge {{ $order->status === 'completed'
                                                    ? 'bg-success'
                                                    : ($order->status === 'processing'
                                                        ? 'bg-info text-dark'
                                                        : ($order->status === 'cancelled'
                                                            ? 'bg-danger'
                                                            : 'bg-warning text-dark')) }} small">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('customer.orders.show', $order) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="icon-circle orange mx-auto mb-3" style="width: 64px; height: 64px;">
                                                <i class="bi bi-inbox fs-4"></i>
                                            </div>
                                            <p class="text-muted mb-3">Belum ada pesanan.</p>
                                            <a href="{{ route('customer.menu') }}" class="btn btn-fruit btn-sm">
                                                <i class="bi bi-cart-plus me-1"></i> Mulai Memesan
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Featured Products (Optional) --}}
        <div class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-fire text-danger me-2"></i>Produk Populer
                </h5>
                <a href="{{ route('customer.menu') }}" class="text-decoration-none text-fruit small fw-semibold">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-4">
                @php
                    $popular = \App\Models\Product::where('is_available', true)
                        ->orderBy('created_at', 'desc')
                        ->take(4)
                        ->get();
                @endphp

                @foreach ($popular as $product)
                    <div class="col-6 col-md-3">
                        <div class="card-custom h-100 overflow-hidden">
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
                            <div class="p-3">
                                <h6 class="fw-semibold mb-1 small">{{ Str::limit($product->name, 20) }}</h6>
                                <p class="text-muted small mb-2">{{ Str::limit($product->description, 30) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-success small">Rp
                                        {{ number_format($product->price, 0, ',', '.') }}</span>
                                    <button class="btn btn-sm btn-outline-fruit btn-add-cart"
                                        data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                        data-price="{{ $product->price }}">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Custom CSS for Animations --}}
    @push('styles')
        <style>
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fade-in {
                animation: fadeIn 0.6s ease-out forwards;
                opacity: 0;
            }

            .animate-fade-in:nth-child(1) {
                animation-delay: 0.1s;
            }

            .animate-fade-in:nth-child(2) {
                animation-delay: 0.2s;
            }

            .animate-fade-in:nth-child(3) {
                animation-delay: 0.3s;
            }

            .animate-fade-in:nth-child(4) {
                animation-delay: 0.4s;
            }
        </style>
    @endpush

    {{-- Scripts --}}
    @push('scripts')
        <script>
            // Simple add to cart animation
            document.querySelectorAll('.btn-add-cart').forEach(btn => {
                btn.addEventListener('click', function() {
                    const original = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-check-lg"></i>';
                    this.classList.replace('btn-outline-fruit', 'btn-fruit');

                    setTimeout(() => {
                        this.innerHTML = original;
                        this.classList.replace('btn-fruit', 'btn-outline-fruit');
                    }, 1500);
                });
            });
        </script>
    @endpush
@endsection
