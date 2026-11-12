@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara — Solusi Jaringan & Internet')

@section('description', 'PT Solusi Net Nusantara menyediakan solusi jaringan, internet, dan layanan teknologi informasi.')

@section('content')

    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <h1 class="hero-title">
                        Konektivitas yang<br>
                        Bisa Anda Andalkan
                    </h1>

                    <p class="hero-desc">
                        PT Solusi Net Nusantara membantu memenuhi kebutuhan
                        konektivitas dan teknologi informasi dengan solusi yang
                        tepat dan terpercaya.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ route('services.index') }}" class="btn-primary-custom">
                            Lihat Layanan
                        </a>

                        <a href="{{ route('contact') }}" class="btn-outline-custom">
                            Hubungi Kami
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    @if (file_exists(public_path('images/hero.jpg')))
                        <div class="hero-image-wrap">
                            <img src="{{ asset('images/hero.jpg') }}" alt="Ilustrasi layanan PT Solusi Net Nusantara">
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>


    <section class="section">
        <div class="container">

            <div class="section-head">
                <h2 class="section-heading">Mengapa memilih kami</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature">
                        <h5>Koneksi andal</h5>
                        <p>Solusi jaringan yang dirancang untuk mendukung kebutuhan konektivitas pelanggan.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature">
                        <h5>Dukungan pelanggan</h5>
                        <p>Informasi dan bantuan terkait produk serta layanan yang tersedia.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature">
                        <h5>Solusi terintegrasi</h5>
                        <p>Mendukung kebutuhan jaringan dan teknologi informasi secara menyeluruh.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <section class="section section--alt">
        <div class="container">

            <div class="section-head">
                <h2 class="section-heading">Produk kami</h2>
            </div>

            <div class="row g-4">
                @forelse ($products as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-simple">

                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
                                    alt="{{ $product->name }}">
                            @endif

                            <div class="card-body">
                                <h3 class="card-title-sm">{{ $product->name }}</h3>

                                <p class="card-text-sm">
                                    {{ Str::limit($product->description ?? 'Informasi produk belum tersedia.', 100) }}
                                </p>

                                @if ($product->price !== null)
                                    <p class="card-price">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                @endif

                                <a href="{{ route('products.show', $product) }}"
                                    class="btn-outline-custom mt-auto align-self-start">
                                    Detail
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
                </a>
            </div>

        </div>
    </section>


    <section class="section">
        <div class="container">

            <div class="section-head">
                <h2 class="section-heading">Layanan kami</h2>
            </div>

            <div class="row g-4">
                @forelse ($services as $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-simple">

                            @if ($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top"
                                    alt="{{ $service->name }}">
                            @endif

                            <div class="card-body">
                                <h3 class="card-title-sm">{{ $service->name }}</h3>

                                @if ($service->speed > 0)
                                    <p style="margin-bottom: 8px;">
                                        {{ $service->speed }} Mbps
                                    </p>
                                @endif

                                <p class="card-text-sm">
                                    {{ Str::limit($service->description ?? 'Informasi layanan belum tersedia.', 100) }}
                                </p>

                                @if ($service->price !== null)
                                    <p class="card-price">
                                        Rp {{ number_format($service->price, 0, ',', '.') }}
                                        <small>/bln</small>
                                    </p>
                                @endif

                                @auth
                                    <a href="{{ route('subscriptions.create', $service) }}"
                                        class="btn-primary-custom mt-auto align-self-start">
                                        Pilih
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-outline-custom mt-auto align-self-start">
                                        Masuk untuk memilih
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
                </a>
            </div>

        </div>
    </section>


    <section class="cta-block">
        <div class="container text-center">
            <h2>Butuh solusi jaringan untuk kebutuhan Anda?</h2>
            <p>Hubungi kami untuk informasi produk dan layanan.</p>

            <a href="{{ route('contact') }}" class="btn-primary-custom">
                Hubungi Kami
            </a>
        </div>
    </section>

@endsection