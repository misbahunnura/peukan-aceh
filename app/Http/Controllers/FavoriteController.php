<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()
            ->favoriteProducts()
            ->with(['stall', 'category'])->withAvg('reviews', 'rating')->withCount('reviews')
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('favorites.index', compact('products'));
    }

    /** Tambah atau hapus favorit. Mengembalikan JSON untuk permintaan fetch, atau redirect biasa. */
    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $result = $request->user()->favoriteProducts()->toggle($product->getKey());
        $isFavorite = count($result['attached']) > 0;
        $count = $request->user()->favoriteProducts()->count();

        if ($request->expectsJson()) {
            return response()->json(['favorite' => $isFavorite, 'count' => $count]);
        }

        return back()->with('success', $isFavorite
            ? "\"{$product->name}\" ditambahkan ke favorit."
            : "\"{$product->name}\" dihapus dari favorit.");
    }
}
