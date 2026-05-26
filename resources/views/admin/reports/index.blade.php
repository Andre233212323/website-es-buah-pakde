@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
    <div class="container py-5">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Laporan Penjualan</h2>
                <p class="text-muted mb-0">Analisis pendapatan dan kinerja penjualan</p>
            </div>
        </div>

        {{-- Filter Periode --}}
        <div class="card-custom p-3 mb-4 shadow-sm">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted fw-semibold">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control"
                        value="{{ request('start_date', date('Y-m-01')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted fw-semibold">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control"
                        value="{{ request('end_date', date('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-fruit w-100"><i class="bi bi-search me-1"></i> Tampilkan</button>
                </div>
            </form>
        </div>

        {{-- Summary Cards --}}
        @php
            $startDate = request('start_date', date('Y-m-01'));
            $endDate = request('end_date', date('Y-m-d'));
            $periodOrders = \App\Models\Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
            $totalRevenue = $periodOrders->sum('total_amount');
            $totalOrders = $periodOrders->count();
            $completedOrders = (clone $periodOrders)->where('status', 'completed')->count();
            $avgOrder = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        @endphp

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="card-custom p-4 shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="icon-circle success" style="width: 48px; height: 48px;">
                            <i class="bi bi-cash-stack fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Total Pendapatan</small>
                            <h4 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-custom p-4 shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="icon-circle primary" style="width: 48px; height: 48px;">
                            <i class="bi bi-receipt fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Total Pesanan</small>
                            <h4 class="fw-bold mb-0">{{ $totalOrders }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-custom p-4 shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="icon-circle warning" style="width: 48px; height: 48px;">
                            <i class="bi bi-check-circle fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Pesanan Selesai</small>
                            <h4 class="fw-bold mb-0">{{ $completedOrders }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-custom p-4 shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="icon-circle info" style="width: 48px; height: 48px;">
                            <i class="bi bi-calculator fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Rata-rata Order</small>
                            <h4 class="fw-bold mb-0">Rp {{ number_format($avgOrder, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Tabel Detail Pesanan --}}
            <div class="col-lg-8">
                <div class="card-custom shadow-sm">
                    <div class="p-4 border-bottom">
                        <h5 class="fw-bold mb-0"><i class="bi bi-table text-primary me-2"></i>Detail Pesanan</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">No. Order</th>
                                    <th>Pelanggan</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(\App\Models\Order::with('user')
                                    ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                                    ->latest()
                                    ->take(20)
                                    ->get() as $order)
                                    <tr>
                                        <td class="ps-4 fw-semibold small">{{ $order->order_number }}</td>
                                        <td>{{ $order->user->name ?? '-' }}</td>
                                        <td class="text-center small">{{ $order->created_at->format('d M Y') }}</td>
                                        <td class="text-end fw-bold text-success">Rp
                                            {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <span
                                                class="badge {{ $order->status === 'completed'
                                                    ? 'bg-success'
                                                    : ($order->status === 'processing'
                                                        ? 'bg-info text-dark'
                                                        : ($order->status === 'cancelled'
                                                            ? 'bg-danger'
                                                            : 'bg-warning text-dark')) }} small">{{ ucfirst($order->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data pesanan pada
                                            periode ini.</td>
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
                    <h5 class="fw-bold mb-4"><i class="bi bi-trophy text-warning me-2"></i>Produk Terlaris</h5>
                    @php
                        $topProducts = \App\Models\OrderItem::with('product')
                            ->whereHas(
                                'order',
                                fn($q) => $q->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']),
                            )
                            ->select(
                                'product_id',
                                DB::raw('SUM(quantity) as total_sold'),
                                DB::raw('SUM(quantity * price) as total_revenue'),
                            )
                            ->groupBy('product_id')
                            ->orderByDesc('total_sold')
                            ->take(5)
                            ->get();
                    @endphp
                    @forelse($topProducts as $idx => $item)
                        <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                            <div class="icon-circle primary"
                                style="width: 36px; height: 36px; font-weight: bold; font-size: 0.85rem;">
                                {{ $idx + 1 }}</div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $item->product->name ?? 'Produk Dihapus' }}</div>
                                <small class="text-muted">{{ $item->total_sold }} terjual • Rp
                                    {{ number_format($item->total_revenue, 0, ',', '.') }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">Belum ada data penjualan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
