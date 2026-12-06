<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Riwayat pesanan milik pengguna. */
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()->withCount('items')->latest()->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('orders.show', ['order' => $order->load('items')]);
    }

    /** Formulir checkout. */
    public function create(Request $request, Cart $cart): View|RedirectResponse
    {
        $items = $cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjangmu masih kosong.');
        }

        return view('orders.checkout', [
            'items' => $items,
            'total' => $cart->total(),
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request, Cart $cart): RedirectResponse
    {
        // Buang spasi, strip, dan kurung dari nomor HP sebelum divalidasi
        $request->merge(['phone' => preg_replace('/[\s\-\.\(\)]+/', '', (string) $request->input('phone'))]);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'regex:/^(\+?62|0)8\d{7,12}$/'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.required' => 'Nama penerima wajib diisi.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'address.min' => 'Alamat terlalu pendek, tulis lengkap supaya kurir tidak tersesat.',
        ]);

        // Rapikan nomor HP ke format 62...
        $phone = preg_replace('/\D+/', '', $data['phone']);
        $data['phone'] = str_starts_with($phone, '0') ? '62'.substr($phone, 1) : $phone;

        $raw = $cart->raw();
        if (! $raw) {
            return redirect()->route('cart.index')->with('error', 'Keranjangmu masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($raw, $data, $request) {
                // Kunci baris produk supaya stok tidak rebutan dengan pembeli lain
                $products = Product::with('stall')->whereIn('id', array_keys($raw))->lockForUpdate()->get()->keyBy('id');

                $lines = [];
                $total = 0;
                foreach ($raw as $id => $qty) {
                    $product = $products->get($id);
                    if (! $product) {
                        throw new \DomainException('Ada produk di keranjang yang sudah tidak tersedia. Periksa keranjangmu lagi.');
                    }
                    if ($product->stock < $qty) {
                        throw new \DomainException("Stok \"{$product->name}\" tinggal {$product->stock}. Ubah jumlahnya di keranjang.");
                    }
                    $lines[] = [$product, $qty];
                    $total += $product->price * $qty;
                }

                $order = Order::create($data + [
                    'code' => Order::newCode(),
                    'user_id' => $request->user()->id,
                    'status' => 'baru',
                    'total' => $total,
                ]);

                foreach ($lines as [$product, $qty]) {
                    $order->items()->create([
                        'product_id' => $product->id,
                        'stall_id' => $product->stall_id,
                        'product_name' => $product->name,
                        'stall_name' => $product->stall->name,
                        'stall_whatsapp' => $product->stall->whatsapp,
                        'unit' => $product->unit,
                        'price' => $product->price,
                        'quantity' => $qty,
                    ]);
                    $product->decrement('stock', $qty);
                }

                return $order;
            });
        } catch (\DomainException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        $cart->clear();

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat. Hubungi lapak lewat WhatsApp supaya pesananmu cepat diproses.');
    }

    /** Pembeli boleh membatalkan selama pesanan masih berstatus baru. */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if ($order->status !== 'baru') {
            return back()->with('error', 'Pesanan yang sudah diproses tidak bisa dibatalkan di sini. Hubungi lapak lewat WhatsApp.');
        }

        static::cancelAndRestock($order);

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    /** Ubah status jadi batal dan kembalikan stok. Dipakai juga oleh admin. */
    public static function cancelAndRestock(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            if ($order->status === 'batal') {
                return;
            }
            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }
            $order->update(['status' => 'batal']);
        });
    }
}
