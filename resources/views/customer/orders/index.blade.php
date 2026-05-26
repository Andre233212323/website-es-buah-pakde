@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4"><i class="bi bi-bag-check me-2"></i>Riwayat Pesanan Saya</h2>

        <div class="row g-4">
            @forelse($orders as $order)
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ $order->order_number }}</strong>
                                <span
                                    class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <p class="mb-1">Total: <strong>Rp
                                    {{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>
                            <p class="mb-3 text-muted small">{{ $order->created_at->format('d M Y') }}</p>
                            <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <p class="mt-3">Belum ada pesanan.</p>
                    <a href="{{ route('customer.menu') }}" class="btn btn-fruit">Mulai Belanja</a>
                </div>
            @endforelse
        </div>

        @if ($orders->hasPages())
            <div class="mt-4">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
