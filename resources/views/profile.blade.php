@extends('layouts.app')

@section('title', 'Profil | PT Solusi Net Nusantara')

@section('description', 'Profil PT Solusi Net Nusantara, visi, misi, dan komitmen perusahaan.')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="section-tag">Profil Perusahaan</span>

                <h1 class="hero-title">
                    Mengenal<br>
                    <span>PT Solusi Net Nusantara</span>
                </h1>

                <p class="hero-desc">
                    PT Solusi Net Nusantara berfokus pada solusi jaringan,
                    konektivitas, dan teknologi informasi untuk mendukung
                    kebutuhan pelanggan.
                </p>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    <img
                        src="https://placehold.co/700x460/f1f5f9/1e40af?text=PT+Solusi+Net+Nusantara"
                        alt="Profil PT Solusi Net Nusantara"
                    >
                </div>
            </div>

        </div>
    </div>
</section>


{{-- TENTANG --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 order-lg-2">
                <div class="hero-image-wrap">
                    <img
                        src="https://placehold.co/700x460/f1f5f9/1e40af?text=Tentang+Kami"
                        alt="Tentang perusahaan"
                    >
                </div>
            </div>

            <div class="col-lg-6 order-lg-1">
                <span class="section-tag">Tentang Kami</span>
                <h2 class="section-heading">Solusi untuk kebutuhan konektivitas</h2>

                <p style="color: var(--muted);">
                    PT Solusi Net Nusantara hadir untuk mendukung kebutuhan
                    jaringan dan konektivitas melalui produk serta layanan
                    teknologi informasi.
                </p>

                <p style="color: var(--muted); margin: 0;">
                    Kami berupaya memberikan solusi yang sesuai dengan
                    kebutuhan pelanggan, serta membangun hubungan kerja yang
                    baik melalui komunikasi dan dukungan layanan.
                </p>
            </div>

        </div>
    </div>
</section>


{{-- VISI MISI --}}
<section class="section section--alt">
    <div class="container">

        <div class="section-head">
            <span class="section-tag">Arah Perusahaan</span>
            <h2 class="section-heading">Visi &amp; misi</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="feature h-100">
                    <div class="feature-icon">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h5>Visi</h5>
                    <p>
                        Menjadi perusahaan solusi jaringan dan konektivitas
                        yang dapat diandalkan serta memberikan nilai bagi
                        pelanggan.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="feature h-100">
                    <div class="feature-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h5>Misi</h5>
                    <ul style="color: var(--muted); font-size: 0.92rem; margin: 0; padding-left: 18px;">
                        <li>Menyediakan produk dan layanan sesuai kebutuhan pelanggan.</li>
                        <li>Mendukung kebutuhan jaringan dan konektivitas.</li>
                        <li>Memberikan informasi dan dukungan layanan yang baik.</li>
                        <li>Mengembangkan solusi teknologi informasi berkelanjutan.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- NILAI --}}
<section class="section">
    <div class="container">

        <div class="section-head">
            <span class="section-tag">Nilai</span>
            <h2 class="section-heading">Prinsip kami</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <h5>Kepercayaan</h5>
                    <p>Membangun hubungan yang baik dengan pelanggan.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <h5>Solusi</h5>
                    <p>Berusaha memberikan solusi sesuai kebutuhan.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h5>Pelayanan</h5>
                    <p>Mengutamakan komunikasi dan dukungan kepada pelanggan.</p>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- CTA --}}
<section class="cta-block">
    <div class="container text-center">
        <h2>Ingin mengetahui produk dan layanan kami?</h2>
        <p>Jelajahi pilihan produk dan layanan PT Solusi Net Nusantara.</p>

        <a href="{{ route('products.index') }}" class="btn-primary-custom">
            Lihat Produk
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>

@endsection