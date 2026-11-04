<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PT Solusi Net Nusantara')</title>

    <meta
        name="description"
        content="@yield('description', 'PT Solusi Net Nusantara menyediakan solusi jaringan dan layanan internet.')"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    <style>
        :root {
            --primary-color: #0759a5;
            --secondary-color: #0d8bd9;
            --dark-color: #10243a;
            --light-color: #f4f8fc;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #263445;
            background-color: #ffffff;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color);
            letter-spacing: 0.3px;
        }

        .navbar-brand:hover {
            color: var(--secondary-color);
        }

        .navbar .nav-link {
            font-weight: 600;
            color: #334155;
            margin: 0 5px;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--secondary-color);
        }

        .btn-primary-custom {
            background-color: var(--primary-color);
            border: 1px solid var(--primary-color);
            color: #ffffff;
            padding: 11px 24px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-primary-custom:hover {
            background-color: #06477f;
            border-color: #06477f;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .section-padding {
            padding: 75px 0;
        }

        .section-title {
            font-weight: 800;
            color: var(--dark-color);
        }

        .section-subtitle {
            color: #64748b;
            max-width: 650px;
            margin: 0 auto;
        }

        .site-footer {
            background-color: #10243a;
            color: #dbe5ef;
        }

        .site-footer a {
            color: #dbe5ef;
            text-decoration: none;
        }

        .site-footer a:hover {
            color: #ffffff;
        }

        .footer-title {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 18px;
        }

        @media (max-width: 768px) {
            .section-padding {
                padding: 50px 0;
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

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>