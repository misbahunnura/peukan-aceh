<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OrderController as CustomerOrderController;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        return view('admin.orders.index', [
            'orders' => Order::with('user')->withCount('items')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w
                    ->where('code', 'like', "%{$t}%")->orWhere('customer_name', 'like', "%{$t}%")))
                ->latest()->paginate(15)->withQueryString(),
            'counts' => Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'activeStatus' => $status,
            'search' => $request->query('q'),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load(['items', 'user'])]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        if ($order->status === 'batal') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak bisa diubah lagi.');
        }

        if ($data['status'] === 'batal') {
            CustomerOrderController::cancelAndRestock($order); // stok dikembalikan
        } else {
            $order->update(['status' => $data['status']]);
        }

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
