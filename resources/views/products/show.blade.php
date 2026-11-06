@extends('layouts.app')

@section('title', $product->name . ' | PT Solusi Net Nusantara')

@section('description', Str::limit($product->description ?? 'Detail produk PT Solusi Net Nusantara.', 160))

@section('content')

<section class="section-padding">
    <div class="container">

        {{-- BREADCRUMB --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('products.index') }}">Produk</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    {{ $product->name }}
                </li>
            </ol>
        </nav>


        <div class="row g-5 align-items-start">

            {{-- PRODUCT IMAGE --}}
            <div class="col-lg-6">

                @if ($product->image)
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        class="img-fluid rounded-4 shadow-sm w-100"
                        alt="{{ $product->name }}"
                    >
                @else
                    <img
                        src="https://placehold.co/800x600/e5f2ff/0759a5?text=Produk"
                        class="img-fluid rounded-4 shadow-sm w-100"
                        alt="Gambar produk belum tersedia"
                    >
                @endif

            </div>


            {{-- PRODUCT INFORMATION --}}
            <div class="col-lg-6">

                <span class="badge text-bg-primary mb-3">
                    Produk
                </span>

                <h1 class="fw-bold mb-3" style="color: #10243a;">
                    {{ $product->name }}
                </h1>

                @if ($product->price !== null)
                    <h3 class="fw-bold text-primary mb-4">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </h3>
                @endif

                <div class="text-secondary mb-4">
                    {!! nl2br(e($product->description ?? 'Informasi produk belum tersedia.')) !!}
                </div>

                <div class="d-flex flex-wrap gap-3">

                    @auth
                        <a
                            href="{{ route('contact') }}"
                            class="btn-primary-custom"
                        >
                            Hubungi Kami
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="btn-primary-custom"
                        >
                            Login untuk Memesan
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    @endauth

                    <a
                        href="{{ route('products.index') }}"
                        class="btn btn-outline-secondary px-4 py-3"
                    >
                        Kembali ke Produk
                    </a>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection