<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Simpan ulasan baru, atau perbarui ulasan milik sendiri untuk produk yang sama. */
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih bintang dulu, 1 sampai 5.',
            'rating.between' => 'Bintang harus antara 1 sampai 5.',
            'comment.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $product->id],
            ['rating' => $data['rating'], 'comment' => trim((string) ($data['comment'] ?? '')) ?: null],
        );

        return redirect()->to(route('products.show', $product).'#ulasan')->with('success', 'Terima kasih, ulasanmu tersimpan.');
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id || $request->user()->is_admin, 403);

        $slug = $review->product->slug;
        $review->delete();

        return redirect()->to(route('products.show', $slug).'#ulasan')->with('success', 'Ulasan dihapus.');
    }
}
