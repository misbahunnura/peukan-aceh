<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Cart $cart): View
    {
        return view('cart.index', [
            'items' => $cart->items(),
            'total' => $cart->total(),
        ]);
    }

    public function add(Request $request, Cart $cart, Product $product): RedirectResponse
    {
        $qty = max(1, min(Cart::MAX_QTY, (int) $request->input('quantity', 1)));

        if ($product->stock < 1) {
            return back()->with('error', "\"{$product->name}\" sedang habis.");
        }

        $cart->add($product, $qty);

        return back()->with('success', "\"{$product->name}\" masuk keranjang.")->with('cart_added', true);
    }

    public function update(Request $request, Cart $cart, Product $product): RedirectResponse
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:'.Cart::MAX_QTY]]);
        $cart->set($product, (int) $request->input('quantity'));

        return redirect()->route('cart.index');
    }

    public function remove(Cart $cart, Product $product): RedirectResponse
    {
        $cart->remove($product);

        return redirect()->route('cart.index')->with('success', "\"{$product->name}\" dihapus dari keranjang.");
    }
}
