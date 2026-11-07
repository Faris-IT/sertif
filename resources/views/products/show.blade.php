@extends('layouts.app')

@section('title', $product->name . ' | PT Solusi Net Nusantara')

@section('description', Str::limit($product->description ?? 'Detail produk PT Solusi Net Nusantara.', 160))

@section('content')

<section class="section">
    <div class="container">

        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row g-5 align-items-start">

            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                        >
                    @else
                        <img
                            src="https://placehold.co/800x600/f1f5f9/1e40af?text=Produk"
                            alt="Gambar produk"
                        >
                    @endif
                </div>
            </div>

            <div class="col-lg-6">
                <span class="section-tag">Produk</span>

                <h1 class="section-heading" style="margin-bottom: 16px;">
                    {{ $product->name }}
                </h1>

                @if ($product->price !== null)
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--accent); margin: 0 0 24px;">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                @endif

                <p style="color: var(--muted); margin-bottom: 28px;">
                    {!! nl2br(e($product->description ?? 'Informasi produk belum tersedia.')) !!}
                </p>

                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('contact') }}" class="btn-primary-custom">
                            Hubungi Kami
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary-custom">
                            Login untuk Memesan
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @endauth

                    <a href="{{ route('products.index') }}" class="btn-outline-custom">
                        Kembali
                    </a>
                </div>

                @guest
                    <div class="alert alert-info mt-4">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        Silakan login untuk melakukan pemesanan produk.
                    </div>
                @endguest
            </div>

        </div>
    </div>
</section>

@endsection