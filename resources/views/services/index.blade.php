@extends('layouts.app')

@section('title', 'Layanan | PT Solusi Net Nusantara')

@section('content')

<section class="section" style="padding-bottom: 40px;">
    <div class="container">
        <div class="section-head mb-0">
            <span class="section-tag">Katalog</span>
            <h1 class="section-heading">Layanan kami</h1>
            <p class="section-desc">
                Temukan layanan jaringan dan teknologi informasi yang
                sesuai dengan kebutuhan Anda.
            </p>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 24px;">
    <div class="container">

        <div class="row g-4">
            @forelse ($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="card-simple">

                        @if ($service->image)
                            <img
                                src="{{ asset('storage/' . $service->image) }}"
                                class="card-img-top"
                                alt="{{ $service->name }}"
                            >
                        @else
                            <img
                                src="https://placehold.co/600x400/f1f5f9/1e40af?text=Layanan"
                                class="card-img-top"
                                alt="Gambar layanan"
                            >
                        @endif

                        <div class="card-body">
                            <h3 class="card-title-sm">{{ $service->name }}</h3>

                            <p class="card-text-sm">
                                {{ Str::limit($service->description ?? 'Informasi layanan belum tersedia.', 120) }}
                            </p>

                            @if ($service->price !== null)
                                <p class="card-price">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                    <small>/bln</small>
                                </p>
                            @endif

                            <a
                                href="{{ route('services.show', $service) }}"
                                class="btn-outline-custom mt-auto align-self-start"
                            >
                                Detail layanan
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5" style="color: var(--muted);">
                    <i class="fa-solid fa-wifi fa-2x mb-3 d-block" style="opacity: .4;"></i>
                    Belum ada layanan yang tersedia.
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $services->links() }}
        </div>

    </div>
</section>

@endsection