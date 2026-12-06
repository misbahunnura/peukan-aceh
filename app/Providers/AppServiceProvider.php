<?php

namespace App\Providers;

use App\Support\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Daftar id produk favorit milik pengguna yang sedang login (dihitung sekali per permintaan).
        $this->app->scoped('favorite.ids', function () {
            return auth()->check()
                ? auth()->user()->favoriteProducts()->pluck('products.id')->all()
                : [];
        });

        // Keranjang belanja (sesi) dipakai bersama di semua halaman
        $this->app->scoped(Cart::class, fn ($app) => new Cart($app['session.store']));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Tampilan nomor halaman bertema Peukan Pidie (resources/views/pagination/aceh.blade.php)
        Paginator::defaultView('pagination.aceh');
    }
}
