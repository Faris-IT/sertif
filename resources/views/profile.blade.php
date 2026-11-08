@extends('layouts.app')

@section('title', 'Profil | PT Solusi Net Nusantara')

@section('description', 'Profil PT Solusi Net Nusantara, visi, misi, dan komitmen perusahaan.')

@section('content')

    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-8">
                    <h1 class="hero-title">
                        Mengenal<br>
                        PT Solusi Net Nusantara
                    </h1>

                    <p class="hero-desc">
                        PT Solusi Net Nusantara berfokus pada solusi jaringan,
                        konektivitas, dan teknologi informasi untuk mendukung
                        kebutuhan pelanggan.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <section class="section">
        <div class="container">

            <div class="row g-5">
                <div class="col-lg-6">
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

                <div class="col-lg-6">
                    <div class="feature h-100">
                        <div class="mb-4">
                            <h5>Visi</h5>
                            <p>
                                Menjadi perusahaan solusi jaringan dan konektivitas
                                yang dapat diandalkan serta memberikan nilai bagi
                                pelanggan.
                            </p>
                        </div>

                        <hr style="border-color: var(--line);">

                        <div>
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

        </div>
    </section>


    <section class="cta-block">
        <div class="container text-center">
            <h2>Ingin mengetahui produk dan layanan kami?</h2>
            <p>Jelajahi pilihan produk dan layanan PT Solusi Net Nusantara.</p>

            <a href="{{ route('products.index') }}" class="btn-primary-custom">
                Lihat Produk
            </a>
        </div>
    </section>

@endsection