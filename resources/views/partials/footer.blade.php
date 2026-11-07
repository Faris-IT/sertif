<footer class="site-footer">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="brand-wrap mb-3">
                    @if (file_exists(public_path('images/logo.png')))
                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="Logo PT Solusi Net Nusantara"
                            class="brand-logo"
                        >
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="38" height="38" aria-hidden="true">
                            <rect width="40" height="40" rx="9" fill="#1e40af"/>
                            <circle cx="20" cy="12" r="3" fill="#ffffff"/>
                            <circle cx="12" cy="26" r="3" fill="#ffffff"/>
                            <circle cx="28" cy="26" r="3" fill="#ffffff"/>
                            <line x1="20" y1="12" x2="12" y2="26" stroke="#ffffff" stroke-width="1.6"/>
                            <line x1="20" y1="12" x2="28" y2="26" stroke="#ffffff" stroke-width="1.6"/>
                            <line x1="12" y1="26" x2="28" y2="26" stroke="#ffffff" stroke-width="1.6"/>
                        </svg>
                    @endif

                    <span class="brand-name">
                        Solusi Net Nusantara
                        <small>PT Solusi Net Nusantara</small>
                    </span>
                </a>

                <p style="color: var(--muted); font-size: 0.9rem; margin-top: 8px;">
                    Solusi jaringan dan konektivitas untuk mendukung
                    kebutuhan internet serta teknologi informasi.
                </p>

                <div class="d-flex gap-2 mt-3">
                    <a href="#" aria-label="Facebook" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:8px;">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" aria-label="Instagram" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:8px;">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" aria-label="WhatsApp" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:8px;">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-title">Perusahaan</h6>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('profile') }}">Profile</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-title">Katalog</h6>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li><a href="{{ route('products.index') }}">Produk</a></li>
                    <li><a href="{{ route('services.index') }}">Layanan</a></li>
                    <li><a href="{{ route('articles.index') }}">Artikel</a></li>
                    <li><a href="{{ route('galleries.index') }}">Galeri</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="footer-title">Kontak</h6>
                <ul class="list-unstyled mb-0 d-grid gap-3" style="font-size: 0.9rem;">
                    <li>
                        <i class="fa-solid fa-location-dot me-2" style="color: var(--accent);"></i>
                        Alamat perusahaan
                    </li>
                    <li>
                        <i class="fa-solid fa-phone me-2" style="color: var(--accent);"></i>
                        Nomor telepon perusahaan
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope me-2" style="color: var(--accent);"></i>
                        Email perusahaan
                    </li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            &copy; {{ date('Y') }} PT Solusi Net Nusantara. All rights reserved.
        </div>
    </div>
</footer>