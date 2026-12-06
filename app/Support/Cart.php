<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Keranjang belanja yang disimpan di sesi: [product_id => jumlah].
 * Pengunjung yang belum login juga boleh mengisi keranjang; login baru diminta saat checkout.
 */
class Cart
{
    private const KEY = 'cart';
    public const MAX_QTY = 99;

    public function __construct(private Session $session)
    {
    }

    /** @return array<int,int> */
    public function raw(): array
    {
        return array_filter((array) $this->session->get(self::KEY, []), fn ($q) => $q > 0);
    }

    /** Jumlah total barang (untuk lencana di menu). */
    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function add(Product $product, int $qty = 1): void
    {
        $this->set($product, ($this->raw()[$product->id] ?? 0) + $qty);
    }

    public function set(Product $product, int $qty): void
    {
        $cart = $this->raw();
        $qty = min($qty, self::MAX_QTY, max(0, $product->stock));

        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $qty;
        }

        $this->session->put(self::KEY, $cart);
    }

    public function remove(Product $product): void
    {
        $cart = $this->raw();
        unset($cart[$product->id]);
        $this->session->put(self::KEY, $cart);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
    }

    /**
     * Isi keranjang dengan data produk terbaru dari database.
     * Produk yang sudah dihapus dibuang; jumlah dibatasi stok yang ada.
     *
     * @return Collection<int,array{product:Product,quantity:int,subtotal:int}>
     */
    public function items(): Collection
    {
        $raw = $this->raw();
        if (! $raw) {
            return collect();
        }

        $products = Product::with('stall')->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->map(function ($qty, $id) use ($products) {
                $product = $products->get($id);
                if (! $product) {
                    return null;
                }
                $qty = min($qty, max(0, $product->stock));

                return ['product' => $product, 'quantity' => $qty, 'subtotal' => $qty * $product->price];
            })
            ->filter()
            ->values();
    }

    public function total(): int
    {
        return (int) $this->items()->sum('subtotal');
    }
}
