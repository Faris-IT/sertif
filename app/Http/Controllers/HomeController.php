<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        $services = Service::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('products', 'services'));
    }
}