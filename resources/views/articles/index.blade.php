@extends('layouts.app')

@section('title', 'Artikel dan Informasi')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-primary fw-semibold">ARTIKEL & INFORMASI</span>
            <h1 class="display-6 fw-bold mt-2">Informasi Terbaru</h1>
            <p class="text-muted">
                Berita, informasi, dan artikel seputar layanan perusahaan.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-sm">
                        @if ($article->image)
                            <img
                                src="{{ asset('storage/' . $article->image) }}"
                                class="card-img-top"
                                alt="{{ $article->title }}"
                                style="height: 220px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body d-flex flex-column">
                            <p class="small text-muted mb-2">
                                {{ $article->created_at->format('d M Y') }}
                            </p>

                            <h2 class="h5 fw-bold">
                                {{ $article->title }}
                            </h2>

                            <p class="text-muted">
                                {{ $article->excerpt }}
                            </p>

                            <a
                                href="{{ route('articles.show', $article->slug) }}"
                                class="btn btn-outline-primary mt-auto align-self-start"
                            >
                                Baca Selengkapnya
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h2 class="h5">Belum ada artikel</h2>
                    <p class="text-muted">Artikel yang dipublikasikan akan tampil di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $articles->links() }}
        </div>
    </div>
</section>
@endsection