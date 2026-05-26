@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-5">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard Admin</h2>
            <p class="text-muted mb-0">Selamat datang kembali, {{ auth()->user()->name }}! 👋</p>
        </div>
        <span class="badge bg-primary px-3 py-2 rounded-pill">{{ date('d F Y') }}</span>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-5">
        @php
            $stats = [
                ['label' => 'Total Produk', 'value' => \App\Models\Product::count(), 'icon' => 'bi-box-seam', 'color' => 'primary', 'route' => route('admin.products.index')],
                ['label' => 'Pesanan Baru', 'value' => \App\Models\Order::whereDate('created_at', today())->count(), 'icon' => 'bi-cart-check', 'color' => 'success', 'route' => route('admin.orders.index')],
                ['label' => 'Total Pesanan', 'value' => \App\Models\Order::count(), 'icon' => 'bi-receipt', 'color' => 'warning', 'route' => route('admin.orders.index')],
                ['label' => 'Total Customer', 'value' => \App\Models\User::where('role', 'customer')->count(), 'icon' => 'bi-people', 'color' => 'info', 'route' => '#'],
                ['label' => 'Pendapatan Hari Ini', 'value' => 'Rp ' . number_format(\App\Models\Order::whereDate('created_at', today())->sum('total_amount'), 0, ',', '.'), 'icon' => 'bi-cash-coin', 'color' => 'danger', 'route' => route('admin.reports.index')],
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-md-6 col-lg">
            <div class="card-custom p-4 h-100 hover-scale shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-circle {{ $stat['color'] }}" style="width: 52px; height: 52px;">
                        <i class="{{ $stat['icon'] }} fs-5"></i>
                    </div>
                    <span class="badge bg-light text-dark small">{{ date('d M') }}</span>
                </div>
                <h3 class="fw-bold mb-1">{{ $stat['value'] }}</h3>
                <p class="text-muted small mb-0">{{ $stat['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- Pesanan Terbaru --}}
        <div class="col-lg-8">
            <div class="card-custom p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Pesanan Terbaru</h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua →</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>No. Order</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Order::with('user')->latest()->take(5)->get() as $order)
                            <tr>
                                <td class="fw-semibold small">{{ $order->order_number }}</td>
                                <td>{{ $order->user->name ?? '-' }}</td>
                                <td class="fw-bold text-success">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ 
                                        $order->status === 'completed' ? 'bg-success' : 
                                        ($order->status === 'processing' ? 'bg-info text-dark' : 
                                        ($order->status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark')) 
                                    }} small">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada pesanan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Produk Terlaris --}}
        <div class="col-lg-4">
            <div class="card-custom p-4 shadow-sm h-100">
                <h5 class="fw-bold mb-4"><i class="bi bi-fire text-danger me-2"></i>Produk Terlaris</h5>
                @php
                    $topProducts = \App\Models\OrderItem::with('product')
                        ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
                        ->groupBy('product_id')
                        ->orderByDesc('total_sold')
                        ->take(5)
                        ->get();
                @endphp
                @forelse($topProducts as $idx => $item)
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <div class="icon-circle primary" style="width: 40px; height: 40px; font-weight: bold;">{{ $idx + 1 }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $item->product->name ?? 'Produk Dihapus' }}</div>
                        <small class="text-muted">{{ $item->total_sold }} terjual</small>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-4">Belum ada data penjualan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .hover-scale { transition: all 0.3s ease; }
    .hover-scale:hover { transform: translateY(-5px); }
</style>
@endpush
@endsection