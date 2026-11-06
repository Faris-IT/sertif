@extends('layouts.app')

@section('title', 'Produk | PT Solusi Net Nusantara')

@section('description', 'Jelajahi produk PT Solusi Net Nusantara.')

@section('content')

{{-- HEADER --}}
<section class="py-5" style="background: linear-gradient(135deg, #eef7ff, #ffffff);">
    <div class="container text-center py-3">
        <span class="badge rounded-pill text-bg-primary px-3 py-2 mb-3">
            Katalog Produk
        </span>

        <h1 class="display-5 fw-bold" style="color: #10243a;">
            Produk Kami
        </h1>

        <p class="text-secondary mx-auto mt-3" style="max-width: 650px;">
            Jelajahi produk yang tersedia untuk mendukung kebutuhan
            jaringan dan konektivitas Anda.
        </p>
    </div>
</section>

<section class="pt-4 pb-2">
    <div class="container">
        <form action="{{ route('products.index') }}" method="GET" class="mb-2">
            <div class="input-group">
                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Cari produk..."
                    value="{{ $search ?? request('search') }}"
                >

                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search me-1"></i> Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</section>

{{-- PRODUCT LIST --}}
<section class="section-padding">
    <div class="container">

        <div class="row g-4">

            @forelse ($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                                style="height: 230px; object-fit: cover;"
                            >
                        @else
                            <img
                                src="https://placehold.co/600x350/e5f2ff/0759a5?text=Produk"
                                class="card-img-top"
                                alt="Gambar produk belum tersedia"
                                style="height: 230px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title fw-bold">
                                {{ $product->name }}
                            </h5>

                            <p class="card-text text-secondary">
                                {{ Str::limit($product->description ?? 'Informasi produk belum tersedia.', 130) }}
                            </p>

                            @if ($product->price !== null)
                                <p class="fw-bold text-primary">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            @endif

                            <a
                                href="{{ route('products.show', $product) }}"
                                class="btn btn-primary mt-auto"
                            >
                                Detail Produk
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light text-center">
                        Belum ada produk yang tersedia.
                    </div>
                </div>
            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div class="mt-5 d-flex justify-content-center">
            {{ $products->links() }}
        </div>

    </div>
</section>

@endsection