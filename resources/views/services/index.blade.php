@extends('layouts.app')

@section('title', 'Layanan | PT Solusi Net Nusantara')

@section('description', 'Jelajahi layanan PT Solusi Net Nusantara.')

@section('content')

{{-- HEADER --}}
<section class="py-5" style="background: linear-gradient(135deg, #eef7ff, #ffffff);">
    <div class="container text-center py-3">

        <span class="badge rounded-pill text-bg-primary px-3 py-2 mb-3">
            Katalog Layanan
        </span>

        <h1 class="display-5 fw-bold" style="color: #10243a;">
            Layanan Kami
        </h1>

        <p class="text-secondary mx-auto mt-3" style="max-width: 650px;">
            Temukan layanan jaringan dan teknologi informasi
            yang sesuai dengan kebutuhan Anda.
        </p>

    </div>
</section>


{{-- SERVICE LIST --}}
<section class="section-padding">
    <div class="container">

        <div class="row g-4">

            @forelse ($services as $service)
                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 border-0 shadow-sm">

                        @if ($service->image)
                            <img
                                src="{{ asset('storage/' . $service->image) }}"
                                class="card-img-top"
                                alt="{{ $service->name }}"
                                style="height: 230px; object-fit: cover;"
                            >
                        @else
                            <img
                                src="https://placehold.co/600x350/e5f2ff/0759a5?text=Layanan"
                                class="card-img-top"
                                alt="Gambar layanan belum tersedia"
                                style="height: 230px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title fw-bold">
                                {{ $service->name }}
                            </h5>

                            <p class="card-text text-secondary">
                                {{ Str::limit(
                                    $service->description ?? 'Informasi layanan belum tersedia.',
                                    130
                                ) }}
                            </p>

                            @if ($service->price !== null)
                                <p class="fw-bold text-primary">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </p>
                            @endif

                            <a
                                href="{{ route('services.show', $service) }}"
                                class="btn btn-primary mt-auto"
                            >
                                Detail Layanan
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>

                        </div>
                    </div>

                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light text-center">
                        Belum ada layanan yang tersedia.
                    </div>
                </div>
            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div class="mt-5 d-flex justify-content-center">
            {{ $services->links() }}
        </div>

    </div>
</section>

@endsection