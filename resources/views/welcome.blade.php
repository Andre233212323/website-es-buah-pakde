@extends('layouts.app')

@section('title', 'Es Buah Pakde - Segar & Lezat')

@section('content')
    {{-- ========== HERO SECTION ========== --}}
    <section class="py-5 py-lg-7"
        style="background: linear-gradient(135deg, #FFF5F0 0%, #FFFFFF 100%); min-height: 85vh; display: flex; align-items: center;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge bg-gradient-fruit text-white px-4 py-2 rounded-pill mb-3 shadow-sm">
                        <i class="bi bi-stars me-2"></i>Segar Setiap Hari
                    </span>
                    <h1 class="display-4 fw-bold mb-3" style="color: var(--dark); line-height: 1.2;">
                        Nikmati Kesegaran<br>
                        <span class="text-primary-custom">Es Buah Tropis</span><br>
                        Pilihan Pakde
                    </h1>
                    <p class="lead text-muted mb-4" style="max-width: 520px;">
                        Dibuat dari buah segar pilihan, tanpa pengawet, dan diracik dengan resep tradisional. Pesan
                        sekarang, antar langsung ke rumahmu dalam hitungan menit!
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="{{ route('customer.menu') }}" class="btn btn-fruit btn-lg px-4 shadow-sm">
                            <i class="bi bi-cart-plus me-2"></i>Pesan Sekarang
                        </a>
                        <a href="#menu" class="btn btn-outline-fruit btn-lg px-4">
                            <i class="bi bi-grid-3x3-gap me-2"></i>Lihat Menu
                        </a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 text-muted small">
                        <div><i class="bi bi-check-circle-fill text-success me-1"></i> 100% Alami</div>
                        <div><i class="bi bi-check-circle-fill text-success me-1"></i> Gratis Ongkir*</div>
                        <div><i class="bi bi-check-circle-fill text-success me-1"></i> Rating 4.9/5</div>
                    </div>
                </div>
            </div>
    </section>

    {{-- ========== FEATURES SECTION ========== --}}
    <section id="about" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="badge bg-light text-primary-custom px-4 py-2 rounded-pill fw-semibold shadow-sm">
                    <i class="bi bi-heart-fill me-2 text-danger"></i>Kenapa Pilih Kami?
                </span>
                <h2 class="fw-bold mt-3 mb-2" style="color: var(--dark);">Kesegaran yang <span
                        class="text-primary-custom">Terjamin</span></h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Kami mengutamakan kualitas buah segar, kebersihan proses, dan kepuasan pelanggan dalam setiap pesanan.
                </p>
            </div>

            <div class="row g-4">
                @php
                    $features = [
                        [
                            'icon' => 'bi-apple',
                            'title' => '100% Buah Segar',
                            'desc' => 'Dipetik langsung dari kebun lokal setiap pagi. Tanpa buah kaleng atau pengawet.',
                            'color' => 'green',
                        ],
                        [
                            'icon' => 'bi-lightning-charge',
                            'title' => 'Pengiriman Cepat',
                            'desc' => 'Diantar dalam waktu 30 menit agar es tetap segar dan nikmat.',
                            'color' => 'orange',
                        ],
                        [
                            'icon' => 'bi-shield-check',
                            'title' => 'Sehat & Higienis',
                            'desc' => 'Diproses di dapur bersih dengan standar higienitas tinggi.',
                            'color' => 'blue',
                        ],
                        [
                            'icon' => 'bi-gift',
                            'title' => 'Promo Member',
                            'desc' => 'Dapatkan diskon spesial dan poin reward untuk setiap pemesanan.',
                            'color' => 'purple',
                        ],
                    ];
                @endphp

                @foreach ($features as $f)
                    <div class="col-md-6 col-lg-3">
                        <div class="card-custom p-4 h-100 text-center hover-scale shadow-sm">
                            <div class="icon-circle {{ $f['color'] }} mx-auto mb-3" style="width: 70px; height: 70px;">
                                <i class="{{ $f['icon'] }} fs-3"></i>
                            </div>
                            <h5 class="fw-bold mb-2" style="color: var(--dark);">{{ $f['title'] }}</h5>
                            <p class="text-muted small mb-0">{{ $f['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========== POPULAR MENU SECTION ========== --}}
    <section id="menu" class="py-5" style="background: linear-gradient(180deg, #FFFFFF 0%, #FFF5F0 100%);">
        <div class="container py-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
                <div>
                    <span class="badge bg-light text-primary-custom px-4 py-2 rounded-pill fw-semibold shadow-sm">
                        <i class="bi bi-fire me-2 text-danger"></i>Menu Favorit
                    </span>
                    <h2 class="fw-bold mt-3 mb-2" style="color: var(--dark);">Paling Banyak <span
                            class="text-primary-custom">Dipesan</span></h2>
                </div>
                <a href="{{ route('customer.menu') }}" class="btn btn-outline-fruit mt-3 mt-md-0 px-4">
                    Lihat Semua Menu <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="row g-4">
                @php
                    $popular = \App\Models\Product::where('is_available', true)->latest()->take(4)->get();
                @endphp
                @forelse($popular as $product)
                    <div class="col-6 col-lg-3">
                        <div class="card-custom h-100 overflow-hidden hover-scale shadow-sm">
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
                                <h6 class="fw-bold mb-1" style="color: var(--dark);">{{ $product->name }}</h6>
                                <p class="text-muted small mb-3"
                                    style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 40px;">
                                    {{ $product->description }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-success fs-5">Rp
                                        {{ number_format($product->price, 0, ',', '.') }}</span>
                                    <a href="{{ route('customer.menu') }}"
                                        class="btn btn-sm btn-outline-fruit rounded-pill px-3">
                                        <i class="bi bi-cart-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="icon-circle orange mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-inbox fs-2"></i>
                        </div>
                        <p class="text-muted">Menu akan segera hadir!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ========== HOW IT WORKS ========== --}}
    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="badge bg-light text-primary-custom px-4 py-2 rounded-pill fw-semibold shadow-sm">
                    <i class="bi bi-list-ol me-2"></i>Cara Pesan
                </span>
                <h2 class="fw-bold mt-3 mb-2" style="color: var(--dark);">3 Langkah <span
                        class="text-primary-custom">Mudah</span></h2>
                <p class="text-muted">Pesan es buah favoritmu hanya dalam hitungan menit</p>
            </div>

            <div class="row g-4 text-center">
                @php
                    $steps = [
                        [
                            'num' => '01',
                            'icon' => 'bi-hand-index',
                            'title' => 'Pilih Menu',
                            'desc' => 'Jelajahi katalog dan pilih es buah favoritmu.',
                        ],
                        [
                            'num' => '02',
                            'icon' => 'bi-bag-check',
                            'title' => 'Checkout & Bayar',
                            'desc' => 'Isi alamat, pilih metode bayar, dan konfirmasi pesanan.',
                        ],
                        [
                            'num' => '03',
                            'icon' => 'bi-truck',
                            'title' => 'Diantar Segar',
                            'desc' => 'Tunggu di rumah, pesanan akan datang dalam 30 menit.',
                        ],
                    ];
                @endphp

                @foreach ($steps as $s)
                    <div class="col-lg-4">
                        <div class="card-custom p-4 shadow-sm h-100">
                            <div class="icon-circle orange mx-auto mb-3"
                                style="width: 90px; height: 90px; font-size: 2.5rem;">
                                <i class="{{ $s['icon'] }}"></i>
                            </div>
                            <div class="badge bg-white text-primary-custom border rounded-pill px-3 py-1 mb-3 shadow-sm">
                                Langkah {{ $s['num'] }}
                            </div>
                            <h5 class="fw-bold mb-2" style="color: var(--dark);">{{ $s['title'] }}</h5>
                            <p class="text-muted small mb-0">{{ $s['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========== CTA SECTION ========== --}}
    <section class="py-5">
        <div class="container py-5">
            <div class="hero-box text-center p-5" style="border-radius: 24px;">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="icon-circle orange mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-gift-fill fs-2"></i>
                        </div>
                        <h2 class="fw-bold mb-3">Siap Menikmati Kesegaran?</h2>
                        <p class="lead mb-4 opacity-75">Daftar sekarang dan dapatkan diskon 10% untuk pesanan pertamamu!
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('register') }}"
                                class="btn btn-light btn-lg px-5 py-3 fw-semibold text-primary-custom shadow-sm">
                                <i class="bi bi-person-plus me-2"></i>Daftar Gratis
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            @keyframes float {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-15px);
                }
            }

            .hover-scale {
                transition: all 0.3s ease;
            }

            .hover-scale:hover {
                transform: translateY(-8px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
            }

            @media (max-width: 991px) {
                .display-4 {
                    font-size: 2.5rem;
                }
            }

            @media (max-width: 768px) {
                .display-4 {
                    font-size: 2rem;
                }

                .hero-box {
                    padding: 2rem !important;
                }
            }
        </style>
    @endpush
@endsection
