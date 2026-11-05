@extends('layouts.app')

@section('title', 'Contact | PT Solusi Net Nusantara')

@section('content')

<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <span class="text-primary fw-semibold">CONTACT</span>
            <h1 class="fw-bold mt-2">Hubungi Kami</h1>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                PT Solusi Net Nusantara siap membantu kebutuhan teknologi,
                jaringan, dan solusi digital Anda.
            </p>
        </div>

        <div class="row g-4">

            {{-- Informasi perusahaan --}}
            <div class="col-lg-5">
                <div class="bg-white rounded shadow-sm p-4 h-100">
                    <h4 class="fw-bold mb-4">Informasi Perusahaan</h4>

                    <div class="d-flex mb-4">
                        <div class="text-primary me-3">
                            <i class="fas fa-map-marker-alt fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat</h6>
                            <p class="text-muted mb-0">
                                [Masukkan alamat resmi perusahaan]
                            </p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="text-primary me-3">
                            <i class="fas fa-phone fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Telepon</h6>
                            <p class="text-muted mb-0">
                                [Masukkan nomor telepon resmi]
                            </p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="text-primary me-3">
                            <i class="fas fa-envelope fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email</h6>
                            <p class="text-muted mb-0">
                                [Masukkan email resmi]
                            </p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="text-primary me-3">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Jam Operasional</h6>
                            <p class="text-muted mb-0">
                                [Masukkan jam operasional]
                            </p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Media Sosial</h6>

                    <div class="d-flex gap-3">
                        {{-- Ganti # dengan URL media sosial resmi --}}
                        <a href="#" class="text-primary fs-4" aria-label="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>

                        <a href="#" class="text-primary fs-4" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>

                        <a href="#" class="text-primary fs-4" aria-label="LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Peta --}}
            <div class="col-lg-7">
                <div class="bg-white rounded shadow-sm p-4 h-100">
                    <h4 class="fw-bold mb-3">Lokasi Kami</h4>

                    <p class="text-muted">
                        Kunjungi lokasi perusahaan kami. Peta berikut perlu
                        disesuaikan dengan alamat resmi PT Solusi Net Nusantara.
                    </p>

                    <div class="rounded overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps?q=Indonesia&output=embed"
                            width="100%"
                            height="350"
                            style="border:0;"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <p class="small text-muted mt-2 mb-0">
                        Lokasi peta saat ini masih berupa placeholder.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection