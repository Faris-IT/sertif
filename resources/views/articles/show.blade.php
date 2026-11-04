@extends('layouts.app')

@section('title', $article->title)

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <a href="{{ route('articles.index') }}" class="text-decoration-none">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Artikel
                </a>

                <article class="mt-4">
                    <p class="text-muted">
                        {{ $article->created_at->format('d M Y') }}
                    </p>

                    <h1 class="display-6 fw-bold mb-4">
                        {{ $article->title }}
                    </h1>

                    @if ($article->image)
                        <img
                            src="{{ asset('storage/' . $article->image) }}"
                            alt="{{ $article->title }}"
                            class="img-fluid rounded-4 mb-4 w-100"
                            style="max-height: 480px; object-fit: cover;"
                        >
                    @endif

                    @if ($article->excerpt)
                        <p class="lead text-muted">
                            {{ $article->excerpt }}
                        </p>
                    @endif

                    <div class="article-content">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection