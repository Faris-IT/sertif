<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        {{-- Logo dan nama perusahaan --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fa-solid fa-network-wired me-2"></i>
            Solusi Net Nusantara
        </a>

        {{-- Tombol menu untuk layar kecil --}}
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu navigasi --}}
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                {{-- Home --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}"
                    >
                        Home
                    </a>
                </li>

                {{-- Profile --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                        href="{{ route('profile') }}"
                    >
                        Profile
                    </a>
                </li>

                {{-- Produk --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                        href="{{ route('products.index') }}"
                    >
                        Produk
                    </a>
                </li>

                {{-- Layanan --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}"
                        href="{{ route('services.index') }}"
                    >
                        Layanan
                    </a>
                </li>

                {{-- Artikel --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('articles.index') }}">Artikel</a>
                </li>

                {{-- Galeri --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('galleries.index') }}">Galeri</a>
                </li>

                {{-- Contact --}}
                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="{{ route('home') }}#contact"
                    >
                        Contact
                    </a>
                </li>

                {{-- Menu untuk pengunjung yang belum login --}}
                @guest
                    <li class="nav-item ms-lg-2">
                        <a
                            class="btn-primary-custom"
                            href="{{ route('login') }}"
                        >
                            Login
                        </a>
                    </li>

                {{-- Menu untuk user yang sudah login --}}
                @else
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('subscriptions.mine') ? 'active' : '' }}"
                            href="{{ route('subscriptions.mine') }}"
                        >
                            Permintaan Saya
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <span class="nav-link">
                            <i class="fa-solid fa-user me-1"></i>
                            {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button
                                type="submit"
                                class="btn btn-outline-danger btn-sm"
                            >
                                Logout
                            </button>
                        </form>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>