<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->query('search');

        $articles = \App\Models\Article::query()
            ->where('is_published', true)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('articles.index', compact('articles', 'search'));
    }

    public function show(Article $article)
    {
        abort_unless($article->is_published, 404);

        return view('articles.show', compact('article'));
    }
}