<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::where('is_published', true)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('galleries.index', compact('galleries'));
    }
}