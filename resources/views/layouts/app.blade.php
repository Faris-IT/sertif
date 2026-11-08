<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PT Solusi Net Nusantara')</title>

    <meta name="description"
        content="@yield('description', 'PT Solusi Net Nusantara menyediakan solusi jaringan dan layanan internet.')">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #0f172a;
            --ink-soft: #475569;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg: #ffffff;
            --bg-alt: #f8fafc;
            --accent: #1e40af;
            --accent-hover: #1e3a8a;
            --radius: 10px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: var(--bg);
            font-size: 15.5px;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
            min-width: 0;
        }

        .site-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--line);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--ink);
        }

        .brand-logo {
            height: 38px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .brand-name {
            font-weight: 700;
            font-size: 1.02rem;
            letter-spacing: -0.2px;
            color: var(--ink);
            line-height: 1.15;
        }

        .brand-name small {
            display: block;
            font-size: 0.68rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .site-navbar .nav-link {
            color: var(--ink-soft);
            font-weight: 500;
            font-size: 0.93rem;
            padding: 8px 12px !important;
            border-radius: 6px;
            transition: color 0.15s ease, background 0.15s ease;
        }

        .site-navbar .nav-link:hover,
        .site-navbar .nav-link.active {
            color: var(--ink);
            background: var(--bg-alt);
        }

        .site-navbar .navbar-toggler {
            border: none;
            padding: 6px 8px;
        }

        .site-navbar .navbar-toggler:focus {
            box-shadow: none;
        }

        .btn-primary-custom {
            background: var(--accent);
            color: #ffffff;
            border: 1px solid var(--accent);
            padding: 10px 20px;
            border-radius: var(--radius);
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.15s ease;
        }

        .btn-primary-custom:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #ffffff;
        }

        .btn-outline-custom {
            background: transparent;
            color: var(--ink);
            border: 1px solid var(--line);
            padding: 10px 20px;
            border-radius: var(--radius);
            font-weight: 500;
            font-size: 0.92rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.15s ease;
        }

        .btn-outline-custom:hover {
            border-color: var(--ink-soft);
            color: var(--ink);
            background: var(--bg-alt);
        }

        .section {
            padding: 80px 0;
        }

        .section--alt {
            background: var(--bg-alt);
        }

        .section-tag {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 12px;
        }

        .section-heading {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: var(--ink);
            margin: 0 0 12px;
            line-height: 1.25;
        }

        .section-desc {
            color: var(--muted);
            font-size: 1rem;
            max-width: 620px;
            margin: 0;
        }

        .section-head {
            text-align: center;
            margin-bottom: 56px;
        }

        .section-head .section-desc {
            margin: 0 auto;
        }

        .hero {
            padding: 90px 0 80px;
            background: var(--bg);
            border-bottom: 1px solid var(--line);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 100px;
            background: var(--bg-alt);
            border: 1px solid var(--line);
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--ink-soft);
            margin-bottom: 24px;
        }

        .hero-badge i {
            color: var(--accent);
            font-size: 0.7rem;
        }

        .hero-title {
            font-size: 2.75rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -1px;
            margin: 0 0 22px;
            color: var(--ink);
        }

        .hero-title span {
            color: var(--accent);
        }

        .hero-desc {
            font-size: 1.05rem;
            color: var(--muted);
            margin: 0 0 32px;
            max-width: 520px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-image-wrap {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--line);
            background: var(--bg-alt);
        }

        .hero-image-wrap img {
            display: block;
            width: 100%;
            height: auto;
        }

        .card-simple {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: border-color 0.15s ease, transform 0.15s ease;
        }

        .card-simple:hover {
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }

        .card-simple .card-img-top {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-bottom: 1px solid var(--line);
        }

        .card-simple .card-body {
            padding: 22px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card-title-sm {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ink);
            margin: 0 0 8px;
            line-height: 1.3;
        }

        .card-text-sm {
            color: var(--muted);
            font-size: 0.9rem;
            margin: 0 0 16px;
        }

        .card-price {
            font-weight: 700;
            color: var(--ink);
            font-size: 1rem;
            margin: 0 0 16px;
        }

        .card-price small {
            font-weight: 500;
            font-size: 0.75rem;
            color: var(--muted);
            margin-left: 2px;
        }

        .feature {
            padding: 28px;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
        }

        .row > [class*="col"] > .feature {
            height: 100%;
        }

        .feature-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--bg-alt);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-size: 1.1rem;
            margin-bottom: 18px;
        }

        .feature h5 {
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--ink);
            margin: 0 0 8px;
        }

        .feature p {
            color: var(--muted);
            font-size: 0.92rem;
            margin: 0;
        }

        .cta-block {
            background: var(--ink);
            color: #ffffff;
            padding: 64px 0;
            border-radius: 0;
        }

        .cta-block h2 {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin: 0 0 12px;
        }

        .cta-block p {
            color: #cbd5e1;
            margin: 0 0 24px;
        }

        .breadcrumb {
            margin: 0;
            font-size: 0.88rem;
        }

        .breadcrumb-item a {
            color: var(--muted);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: var(--ink);
        }

        .breadcrumb-item.active {
            color: var(--ink);
            font-weight: 500;
        }

        .badge-soft {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        .badge-soft.primary {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-soft.success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-soft.warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-soft.danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-soft.gray {
            background: var(--bg-alt);
            color: var(--ink-soft);
        }

        .site-footer {
            background: #ffffff;
            border-top: 1px solid var(--line);
            padding: 56px 0 24px;
            color: var(--ink-soft);
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        .footer-title {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--ink);
            margin: 0 0 16px;
        }

        .site-footer a {
            color: var(--ink-soft);
            text-decoration: none;
            font-size: 0.92rem;
        }

        .site-footer a:hover {
            color: var(--ink);
        }

        .footer-bottom {
            border-top: 1px solid var(--line);
            margin-top: 40px;
            padding-top: 22px;
            text-align: center;
            color: var(--muted);
            font-size: 0.85rem;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.92rem;
            color: var(--ink);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.08);
        }

        .form-label {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .alert {
            border-radius: var(--radius);
            font-size: 0.9rem;
            border: 1px solid var(--line);
        }

        .alert-info {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        @media (max-width: 991px) {
            .hero {
                padding: 60px 0 50px;
            }

            .hero-title {
                font-size: 2rem;
            }

            .section {
                padding: 56px 0;
            }

            .section-heading {
                font-size: 1.6rem;
            }

            .cta-block {
                padding: 48px 0;
            }

            .cta-block h2 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 575px) {
            .hero-title {
                font-size: 1.7rem;
            }

            .section-heading {
                font-size: 1.4rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @hasSection('hide_footer')
    @else
        @include('partials.footer')
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>