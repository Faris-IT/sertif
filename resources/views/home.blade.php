@extends('layouts.app')

@section('title', 'Home | PT Solusi Net Nusantara')

@section('description', 'PT Solusi Net Nusantara menyediakan solusi jaringan, internet, dan layanan teknologi informasi.')

@section('content')

{{-- HERO SECTION --}}
<section class="py-5" style="background: linear-gradient(135deg, #eef7ff, #ffffff);">
    <div class="container">
        <div class="row align-items-center py-lg-5">

            <div class="col-lg-6">
                <span class="badge rounded-pill text-bg-primary mb-3 px-3 py-2">
                    Solusi Jaringan dan Internet
                </span>

                <h1 class="display-5 fw-bold mb-4" style="color: #10243a;">
                    Konektivitas Lebih Baik untuk
                    <span style="color: #0759a5;">Masa Depan Anda</span>
                </h1>

                <p class="lead text-secondary mb-4">
                    PT Solusi Net Nusantara hadir untuk membantu memenuhi
                    kebutuhan konektivitas dan teknologi informasi dengan
                    solusi yang tepat dan terpercaya.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#produk" class="btn-primary-custom">
                        Lihat Produk
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>

                    <a href="#contact" class="btn btn-outline-primary px-4 py-3">
                        Hubungi Kami
                    </a>
                </div>
            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="text-center">
                    <img
                        src="https://placehold.co/700x450/e5f2ff/0759a5?text=Solusi+Net+Nusantara"
                        class="img-fluid rounded-4 shadow"
                        alt="Ilustrasi layanan jaringan PT Solusi Net Nusantara"
                    >
                </div>
            </div>

        </div>
    </div>
</section>


{{-- KEUNGGULAN SECTION --}}
<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Mengapa Memilih Kami?</h2>
            <p class="section-subtitle mt-3">
                Kami berkomitmen menghadirkan solusi konektivitas yang
                mendukung kebutuhan pelanggan.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center">
                    <div class="mb-3">
                        <i class="fa-solid fa-bolt fa-3x" style="color: #0759a5;"></i>
                    </div>

                    <h5 class="fw-bold">Koneksi Andal</h5>
                    <p class="text-secondary mb-0">
                        Solusi jaringan yang dirancang untuk mendukung
                        kebutuhan konektivitas pelanggan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center">
                    <div class="mb-3">
                        <i class="fa-solid fa-headset fa-3x" style="color: #0759a5;"></i>
                    </div>

                    <h5 class="fw-bold">Dukungan Pelanggan</h5>
                    <p class="text-secondary mb-0">
                        Memberikan informasi dan bantuan terkait produk
                        serta layanan yang tersedia.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center">
                    <div class="mb-3">
                        <i class="fa-solid fa-network-wired fa-3x" style="color: #0759a5;"></i>
                    </div>

                    <h5 class="fw-bold">Solusi Terintegrasi</h5>
                    <p class="text-secondary mb-0">
                        Mendukung kebutuhan jaringan dan teknologi
                        informasi untuk berbagai kebutuhan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- PROFILE PREVIEW --}}
<section id="profile" class="section-padding" style="background-color: #f4f8fc;">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <img
                    src="https://placehold.co/700x450/e5f2ff/0759a5?text=Tentang+Perusahaan"
                    class="img-fluid rounded-4 shadow-sm"
                    alt="Tentang PT Solusi Net Nusantara"
                >
            </div>

            <div class="col-lg-6">
                <span class="text-primary fw-bold">TENTANG KAMI</span>

                <h2 class="section-title mt-2 mb-4">
                    Mengenal PT Solusi Net Nusantara
                </h2>

                <p class="text-secondary">
                    PT Solusi Net Nusantara merupakan perusahaan yang
                    berfokus pada solusi jaringan dan konektivitas.
                    Kami berupaya mendukung kebutuhan pelanggan melalui
                    layanan dan solusi teknologi informasi.
                </p>

                <a href="#contact" class="btn-primary-custom mt-3">
                    Hubungi Kami
                </a>
            </div>

        </div>
    </div>
</section>


