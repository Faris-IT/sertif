@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara')

@section('description', Str::limit($article->excerpt ?? strip_tags($article->content), 160))

@section('content')

    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <a href="{{ route('articles.index') }}" class="btn-outline-custom mb-4"
                        style="padding: 8px 16px; font-size: 0.85rem;">
                        Kembali
                    </a>

                    <article>
                        <p style="color: var(--muted); font-size: 0.85rem; margin: 0 0 12px;">
                            {{ $article->created_at->format('d M Y') }}
                        </p>

                        <h1 class="section-heading" style="margin-bottom: 24px;">
                            {{ $article->title }}
                        </h1>

                        @if ($article->image)
                            <div class="hero-image-wrap mb-4">
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                    style="max-height: 500px; object-fit: cover;">
                            </div>
                        @endif

                        <div style="line-height: 1.8; margin-bottom: 28px;">
                            {!! nl2br(e($article->content)) !!}
                        </div>

                        @if ($article->excerpt)
                            <p>
                                {{ $article->excerpt }}
                            </p>
                        @endif

                    </article>

                </div>
            </div>
        </div>
    </section>

@endsection