@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@section('content')
    <div class="container py-5">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-cart-check text-primary me-2"></i>Kelola Pesanan</h2>
                <p class="text-muted mb-0">Kelola semua pesanan pelanggan</p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="row g-3 mb-4">
            @php
                $orderStats = [
                    [
                        'label' => 'Total Pesanan',
                        'value' => \App\Models\Order::count(),
                        'icon' => 'bi-receipt',
                        'color' => 'primary',
                    ],
                    [
                        'label' => 'Pending',
                        'value' => \App\Models\Order::where('status', 'pending')->count(),
                        'icon' => 'bi-clock',
                        'color' => 'warning',
                    ],
                    [
                        'label' => 'Diproses',
                        'value' => \App\Models\Order::where('status', 'processing')->count(),
                        'icon' => 'bi-gear',
                        'color' => 'info',
                    ],
                    [
                        'label' => 'Selesai',
                        'value' => \App\Models\Order::where('status', 'completed')->count(),
                        'icon' => 'bi-check-circle',
                        'color' => 'success',
                    ],
                    [
                        'label' => 'Dibatalkan',
                        'value' => \App\Models\Order::where('status', 'cancelled')->count(),
                        'icon' => 'bi-x-circle',
                        'color' => 'danger',
                    ],
                ];
            @endphp
            @foreach ($orderStats as $stat)
                <div class="col-6 col-md">
                    <div class="card-custom p-3 text-center shadow-sm">
                        <div class="icon-circle {{ $stat['color'] }} mx-auto mb-2" style="width: 44px; height: 44px;">
                            <i class="{{ $stat['icon'] }} fs-6"></i>
                        </div>
                        <div class="fw-bold fs-5">{{ $stat['value'] }}</div>
                        <small class="text-muted">{{ $stat['label'] }}</small>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Filter --}}
        <div class="card-custom p-3 mb-4 shadow-sm">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari no. order atau nama..."
                            value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-5 d-flex gap-2">
                    <button type="submit" class="btn btn-fruit flex-grow-1"><i class="bi bi-funnel me-1"></i>
                        Filter</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary"><i
                            class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>

        {{-- Orders Table --}}
        <div class="card-custom shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No. Order</th>
                            <th>Pelanggan</th>
                            <th>Metode Bayar</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Pembayaran</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="ps-4 fw-semibold small">{{ $order->order_number }}</td>
                                <td>
                                    <div class="fw-semibold small">{{ $order->user->name ?? '-' }}</div>
                                    <small class="text-muted">{{ $order->user->email ?? '' }}</small>
                                </td>
                                <td><span
                                        class="badge bg-light text-dark small">{{ ucfirst($order->payment_method) }}</span>
                                </td>
                                <td class="text-end fw-bold text-success">Rp
                                    {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <select class="form-select form-select-sm w-auto"
                                        onchange="updateStatus({{ $order->id }}, this.value)">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                            Processing</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed
                                        </option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                        </option>
                                    </select>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }} small">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>
                                <td class="text-center small">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox display-4 d-block mb-2 opacity-50"></i>
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($orders->hasPages())
                <div class="p-3 border-top">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function updateStatus(orderId, status) {
            if (!confirm('Ubah status pesanan menjadi ' + status + '?')) return;

            fetch('/admin/orders/' + orderId + '/status', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        status: status
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Status berhasil diubah!');
                        location.reload();
                    } else {
                        alert('❌ Gagal mengubah status.');
                    }
                })
                .catch(err => {
                    alert('❌ Terjadi kesalahan.');
                });
        }
    </script>
@endsection
