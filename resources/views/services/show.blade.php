@extends('layouts.app')

@section('title', $service->name . ' | PT Solusi Net Nusantara')

@section('description', Str::limit($service->description ?? 'Detail layanan PT Solusi Net Nusantara.', 160))

@section('content')

<section class="section">
    <div class="container">

        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Layanan</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $service->name }}</li>
            </ol>
        </nav>

        <div class="row g-5 align-items-start">

            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    @if ($service->image)
                        <img
                            src="{{ asset('storage/' . $service->image) }}"
                            alt="{{ $service->name }}"
                        >
                    @else
                        <img
                            src="https://placehold.co/800x600/f1f5f9/1e40af?text=Layanan"
                            alt="Gambar layanan"
                        >
                    @endif
                </div>
            </div>

            <div class="col-lg-6">
                <span class="section-tag">Layanan</span>

                <h1 class="section-heading" style="margin-bottom: 16px;">
                    {{ $service->name }}
                </h1>

                @if ($service->price !== null)
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--accent); margin: 0 0 24px;">
                        Rp {{ number_format($service->price, 0, ',', '.') }}
                        <small style="font-weight: 500; font-size: 0.85rem; color: var(--muted);">/bulan</small>
                    </p>
                @endif

                <p style="color: var(--muted); margin-bottom: 28px;">
                    {!! nl2br(e($service->description ?? 'Informasi layanan belum tersedia.')) !!}
                </p>

                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('subscriptions.create', $service) }}" class="btn-primary-custom">
                            Ajukan Layanan
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary-custom">
                            Login untuk Mengajukan
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @endauth

                    <a href="{{ route('services.index') }}" class="btn-outline-custom">
                        Kembali
                    </a>
                </div>

                @guest
                    <div class="alert alert-info mt-4">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        Silakan login untuk mengajukan layanan.
                    </div>
                @endguest
            </div>

        </div>
    </div>
</section>

@endsection