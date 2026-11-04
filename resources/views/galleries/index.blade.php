@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-primary fw-semibold">GALERI</span>
            <h1 class="display-6 fw-bold mt-2">Dokumentasi Kegiatan</h1>
            <p class="text-muted">
                Dokumentasi kegiatan dan layanan PT Solusi Net Nusantara.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($galleries as $gallery)
                <div class="col-6 col-md-4">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        @if ($gallery->image)
                            <img
                                src="{{ asset('storage/' . $gallery->image) }}"
                                alt="{{ $gallery->title }}"
                                class="w-100"
                                style="height: 250px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body">
                            <h2 class="h6 fw-bold mb-1">
                                {{ $gallery->title }}
                            </h2>

                            @if ($gallery->description)
                                <p class="small text-muted mb-0">
                                    {{ $gallery->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h2 class="h5">Belum ada foto galeri</h2>
                    <p class="text-muted">Foto yang dipublikasikan akan tampil di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $galleries->links() }}
        </div>
    </div>
</section>
@endsection