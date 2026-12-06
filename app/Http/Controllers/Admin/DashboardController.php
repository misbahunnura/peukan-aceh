<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Stall;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalStalls' => Stall::count(),
            'totalCategories' => Category::count(),
            'newOrders' => Order::where('status', 'baru')->count(),
            'totalOrders' => Order::count(),
            'featuredCount' => Product::where('is_featured', true)->count(),
            'lowStock' => Product::with('stall')->where('stock', '<=', 5)->orderBy('stock')->take(6)->get(),
            'latest' => Product::with(['stall', 'category'])->latest()->take(5)->get(),
        ]);
    }
}