{{-- PRODUK PREVIEW --}}
<section id="produk" class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Produk Kami</h2>
            <p class="section-subtitle mt-3">
                Temukan produk yang dapat mendukung kebutuhan konektivitas Anda.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($products as $product)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                                style="height: 220px; object-fit: cover;"
                            >
                        @else
                            <img
                                src="https://placehold.co/600x350/e5f2ff/0759a5?text=Produk"
                                class="card-img-top"
                                alt="Gambar produk belum tersedia"
                                style="height: 220px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">
                                {{ $product->name }}
                            </h5>

                            <p class="card-text text-secondary">
                                {{ Str::limit($product->description, 120) }}
                            </p>

                            @if ($product->price !== null)
                                <p class="fw-bold text-primary">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            @endif

                            <a
                                href="{{ route('products.show', $product) }}"
                                class="btn btn-outline-primary mt-auto"
                            >
                                Detail Produk
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light text-center">
                        Produk belum tersedia.
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</section>

{{-- LAYANAN PREVIEW --}}
<section id="layanan" class="section-padding" style="background-color: #f4f8fc;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Layanan Kami</h2>
            <p class="section-subtitle mt-3">
                Pilihan layanan untuk mendukung kebutuhan jaringan dan teknologi.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($services as $service)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">

                        @if ($service->image)
                            <img
                                src="{{ asset('storage/' . $service->image) }}"
                                class="card-img-top"
                                alt="{{ $service->name }}"
                                style="height: 220px; object-fit: cover;"
                            >
                        @else
                            <img
                                src="https://placehold.co/600x350/e5f2ff/0759a5?text=Layanan"
                                class="card-img-top"
                                alt="Gambar layanan belum tersedia"
                                style="height: 220px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">
                                {{ $service->name }}
                            </h5>

                            <p class="card-text text-secondary">
                                {{ Str::limit($service->description, 120) }}
                            </p>

                            @if ($service->price !== null)
                                <p class="fw-bold text-primary">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </p>
                            @endif

                            @auth
                                <a href="{{ route('subscriptions.create', $service) }}"
                                class="btn btn-outline-primary mt-auto">
                                    Pilih Layanan
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                class="btn btn-outline-primary mt-auto">
                                    Login untuk Memilih
                                </a>
                            @endauth
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light text-center">
                        Layanan belum tersedia.
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</section>

{{-- ARTIKEL PREVIEW --}}
<section id="artikel" class="section-padding" style="background-color: #f4f8fc;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Artikel dan Informasi</h2>
            <p class="section-subtitle mt-3">
                Informasi dan wawasan seputar jaringan serta teknologi.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <i class="fa-regular fa-newspaper fa-3x text-primary mb-3"></i>

                        <h5 class="fw-bold">Informasi Terbaru</h5>

                        <p class="text-secondary mb-0">
                            Artikel terbaru akan ditampilkan di bagian ini
                            setelah konten dihubungkan dengan database.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- GALERI PREVIEW --}}
<section id="galeri" class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Galeri Kegiatan</h2>
            <p class="section-subtitle mt-3">
                Dokumentasi kegiatan dan layanan PT Solusi Net Nusantara.
            </p>
        </div>

        <div class="row g-3">

            <div class="col-md-4">
                <img
                    src="https://placehold.co/600x400/e5f2ff/0759a5?text=Galeri+1"
                    class="img-fluid rounded-3 w-100"
                    alt="Galeri kegiatan 1"
                >
            </div>

            <div class="col-md-4">
                <img
                    src="https://placehold.co/600x400/e5f2ff/0759a5?text=Galeri+2"
                    class="img-fluid rounded-3 w-100"
                    alt="Galeri kegiatan 2"
                >
            </div>

            <div class="col-md-4">
                <img
                    src="https://placehold.co/600x400/e5f2ff/0759a5?text=Galeri+3"
                    class="img-fluid rounded-3 w-100"
                    alt="Galeri kegiatan 3"
                >
            </div>

        </div>

    </div>
</section>


{{-- CALL TO ACTION --}}
<section class="py-5 text-white" style="background-color: #0759a5;">
    <div class="container text-center py-3">

        <h2 class="fw-bold mb-3">
            Butuh Solusi Jaringan untuk Kebutuhan Anda?
        </h2>

        <p class="mb-4">
            Hubungi PT Solusi Net Nusantara untuk mendapatkan informasi
            mengenai produk dan layanan kami.
        </p>

        <a href="#contact" class="btn btn-light px-4 py-3 fw-bold">
            Hubungi Kami
            <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>

    </div>
</section>

@endsection