@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')
    @php
        $chip = 'inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition';
        $on = 'border-aceh-emerald bg-aceh-emerald text-white';
        $off = 'border-[#e0dacb] bg-white text-stone-600 hover:border-aceh-gold';
    @endphp

    <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">Kelola</p>
    <h1 class="mt-1 font-display text-3xl font-medium sm:text-4xl">Pesanan</h1>

    <div class="no-scrollbar mt-5 flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.pesanan.index', array_filter(['q' => $search])) }}" class="{{ $chip }} {{ ! $activeStatus ? $on : $off }}">Semua <span class="text-xs opacity-70">{{ $counts->sum() }}</span></a>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <a href="{{ route('admin.pesanan.index', array_filter(['status' => $key, 'q' => $search])) }}" class="{{ $chip }} {{ $activeStatus === $key ? $on : $off }}">{{ $label }} <span class="text-xs opacity-70">{{ $counts[$key] ?? 0 }}</span></a>
        @endforeach
    </div>

    <form method="GET" class="mt-4 flex max-w-md gap-2">
        @if ($activeStatus)<input type="hidden" name="status" value="{{ $activeStatus }}">@endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode atau nama penerima" class="min-w-0 flex-1 rounded-full border border-[#e0dacb] bg-white px-4 py-2.5 text-sm focus:border-aceh-emerald focus:outline-none">
        <button class="rounded-full bg-aceh-emerald px-5 text-sm font-semibold text-white">Cari</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-[#e9e4d8] bg-white shadow-sm">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-aceh-sage/40 text-[11px] uppercase tracking-wider text-stone-600">
                <tr><th class="px-5 py-3 font-semibold">Kode</th><th class="px-5 py-3 font-semibold">Penerima</th><th class="px-5 py-3 font-semibold">Total</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3 font-semibold">Tanggal</th></tr>
            </thead>
            <tbody class="divide-y divide-[#eeeae2]">
                @forelse ($orders as $order)
                    <tr class="hover:bg-aceh-ivory/60">
                        <td class="px-5 py-3 font-semibold"><a href="{{ route('admin.pesanan.show', $order) }}" class="text-aceh-emerald hover:text-aceh-gold">{{ $order->code }}</a></td>
                        <td class="px-5 py-3">{{ $order->customer_name }}<span class="block text-xs text-stone-500">{{ $order->items_count }} jenis produk</span></td>
                        <td class="px-5 py-3 font-semibold text-aceh-emerald">{{ $order->rupiah }}</td>
                        <td class="px-5 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $order->status_class }}">{{ $order->status_label }}</span></td>
                        <td class="px-5 py-3 text-stone-500">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-stone-500">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
