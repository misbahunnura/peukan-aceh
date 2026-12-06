<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Stall;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'categories' => Category::withCount('products')->get(),
            'featured' => Product::with(['stall', 'category'])->withAvg('reviews', 'rating')->withCount('reviews')->where('is_featured', true)->latest()->take(9)->get(),
            'stalls' => Stall::withCount('products')->get(),
            'regions' => Stall::whereNotNull('region')->where('region', '!=', '')
                ->withCount('products')->get()
                ->groupBy('region')
                ->map(fn ($g) => $g->sum('products_count'))
                ->sortDesc(),
            'heroImage' => ($h = Setting::get('hero_image')) ? asset('storage/'.$h) : null,
            'totalProducts' => Product::count(),
            'totalStalls' => Stall::count(),
        ]);
    }
}