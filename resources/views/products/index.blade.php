@extends('layouts.app')

@section('title', 'Produk | PT Solusi Net Nusantara')

@section('content')

{{-- HEADER --}}
<section class="section" style="padding-bottom: 40px;">
    <div class="container">
        <div class="section-head mb-0">
            <span class="section-tag">Katalog</span>
            <h1 class="section-heading">Produk kami</h1>
            <p class="section-desc">
                Jelajahi produk yang tersedia untuk mendukung kebutuhan
                jaringan dan konektivitas Anda.
            </p>
        </div>
    </div>
</section>


{{-- SEARCH --}}
<section class="pb-4">
    <div class="container">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="input-group" style="max-width: 480px; margin: 0 auto;">
                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Cari produk..."
                    value="{{ $search ?? request('search') }}"
                >

                <button class="btn-primary-custom" type="submit" style="border-radius: 0;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

                @if (request('search'))
                    <a href="{{ route('products.index') }}" class="btn-outline-custom" style="border-radius: 0;">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</section>


{{-- LIST --}}
<section class="section" style="padding-top: 24px;">
    <div class="container">

        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card-simple">

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                            >
                        @else
                            <img
                                src="https://placehold.co/600x400/f1f5f9/1e40af?text=Produk"
                                class="card-img-top"
                                alt="Gambar produk"
                            >
                        @endif

                        <div class="card-body">
                            <h3 class="card-title-sm">{{ $product->name }}</h3>

                            <p class="card-text-sm">
                                {{ Str::limit($product->description ?? 'Informasi produk belum tersedia.', 120) }}
                            </p>

                            @if ($product->price !== null)
                                <p class="card-price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            @endif

                            <a
                                href="{{ route('products.show', $product) }}"
                                class="btn-outline-custom mt-auto align-self-start"
                            >
                                Detail produk
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5" style="color: var(--muted);">
                    <i class="fa-solid fa-box-open fa-2x mb-3 d-block" style="opacity: .4;"></i>
                    Belum ada produk yang tersedia.
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $products->links() }}
        </div>

    </div>
</section>

@endsection