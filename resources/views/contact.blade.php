@extends('layouts.app')

@section('title', 'Kontak | PT Solusi Net Nusantara')

@section('content')

<section class="section">
    <div class="container">

        <div class="section-head">
            <span class="section-tag">Contact</span>
            <h2 class="section-heading">Hubungi kami</h2>
            <p class="section-desc">
                PT Solusi Net Nusantara siap membantu kebutuhan teknologi,
                jaringan, dan solusi digital Anda.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-5">
                <div class="feature h-100">
                    <h5 class="mb-4" style="font-size: 1.1rem;">Informasi perusahaan</h5>

                    <div class="d-flex mb-4">
                        <div class="feature-icon me-3" style="margin-bottom: 0; flex-shrink: 0;">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.92rem;">Alamat</h6>
                            <p style="margin: 0; font-size: 0.9rem;">Alamat resmi perusahaan</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="feature-icon me-3" style="margin-bottom: 0; flex-shrink: 0;">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.92rem;">Telepon</h6>
                            <p style="margin: 0; font-size: 0.9rem;">Nomor telepon resmi</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="feature-icon me-3" style="margin-bottom: 0; flex-shrink: 0;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.92rem;">Email</h6>
                            <p style="margin: 0; font-size: 0.9rem;">Email resmi perusahaan</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="feature-icon me-3" style="margin-bottom: 0; flex-shrink: 0;">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size: 0.92rem;">Jam Operasional</h6>
                            <p style="margin: 0; font-size: 0.9rem;">Senin – Jumat, 08.00 – 17.00</p>
                        </div>
                    </div>

                    <hr style="border-color: var(--line);">

                    <h6 class="fw-bold mb-3" style="font-size: 0.92rem;">Media Sosial</h6>

                    <div class="d-flex gap-2">
                        <a href="#" aria-label="Facebook" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:8px;">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" aria-label="Instagram" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:8px;">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:8px;">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="feature h-100">
                    <h5 class="mb-3" style="font-size: 1.1rem;">Lokasi kami</h5>

                    <p style="color: var(--muted); font-size: 0.9rem;">
                        Kunjungi lokasi perusahaan kami. Peta berikut dapat
                        disesuaikan dengan alamat resmi.
                    </p>

                    <div style="border-radius: 10px; overflow: hidden; border: 1px solid var(--line);">
                        <iframe
                            src="https://www.google.com/maps?q=Indonesia&output=embed"
                            width="100%"
                            height="380"
                            style="border:0; display: block;"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection