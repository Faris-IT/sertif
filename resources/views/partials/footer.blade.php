<footer class="site-footer pt-5 pb-3" id="contact">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <h5 class="footer-title">
                    <i class="fa-solid fa-network-wired me-2"></i>
                    PT Solusi Net Nusantara
                </h5>

                <p class="mb-3">
                    Solusi jaringan dan konektivitas untuk mendukung kebutuhan
                    internet serta teknologi informasi.
                </p>

                <div class="d-flex gap-3">
                    <a href="#" aria-label="Facebook">
                        <i class="fa-brands fa-facebook fa-lg"></i>
                    </a>
                    <a href="#" aria-label="Instagram">
                        <i class="fa-brands fa-instagram fa-lg"></i>
                    </a>
                    <a href="#" aria-label="WhatsApp">
                        <i class="fa-brands fa-whatsapp fa-lg"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Navigasi</h5>

                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
                    <li class="mb-2"><a href="{{ route('profile') }}">Profile</a></li>
                    <li class="mb-2"><a href="{{ route('products.index') }}">Produk</a></li>
                    <li class="mb-2"><a href="{{ route('articles.index') }}">Artikel</a></li>
                    <li class="mb-2"><a href="{{ route('galleries.index') }}">Galeri</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Informasi Kontak</h5>

                <p class="mb-2">
                    <i class="fa-solid fa-location-dot me-2"></i>
                    Alamat perusahaan
                </p>

                <p class="mb-2">
                    <i class="fa-solid fa-phone me-2"></i>
                    Nomor telepon perusahaan
                </p>

                <p class="mb-2">
                    <i class="fa-solid fa-envelope me-2"></i>
                    Email perusahaan
                </p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Lokasi</h5>

                <div class="ratio ratio-4x3 rounded overflow-hidden">
                    <iframe
                        src="https://www.google.com/maps?q=Indonesia&output=embed"
                        style="border: 0;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta lokasi perusahaan"
                    ></iframe>
                </div>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <div class="text-center small">
            &copy; {{ date('Y') }} PT Solusi Net Nusantara. All rights reserved.
        </div>
    </div>
</footer>