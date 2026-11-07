<nav class="navbar navbar-expand-lg site-navbar">
    <div class="container">

        {{-- Brand + Logo --}}
        <a class="brand-wrap" href="{{ route('home') }}">
            @if (file_exists(public_path('images/logo.png')))
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo PT Solusi Net Nusantara"
                    class="brand-logo"
                >
            @else
                {{-- Fallback: logo SVG inline --}}
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 40 40"
                    width="38" height="38"
                    aria-hidden="true"
                >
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

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <i class="fa-solid fa-bars" style="color: var(--ink);"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}"
                    >Home</a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                        href="{{ route('profile') }}"
                    >Profile</a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                        href="{{ route('products.index') }}"
                    >Produk</a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}"
                        href="{{ route('services.index') }}"
                    >Layanan</a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}"
                        href="{{ route('articles.index') }}"
                    >Artikel</a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}"
                        href="{{ route('galleries.index') }}"
                    >Galeri</a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                        href="{{ route('contact') }}"
                    >Contact</a>
                </li>

                @guest
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn-primary-custom" href="{{ route('login') }}">
                            Masuk
                        </a>
                    </li>
                @else
                    <li class="nav-item ms-lg-2">
                        <a
                            class="nav-link {{ request()->routeIs('subscriptions.mine') ? 'active' : '' }}"
                            href="{{ route('subscriptions.mine') }}"
                        >Permintaan Saya</a>
                    </li>

                    <li class="nav-item dropdown ms-lg-2">
                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border" style="border-color: var(--line) !important; border-radius: 8px;">
                            @if (Auth::user()->isAdmin())
                                <li>
                                    <a class="dropdown-item" href="{{ url('/admin') }}">
                                        <i class="fa-solid fa-gauge me-2"></i>Admin
                                    </a>
                                </li>
                            @endif

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>