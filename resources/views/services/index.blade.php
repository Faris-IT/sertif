@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara')

@section('content')

    <section class="section" style="padding-bottom: 40px;">
        <div class="container">
            <div class="section-head mb-0">
                <h1 class="section-heading">Layanan kami</h1>
                <p class="section-desc">
                    Temukan layanan jaringan dan teknologi informasi yang
                    sesuai dengan kebutuhan Anda.
                </p>
            </div>
        </div>
    </section>

    <section class="pb-4">
        <div class="container">
            <form action="{{ route('services.index') }}" method="GET">
                <div class="input-group" style="max-width: 480px; margin: 0 auto;">
                    <input type="search" name="search" class="form-control" placeholder="Cari layanan..."
                        value="{{ $search ?? request('search') }}">

                    <button class="btn-primary-custom" type="submit" style="border-radius: 0;">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('services.index') }}" class="btn-outline-custom" style="border-radius: 0;">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="section" style="padding-top: 24px;">
        <div class="container">

            <div class="row g-4">
                @forelse ($services as $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-simple">

                            @if ($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top"
                                    alt="{{ $service->name }}">
                            @endif

                            <div class="card-body">
                                <h3 class="card-title-sm">{{ $service->name }}</h3>

                                @if ($service->speed > 0)
                                    <p style="margin-bottom: 8px;">
                                        {{ $service->speed }} Mbps
                                    </p>
                                @endif

                                <p class="card-text-sm">
                                    {{ Str::limit($service->description ?? 'Informasi layanan belum tersedia.', 120) }}
                                </p>

                                @if ($service->price !== null)
                                    <p class="card-price">
                                        Rp {{ number_format($service->price, 0, ',', '.') }}
                                        <small>/bln</small>
                                    </p>
                                @endif

                                <a href="{{ route('services.show', $service) }}"
                                    class="btn-outline-custom mt-auto align-self-start">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5" style="color: var(--muted);">
                        @if (request('search'))
                            Tidak ada layanan yang cocok dengan pencarian
                            "<strong>{{ request('search') }}</strong>"
                        @else
                            Belum ada layanan yang tersedia
                        @endif
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $services->links() }}
            </div>

        </div>
    </section>

@endsection