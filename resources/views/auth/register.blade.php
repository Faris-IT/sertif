<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | PT Solusi Net Nusantara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg-alt: #f8fafc;
            --accent: #1e40af;
            --accent-hover: #1e3a8a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-alt);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 40px;
            width: 100%;
            max-width: 460px;
        }

        .auth-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
            text-decoration: none;
            color: var(--ink);
        }

        .brand-logo { height: 40px; width: auto; }

        .brand-name {
            font-weight: 700;
            font-size: 0.95rem;
            line-height: 1.15;
        }

        .brand-name small {
            display: block;
            font-size: 0.65rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .auth-card h1 {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .auth-card p.sub {
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 24px;
        }

        .form-label {
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .form-control {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.92rem;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.08);
        }

        .btn-submit {
            background: var(--accent);
            border: 1px solid var(--accent);
            color: #fff;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.92rem;
            width: 100%;
            transition: 0.15s ease;
        }

        .btn-submit:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #fff;
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.88rem;
            color: var(--muted);
        }

        .auth-footer a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover { text-decoration: underline; }

        .helper {
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 4px;
        }
    </style>
</head>
<body>

<div class="auth-card">

    <a href="{{ route('home') }}" class="auth-brand">
        @if (file_exists(public_path('images/logo.png')))
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="brand-logo">
        @else
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40" height="40">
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

    <h1>Buat Akun</h1>
    <p class="sub">Daftar untuk menggunakan layanan PT Solusi Net Nusantara.</p>

    @if ($errors->any())
        <div class="alert alert-danger" style="font-size: 0.88rem;">
            <ul class="mb-0" style="padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama lengkap</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                required
                autofocus
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                minlength="8"
                required
            >
            <div class="helper">Minimal 8 karakter.</div>
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                required
            >
        </div>

        <button type="submit" class="btn-submit">
            Daftar
        </button>
    </form>

    <p class="auth-footer">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk</a>
    </p>

</div>

</body>
</html>