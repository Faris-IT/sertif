@extends('layouts.app')

@section('title', $service->name . ' | PT Solusi Net Nusantara')

@section('description', Str::limit(
    $service->description ?? 'Detail layanan PT Solusi Net Nusantara.',
    160
))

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
                    <a href="{{ route('services.index') }}">Layanan</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    {{ $service->name }}
                </li>

            </ol>
        </nav>


        <div class="row g-5 align-items-start">

            {{-- SERVICE IMAGE --}}
            <div class="col-lg-6">

                @if ($service->image)
                    <img
                        src="{{ asset('storage/' . $service->image) }}"
                        class="img-fluid rounded-4 shadow-sm w-100"
                        alt="{{ $service->name }}"
                    >
                @else
                    <img
                        src="https://placehold.co/800x600/e5f2ff/0759a5?text=Layanan"
                        class="img-fluid rounded-4 shadow-sm w-100"
                        alt="Gambar layanan belum tersedia"
                    >
                @endif

            </div>


            {{-- SERVICE INFORMATION --}}
            <div class="col-lg-6">

                <span class="badge text-bg-primary mb-3">
                    Layanan
                </span>

                <h1 class="fw-bold mb-3" style="color: #10243a;">
                    {{ $service->name }}
                </h1>

                @if ($service->price !== null)
                    <h3 class="fw-bold text-primary mb-4">
                        Rp {{ number_format($service->price, 0, ',', '.') }}
                    </h3>
                @endif

                <div class="text-secondary mb-4">
                    {!! nl2br(e(
                        $service->description ?? 'Informasi layanan belum tersedia.'
                    )) !!}
                </div>

                <div class="d-flex flex-wrap gap-3">

                    @auth
                        <a
                            href="{{ route('subscriptions.create', $service) }}"
                            class="btn-primary-custom"
                        >
                            Ajukan Layanan
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="btn-primary-custom"
                        >
                            Login untuk Mengajukan
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    @endauth

                    <a
                        href="{{ route('services.index') }}"
                        class="btn btn-outline-secondary px-4 py-3"
                    >
                        Kembali ke Layanan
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