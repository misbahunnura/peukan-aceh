<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stall;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['stall', 'category'])->withAvg('reviews', 'rating')->withCount('reviews')
            ->when($request->query('kategori'), function ($q, $slug) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
            })
            ->when($request->query('daerah'), function ($q, $region) {
                $q->whereHas('stall', fn ($s) => $s->where('region', $region));
            })
            ->when($request->query('q'), function ($q, $term) {
                $q->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")
                      ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::all(),
            'activeCategory' => $request->query('kategori'),
            'search' => $request->query('q'),
            'regions' => Stall::whereNotNull('region')->where('region', '!=', '')->distinct()->orderBy('region')->pluck('region'),
            'activeRegion' => $request->query('daerah'),
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['stall', 'category'])->loadAvg('reviews', 'rating')->loadCount('reviews');

        $reviews = $product->reviews()->with('user:id,name')->latest()->take(20)->get();
        $myReview = auth()->check() ? $product->reviews()->where('user_id', auth()->id())->first() : null;
        $breakdown = $product->reviews()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');

        $related = Product::with('stall')->withAvg('reviews', 'rating')->withCount('reviews')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related', 'reviews', 'myReview', 'breakdown'));
    }
}