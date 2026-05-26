@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
    <div class="container py-5">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="fw-bold mb-1">
                    <i class="bi bi-receipt text-primary me-2"></i>Detail Pesanan
                </h2>
                <p class="text-muted mb-0">
                    {{ $order->order_number }} &bull; {{ $order->created_at->format('d M Y, H:i') }}
                </p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        {{-- Alert Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            {{-- ========================================== --}}
            {{-- KOLOM KIRI: STATUS & ITEM PESANAN          --}}
            {{-- ========================================== --}}
            <div class="col-lg-8">

                {{-- Update Status Card --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-pencil-square me-2"></i>Update Status Pesanan
                        </h5>
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST"
                            class="d-flex gap-2 align-items-end flex-wrap">
                            @csrf @method('PATCH')
                            <div class="flex-grow-1" style="min-width: 200px;">
                                <label class="form-label small text-muted mb-1">Pilih Status Baru</label>
                                <select name="status" class="form-select">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Pending
                                    </option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🔄
                                        Processing</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅
                                        Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌
                                        Cancelled</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary px-4 mt-4">
                                <i class="bi bi-check-lg me-1"></i> Update
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Items Table --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-box-seam me-2"></i>Item Pesanan</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($order->items as $item)
                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $item->product->name ?? 'Produk Terhapus' }}
                                            </td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td class="text-end fw-bold">Rp
                                                {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Tidak ada item.</td>
                                        </tr>
                                    @endforelse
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
            </div>

            {{-- ========================================== --}}
            {{-- KOLOM KANAN: INFO CUSTOMER & PEMBAYARAN    --}}
            {{-- ========================================== --}}
            <div class="col-lg-4">

                {{-- Customer Info --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-person-lines-fill me-2"></i>Info Pelanggan</h5>
                        <p class="mb-1"><strong>Nama:</strong> {{ $order->user->name ?? '-' }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>
                        <p class="mb-1"><strong>Telepon:</strong> {{ $order->phone }}</p>
                        <p class="mb-0"><strong>Alamat:</strong> {{ $order->shipping_address }}</p>

                        @if ($order->notes)
                            <div class="mt-3 p-2 bg-light rounded small">
                                <strong>Catatan:</strong> {{ $order->notes }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Payment Info --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-credit-card-2-front me-2"></i>Pembayaran</h5>

                        <div class="mb-2">
                            <span class="text-muted small d-block">Metode:</span>
                            <div class="fw-bold">{{ ucfirst($order->payment_method) }}</div>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted small d-block">Status Bayar:</span>
                            <span
                                class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }} fs-6 px-3 py-2">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>

                        <hr class="my-3">

                        {{-- ========================================== --}}
                        {{-- BAGIAN BUKTI PEMBAYARAN (INTI PERBAIKAN)   --}}
                        {{-- ========================================== --}}
                        <h6 class="fw-semibold mb-2"><i class="bi bi-image me-1"></i>Bukti Pembayaran</h6>

                        @if ($order->payment_proof)
                            @php
                                // Generate URL untuk file yang tersimpan di storage
                                $proofUrl = asset('storage/' . $order->payment_proof);
                                // Cek ekstensi file untuk menentukan tampilan
                                $ext = strtolower(pathinfo($order->payment_proof, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp

                            @if ($isImage)
                                {{-- Jika Gambar: Tampilkan Preview --}}
                                <img src="{{ $proofUrl }}" class="img-fluid rounded border shadow-sm mb-2"
                                    style="max-height: 250px; width: 100%; object-fit: contain; background: #f8f9fa;"
                                    alt="Bukti Pembayaran"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                                <div class="alert alert-warning small text-center py-2 d-none"
                                    style="display:none !important;">
                                    <i class="bi bi-exclamation-triangle me-1"></i> Gagal memuat gambar
                                </div>

                                <a href="{{ $proofUrl }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="bi bi-zoom-in me-1"></i> Lihat Gambar Asli
                                </a>
                            @else
                                {{-- Jika PDF/File Lain: Tampilkan Ikon Download --}}
                                <div class="text-center p-4 bg-light rounded-3 border mb-2">
                                    <i class="bi bi-file-earmark-pdf display-4 text-danger"></i>
                                    <p class="mt-2 mb-0 small text-muted">Dokumen PDF</p>
                                </div>
                                <a href="{{ $proofUrl }}" target="_blank" class="btn btn-outline-danger btn-sm w-100">
                                    <i class="bi bi-download me-1"></i> Download Bukti
                                </a>
                            @endif
                        @else
                            {{-- Jika Tidak Ada Bukti --}}
                            <div class="alert alert-secondary text-center mb-0 py-3">
                                <i class="bi bi-image-slash display-6 d-block mb-2 opacity-50"></i>
                                <span class="small">Belum ada bukti diunggah.</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Quick Action WhatsApp --}}
                <div class="d-grid">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->phone) }}?text=Halo%20{{ urlencode($order->user->name) }},%20mengenai%20order%20{{ $order->order_number }}..."
                        target="_blank" class="btn btn-outline-success">
                        <i class="bi bi-whatsapp me-2"></i> Chat via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
