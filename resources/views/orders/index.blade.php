@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    <section class="pb-6 pt-1 sm:pb-8">
        <h1 class="font-display text-4xl font-extrabold tracking-tight text-aceh-charcoal sm:text-5xl">Pesanan Saya</h1>
        <p class="mt-2 text-sm text-stone-500">Riwayat semua pesananmu.</p>
    </section>

    @if ($orders->isEmpty())
        <div class="rounded-3xl border border-[#e9e4d8] bg-white px-6 py-14 text-center">
            <p class="font-display text-2xl font-bold text-aceh-charcoal">Belum ada pesanan</p>
            <p class="mt-2 text-sm text-stone-500">Pesanan yang kamu buat akan muncul di sini.</p>
            <a href="{{ route('products.index') }}" class="mt-6 inline-flex rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white">Mulai belanja</a>
        </div>
    @else
        <ul class="space-y-3">
            @foreach ($orders as $order)
                <li>
                    <a href="{{ route('orders.show', $order) }}" class="flex items-center justify-between gap-4 rounded-2xl bg-white p-5 ring-1 ring-[#e9e4d8] transition hover:ring-aceh-gold/60">
                        <span class="min-w-0">
                            <span class="block font-display text-lg font-bold text-aceh-charcoal">{{ $order->code }}</span>
                            <span class="mt-0.5 block text-xs text-stone-500">{{ $order->created_at->translatedFormat('d M Y, H:i') }} · {{ $order->items_count }} jenis produk</span>
                        </span>
                        <span class="shrink-0 text-right">
                            <span class="block font-bold text-aceh-emerald">{{ $order->rupiah }}</span>
                            <span class="mt-1 inline-block rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $order->status_class }}">{{ $order->status_label }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="mt-8">{{ $orders->links() }}</div>
    @endif
@endsection
