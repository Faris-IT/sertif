@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara')

@section('description', Str::limit($service->description ?? 'Detail layanan PT Solusi Net Nusantara.', 160))

@section('content')

    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-start">

                @if ($service->image)
                    <div class="col-lg-6">
                        <div class="hero-image-wrap">
                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                @else
                        <div class="col-lg-12">
                    @endif

                        <h1 class="section-heading" style="margin-bottom: 16px;">
                            {{ $service->name }}
                        </h1>

                        @if ($service->speed > 0)
                            <p style="margin: 0 0 12px; color: var(--muted);">
                                <strong>Kecepatan:</strong>
                                <span style="font-weight: 600; color: var(--text);">
                                    {{ $service->speed }} Mbps
                                </span>
                            </p>
                        @endif

                        @if ($service->price !== null)
                            <p style="font-size: 1.5rem; font-weight: 700; margin: 0 0 24px;">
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
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary-custom">
                                    Masuk untuk mengajukan
                                </a>
                            @endauth

                            <a href="{{ route('services.index') }}" class="btn-outline-custom">
                                Kembali
                            </a>
                        </div>

                        @guest
                            <div class="alert alert-info mt-4">
                                Silakan masuk untuk mengajukan layanan.
                            </div>
                        @endguest
                    </div>

                </div>
            </div>
    </section>

@endsection