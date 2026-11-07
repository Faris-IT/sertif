@extends('layouts.app')

@section('title', 'Galeri | PT Solusi Net Nusantara')

@section('content')

<section class="section" style="padding-bottom: 40px;">
    <div class="container">
        <div class="section-head mb-0">
            <span class="section-tag">Galeri</span>
            <h1 class="section-heading">Dokumentasi kegiatan</h1>
            <p class="section-desc">
                Dokumentasi kegiatan dan layanan PT Solusi Net Nusantara.
            </p>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 24px;">
    <div class="container">

        <div class="row g-3">
            @forelse ($galleries as $gallery)
                <div class="col-6 col-md-4">
                    <div class="card-simple">
                        @if ($gallery->image)
                            <img
                                src="{{ asset('storage/' . $gallery->image) }}"
                                class="card-img-top"
                                alt="{{ $gallery->title }}"
                                style="height: 240px;"
                            >
                        @endif

                        <div class="card-body">
                            <h2 class="card-title-sm" style="font-size: 0.95rem;">
                                {{ $gallery->title }}
                            </h2>

                            @if ($gallery->description)
                                <p class="card-text-sm mb-0">
                                    {{ Str::limit($gallery->description, 80) }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5" style="color: var(--muted);">
                    <i class="fa-solid fa-images fa-2x mb-3 d-block" style="opacity: .4;"></i>
                    Belum ada foto galeri.
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $galleries->links() }}
        </div>

    </div>
</section>

@endsection