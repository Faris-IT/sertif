@extends('layouts.app')

@section('title', 'Artikel | PT Solusi Net Nusantara')

@section('content')

<section class="section" style="padding-bottom: 40px;">
    <div class="container">
        <div class="section-head mb-0">
            <span class="section-tag">Artikel</span>
            <h1 class="section-heading">Informasi terbaru</h1>
            <p class="section-desc">
                Berita, informasi, dan artikel seputar layanan perusahaan.
            </p>
        </div>
    </div>
</section>

<section class="pb-4">
    <div class="container">
        <form action="{{ route('articles.index') }}" method="GET">
            <div class="input-group" style="max-width: 480px; margin: 0 auto;">
                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Cari artikel..."
                    value="{{ $search ?? request('search') }}"
                >

                <button class="btn-primary-custom" type="submit" style="border-radius: 0;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

                @if (request('search'))
                    <a href="{{ route('articles.index') }}" class="btn-outline-custom" style="border-radius: 0;">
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
            @forelse ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <article class="card-simple">
                        @if ($article->image)
                            <img
                                src="{{ asset('storage/' . $article->image) }}"
                                class="card-img-top"
                                alt="{{ $article->title }}"
                            >
                        @endif

                        <div class="card-body">
                            <p style="font-size: 0.8rem; color: var(--muted); margin: 0 0 8px;">
                                {{ $article->created_at->format('d M Y') }}
                            </p>

                            <h2 class="card-title-sm">{{ $article->title }}</h2>

                            <p class="card-text-sm">
                                {{ Str::limit($article->excerpt ?? strip_tags($article->content), 110) }}
                            </p>

                            <a
                                href="{{ route('articles.show', $article->slug) }}"
                                class="btn-outline-custom mt-auto align-self-start"
                            >
                                Baca
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5" style="color: var(--muted);">
                    <i class="fa-solid fa-newspaper fa-2x mb-3 d-block" style="opacity: .4;"></i>
                    Belum ada artikel yang dipublikasikan.
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $articles->links() }}
        </div>

    </div>
</section>

@endsection