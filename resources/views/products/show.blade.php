@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara')

@section('description', Str::limit($product->description ?? 'Detail produk PT Solusi Net Nusantara.', 160))

@section('content')

    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-start">
                @if ($product->image)
                    <div class="col-lg-6">
                        <div class="hero-image-wrap">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                @else
                        <div class="col-lg-12">
                    @endif

                        <h1 class="section-heading" style="margin-bottom: 16px;">
                            {{ $product->name }}
                        </h1>

                        @if ($product->price !== null)
                            <p style="font-size: 1.5rem; font-weight: 700; margin: 0 0 24px;">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        @endif

                        <p style="margin: 0 0 24px;">
                            <b>Stok:</b>
                            @if ($product->stock > 0)
                                <span>{{ $product->stock }} tersedia</span>
                            @else
                                <span>Habis</span>
                            @endif
                        </p>

                        <p style="margin-bottom: 28px;">
                            {!! nl2br(e($product->description ?? 'Informasi produk belum tersedia.')) !!}
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            @auth
                                <a href="{{ route('contact') }}" class="btn-primary-custom">
                                    Hubungi Kami
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary-custom">
                                    Masuk untuk memesan
                                </a>
                            @endauth

                            <a href="{{ route('products.index') }}" class="btn-outline-custom">
                                Kembali
                            </a>
                        </div>

                        @guest
                            <div class="alert alert-info mt-4">
                                Silakan masuk untuk melakukan pemesanan produk.
                            </div>
                        @endguest
                    </div>

                </div>
            </div>
    </section>

@endsection