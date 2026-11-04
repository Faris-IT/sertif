@extends('layouts.app')

@section('title', 'Profile | PT Solusi Net Nusantara')

@section('description', 'Profil PT Solusi Net Nusantara, visi, misi, dan komitmen perusahaan.')

@section('content')

{{-- HERO PROFILE --}}
<section class="py-5" style="background: linear-gradient(135deg, #eef7ff, #ffffff);">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="badge rounded-pill text-bg-primary px-3 py-2 mb-3">
                    Profil Perusahaan
                </span>

                <h1 class="display-5 fw-bold mb-4" style="color: #10243a;">
                    Mengenal
                    <span style="color: #0759a5;">
                        PT Solusi Net Nusantara
                    </span>
                </h1>

                <p class="lead text-secondary">
                    PT Solusi Net Nusantara berfokus pada solusi jaringan,
                    konektivitas, dan teknologi informasi untuk mendukung
                    kebutuhan pelanggan.
                </p>
            </div>

            <div class="col-lg-6">
                <img
                    src="https://placehold.co/700x450/e5f2ff/0759a5?text=PT+Solusi+Net+Nusantara"
                    class="img-fluid rounded-4 shadow"
                    alt="Profil PT Solusi Net Nusantara"
                >
            </div>

        </div>
    </div>
</section>


{{-- TENTANG PERUSAHAAN --}}
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-5">
                <img
                    src="https://placehold.co/650x450/e5f2ff/0759a5?text=Tentang+Kami"
                    class="img-fluid rounded-4 shadow-sm"
                    alt="Tentang perusahaan"
                >
            </div>

            <div class="col-lg-7">
                <span class="text-primary fw-bold">TENTANG KAMI</span>

                <h2 class="section-title mt-2 mb-4">
                    Solusi untuk Kebutuhan Konektivitas
                </h2>

                <p class="text-secondary">
                    PT Solusi Net Nusantara hadir untuk mendukung kebutuhan
                    jaringan dan konektivitas melalui produk serta layanan
                    teknologi informasi.
                </p>

                <p class="text-secondary">
                    Kami berupaya memberikan solusi yang sesuai dengan
                    kebutuhan pelanggan, serta membangun hubungan kerja
                    yang baik melalui komunikasi dan dukungan layanan.
                </p>
            </div>

        </div>
    </div>
</section>


{{-- VISI DAN MISI --}}
<section class="section-padding" style="background-color: #f4f8fc;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Visi dan Misi</h2>
            <p class="section-subtitle mt-3">
                Arah dan komitmen perusahaan dalam memberikan solusi
                kepada pelanggan.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="mb-3">
                        <i class="fa-solid fa-eye fa-2x text-primary"></i>
                    </div>

                    <h4 class="fw-bold">Visi</h4>

                    <p class="text-secondary mb-0">
                        Menjadi perusahaan solusi jaringan dan konektivitas
                        yang dapat diandalkan serta memberikan nilai bagi
                        pelanggan.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="mb-3">
                        <i class="fa-solid fa-bullseye fa-2x text-primary"></i>
                    </div>

                    <h4 class="fw-bold">Misi</h4>

                    <ul class="text-secondary mb-0">
                        <li class="mb-2">
                            Menyediakan produk dan layanan sesuai kebutuhan pelanggan.
                        </li>
                        <li class="mb-2">
                            Mendukung kebutuhan jaringan dan konektivitas.
                        </li>
                        <li class="mb-2">
                            Memberikan informasi dan dukungan layanan yang baik.
                        </li>
                        <li>
                            Mengembangkan solusi teknologi informasi secara berkelanjutan.
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- NILAI PERUSAHAAN --}}
<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Nilai Kami</h2>
            <p class="section-subtitle mt-3">
                Prinsip yang menjadi dasar dalam memberikan layanan.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="text-center p-4">
                    <i class="fa-solid fa-handshake fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Kepercayaan</h5>
                    <p class="text-secondary">
                        Membangun hubungan yang baik dengan pelanggan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center p-4">
                    <i class="fa-solid fa-gears fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Solusi</h5>
                    <p class="text-secondary">
                        Berusaha memberikan solusi sesuai kebutuhan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center p-4">
                    <i class="fa-solid fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Pelayanan</h5>
                    <p class="text-secondary">
                        Mengutamakan komunikasi dan dukungan kepada pelanggan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- CTA --}}
<section class="py-5 text-white" style="background-color: #0759a5;">
    <div class="container text-center py-3">

        <h2 class="fw-bold mb-3">
            Ingin Mengetahui Produk dan Layanan Kami?
        </h2>

        <p class="mb-4">
            Jelajahi pilihan produk dan layanan PT Solusi Net Nusantara.
        </p>

        <a href="{{ route('home') }}#produk"
           class="btn btn-light px-4 py-3 fw-bold">
            Lihat Produk
            <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>

    </div>
</section>

@endsection