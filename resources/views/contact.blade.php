@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara')

@section('content')

    <section class="section">
        <div class="container">

            <div class="section-head">
                <h2 class="section-heading">Hubungi kami</h2>
                <p class="section-desc">
                    PT Solusi Net Nusantara siap membantu kebutuhan teknologi,
                    jaringan, dan solusi digital Anda
                </p>
            </div>

            <div class="row g-4">

                <div class="col-lg-5">
                    <div class="feature h-100">
                        <h5 class="mb-4" style="font-size: 1.1rem;">Informasi perusahaan</h5>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-1" style="font-size: 0.92rem;">Alamat</h6>
                            <p style="margin: 0; font-size: 0.9rem;">Indonesia</p>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-1" style="font-size: 0.92rem;">Telepon</h6>
                            <p style="margin: 0; font-size: 0.9rem;">0895-3336-58151</p>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-1" style="font-size: 0.92rem;">Email</h6>
                            <p style="margin: 0; font-size: 0.9rem;">solusinet@gmail.com</p>
                        </div>

                        <div class="mb-0">
                            <h6 class="fw-bold mb-1" style="font-size: 0.92rem;">Jam Operasional</h6>
                            <p style="margin: 0; font-size: 0.9rem;">Senin sampai Jumat, 08.00 sampai 17.00</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="feature h-100">
                        <h5 class="mb-3" style="font-size: 1.1rem;">Lokasi kami</h5>

                        <p style="color: var(--muted); font-size: 0.9rem;">
                            Kunjungi lokasi perusahaan kami
                        </p>

                        <div style="border-radius: 10px; overflow: hidden; border: 1px solid var(--line);">
                            <iframe src="https://www.google.com/maps?q=Indonesia&output=embed" width="100%" height="380"
                                style="border:0; display: block;" allowfullscreen loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection