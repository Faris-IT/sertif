@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara — Solusi Jaringan & Internet')

@section('description', 'PT Solusi Net Nusantara menyediakan solusi jaringan, internet, dan layanan teknologi informasi.')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="hero-badge">
                    <i class="fa-solid fa-circle"></i>
                    Solusi Jaringan &amp; Internet
                </span>

                <h1 class="hero-title">
                    Konektivitas yang<br>
                    <span>Bisa Anda Andalkan</span>
                </h1>

                <p class="hero-desc">
                    PT Solusi Net Nusantara membantu memenuhi kebutuhan
                    konektivitas dan teknologi informasi dengan solusi yang
                    tepat, terpercaya, dan sesuai kebutuhan.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('services.index') }}" class="btn-primary-custom">
                        Lihat Layanan
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <a href="{{ route('contact') }}" class="btn-outline-custom">
                        Hubungi Kami
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    <img
                        src="https://placehold.co/700x460/f1f5f9/1e40af?text=Solusi+Net+Nusantara"
                        alt="Ilustrasi layanan jaringan PT Solusi Net Nusantara"
                    >
                </div>
            </div>

        </div>
    </div>
</section>


{{-- KEUNGGULAN --}}
<section class="section">
    <div class="container">

        <div class="section-head">
            <span class="section-tag">Keunggulan</span>
            <h2 class="section-heading">Mengapa memilih kami</h2>
            <p class="section-desc">
                Kami berkomitmen menghadirkan solusi konektivitas yang
                mendukung kebutuhan pelanggan.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h5>Koneksi andal</h5>
                    <p>Solusi jaringan yang dirancang untuk mendukung kebutuhan konektivitas pelanggan.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h5>Dukungan pelanggan</h5>
                    <p>Informasi dan bantuan terkait produk serta layanan yang tersedia.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>
                    <h5>Solusi terintegrasi</h5>
                    <p>Mendukung kebutuhan jaringan dan teknologi informasi secara menyeluruh.</p>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- PRODUK --}}
<section class="section section--alt">
    <div class="container">

        <div class="section-head">
            <span class="section-tag">Katalog</span>
            <h2 class="section-heading">Produk kami</h2>
            <p class="section-desc">
                Temukan produk yang dapat mendukung kebutuhan konektivitas Anda.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card-simple">

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                            >
                        @else
                            <img
                                src="https://placehold.co/600x400/f1f5f9/1e40af?text=Produk"
                                class="card-img-top"
                                alt="Gambar produk"
                            >
                        @endif

                        <div class="card-body">
                            <h3 class="card-title-sm">{{ $product->name }}</h3>

                            <p class="card-text-sm">
                                {{ Str::limit($product->description ?? 'Informasi produk belum tersedia.', 110) }}
                            </p>

                            @if ($product->price !== null)
                                <p class="card-price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            @endif

                            <a
                                href="{{ route('products.show', $product) }}"
                                class="btn-outline-custom mt-auto align-self-start"
                            >
                                Detail produk
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center" style="color: var(--muted);">
                    Produk belum tersedia.
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn-outline-custom">
                Lihat semua produk
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>
</section>


{{-- LAYANAN --}}
<section class="section">
    <div class="container">

        <div class="section-head">
            <span class="section-tag">Katalog</span>
            <h2 class="section-heading">Layanan kami</h2>
            <p class="section-desc">
                Pilihan layanan untuk mendukung kebutuhan jaringan dan teknologi.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="card-simple">

                        @if ($service->image)
                            <img
                                src="{{ asset('storage/' . $service->image) }}"
                                class="card-img-top"
                                alt="{{ $service->name }}"
                            >
                        @else
                            <img
                                src="https://placehold.co/600x400/f1f5f9/1e40af?text=Layanan"
                                class="card-img-top"
                                alt="Gambar layanan"
                            >
                        @endif

                        <div class="card-body">
                            <h3 class="card-title-sm">{{ $service->name }}</h3>

                            <p class="card-text-sm">
                                {{ Str::limit($service->description ?? 'Informasi layanan belum tersedia.', 110) }}
                            </p>

                            @if ($service->price !== null)
                                <p class="card-price">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                    <small>/bln</small>
                                </p>
                            @endif

                            @auth
                                <a
                                    href="{{ route('subscriptions.create', $service) }}"
                                    class="btn-primary-custom mt-auto align-self-start"
                                >
                                    Pilih layanan
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="btn-outline-custom mt-auto align-self-start"
                                >
                                    Login untuk memilih
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center" style="color: var(--muted);">
                    Layanan belum tersedia.
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('services.index') }}" class="btn-outline-custom">
                Lihat semua layanan
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>
</section>


{{-- TENTANG --}}
<section class="section section--alt">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    <img
                        src="https://placehold.co/700x460/f1f5f9/1e40af?text=Tentang+Perusahaan"
                        alt="Tentang PT Solusi Net Nusantara"
                    >
                </div>
            </div>

            <div class="col-lg-6">
                <span class="section-tag">Tentang Kami</span>

                <h2 class="section-heading">
                    Mengenal PT Solusi Net Nusantara
                </h2>

                <p style="color: var(--muted); margin-bottom: 20px;">
                    PT Solusi Net Nusantara berfokus pada solusi jaringan dan
                    konektivitas. Kami berupaya mendukung kebutuhan pelanggan
                    melalui layanan dan solusi teknologi informasi yang tepat.
                </p>

                <a href="{{ route('profile') }}" class="btn-outline-custom">
                    Selengkapnya
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>


{{-- CTA --}}
<section class="cta-block">
    <div class="container text-center">
        <h2>Butuh solusi jaringan untuk kebutuhan Anda?</h2>
        <p>Hubungi kami untuk informasi produk dan layanan.</p>

        <a href="{{ route('contact') }}" class="btn-primary-custom">
            Hubungi Kami
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>

@endsection