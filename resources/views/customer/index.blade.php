@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Pesanan</h2>
            <p class="text-muted mb-0">Pantau status pesanan dan lihat detail transaksi Anda.</p>
        </div>
        <a href="{{ route('customer.menu') }}" class="btn btn-outline-fruit">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        @php
            $stats = [
                ['label' => 'Total Pesanan', 'value' => $orders->total(), 'icon' => 'bi-receipt', 'color' => 'blue'],
                [
                    'label' => 'Dalam Proses',
                    'value' => $orders->filter(fn($o) => in_array($o->status, ['pending', 'processing']))->count(),
                    'icon' => 'bi-hourglass-split',
                    'color' => 'orange',
                ],
                [
                    'label' => 'Selesai',
                    'value' => $orders->filter(fn($o) => $o->status === 'completed')->count(),
                    'icon' => 'bi-check-circle',
                    'color' => 'green',
                ],
            ];
        @endphp
        @foreach ($stats as $s)
            <div class="col-md-4">
                <div class="card-custom p-3 d-flex align-items-center gap-3">
                    <div class="icon-circle {{ $s['color'] }} flex-shrink-0">
                        <i class="{{ $s['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ $s['label'] }}</div>
                        <div class="fw-bold fs-5">{{ $s['value'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Orders Table --}}
    <div class="card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Tanggal</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <span class="fw-semibold">{{ $order->order_number }}</span>
                            </td>
                            <td>
                                <div>{{ $order->created_at->format('d M Y') }}</div>
                                <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach ($order->items->take(2) as $item)
                                        <li>• {{ $item->product->name }} <span
                                                class="text-muted">x{{ $item->quantity }}</span></li>
                                    @endforeach
                                    @if ($order->items->count() > 2)
                                        <li class="text-muted">+{{ $order->items->count() - 2 }} item lainnya</li>
                                    @endif
                                </ul>
                            </td>
                            <td class="fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <span
                                    class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                                <div class="small text-muted mt-1">{{ ucfirst($order->payment_method) }}</div>
                            </td>
                            <td>
                                <span
                                    class="badge {{ $order->status === 'completed'
                                        ? 'bg-success'
                                        : ($order->status === 'processing'
                                            ? 'bg-info text-dark'
                                            : ($order->status === 'cancelled'
                                                ? 'bg-danger'
                                                : 'bg-warning text-dark')) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('customer.orders.show', $order) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox display-1 text-muted"></i>
                                <p class="mt-3 text-muted">Belum ada pesanan.</p>
                                <a href="{{ route('customer.menu') }}" class="btn btn-fruit mt-2">
                                    <i class="bi bi-cart-plus me-1"></i> Pesan Sekarang
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($orders->hasPages())
            <div class="mt-4">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
