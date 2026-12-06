@extends('layouts.app')

@section('title', 'Pesanan '.$order->code)

@section('content')
    <a href="{{ route('admin.pesanan.index') }}" class="text-xs font-semibold uppercase tracking-[.14em] text-aceh-emerald hover:text-aceh-gold">← Semua pesanan</a>

    <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-3xl font-medium sm:text-4xl">{{ $order->code }}</h1>
            <p class="mt-1 text-sm text-stone-500">{{ $order->created_at->translatedFormat('d F Y, H:i') }} · akun {{ $order->user->email ?? '-' }}</p>
        </div>
        <span class="rounded-full px-4 py-1.5 text-sm font-bold {{ $order->status_class }}">{{ $order->status_label }}</span>
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_340px]">
        <div class="overflow-x-auto rounded-2xl border border-[#e9e4d8] bg-white shadow-sm">
            <table class="w-full min-w-[520px] text-left text-sm">
                <thead class="bg-aceh-sage/40 text-[11px] uppercase tracking-wider text-stone-600">
                    <tr><th class="px-5 py-3 font-semibold">Produk</th><th class="px-5 py-3 font-semibold">Lapak</th><th class="px-5 py-3 text-right font-semibold">Jml</th><th class="px-5 py-3 text-right font-semibold">Subtotal</th></tr>
                </thead>
                <tbody class="divide-y divide-[#eeeae2]">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $item->product_name }}<span class="block text-xs font-normal text-stone-500">Rp {{ number_format($item->price, 0, ',', '.') }} / {{ $item->unit }}</span></td>
                            <td class="px-5 py-3">{{ $item->stall_name }}</td>
                            <td class="px-5 py-3 text-right">{{ $item->quantity }}</td>
                            <td class="px-5 py-3 text-right font-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="border-t border-[#e9e4d8] bg-aceh-ivory/60"><td colspan="3" class="px-5 py-3 text-right font-semibold">Total</td><td class="px-5 py-3 text-right font-display text-lg font-bold text-aceh-emerald">{{ $order->rupiah }}</td></tr></tfoot>
            </table>
        </div>

        <div class="space-y-4">
            <div class="rounded-2xl border border-[#e9e4d8] bg-white p-5 text-sm shadow-sm">
                <h2 class="font-semibold">Penerima</h2>
                <p class="mt-2 font-medium">{{ $order->customer_name }}</p>
                <a href="https://wa.me/{{ $order->phone }}" target="_blank" rel="noopener" class="text-aceh-emerald hover:text-aceh-gold">+{{ $order->phone }} ↗</a>
                <p class="mt-2 whitespace-pre-line text-stone-600">{{ $order->address }}</p>
                @if ($order->note)<p class="mt-3 border-t border-[#eeeae2] pt-3 text-stone-600"><span class="font-semibold text-aceh-charcoal">Catatan:</span> {{ $order->note }}</p>@endif
            </div>

            @if ($order->status !== 'batal')
                <form action="{{ route('admin.pesanan.update', $order) }}" method="POST" class="rounded-2xl border border-[#e9e4d8] bg-white p-5 shadow-sm"
                      onsubmit="return this.status.value !== 'batal' || confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.')">
                    @csrf @method('PUT')
                    <label for="status" class="text-xs font-semibold uppercase tracking-wider text-stone-600">Ubah status</label>
                    <select id="status" name="status" class="mt-2 w-full rounded-xl border border-[#e0dacb] bg-white px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none">
                        @foreach (\App\Models\Order::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="mt-3 w-full rounded-full bg-aceh-emerald px-5 py-3 text-sm font-semibold text-white hover:bg-[#1D5948]">Simpan status</button>
                    <p class="mt-2 text-xs text-stone-500">Membatalkan pesanan mengembalikan stok produk.</p>
                </form>
            @endif
        </div>
    </div>
@endsection
