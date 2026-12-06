@extends('layouts.app')

@section('title', 'Pesanan '.$order->code)

@section('content')
    @php $byStall = $order->items->groupBy('stall_name'); @endphp

    <a href="{{ route('orders.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-aceh-emerald hover:text-aceh-gold"><span aria-hidden="true">←</span> Semua pesanan</a>

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.2em] text-aceh-emerald">Pesanan</p>
            <h1 class="mt-1 font-display text-3xl font-extrabold tracking-tight text-aceh-charcoal sm:text-4xl">{{ $order->code }}</h1>
            <p class="mt-1 text-sm text-stone-500">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
        </div>
        <span class="rounded-full px-4 py-1.5 text-sm font-bold {{ $order->status_class }}">{{ $order->status_label }}</span>
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_360px] lg:gap-10">
        <div class="space-y-5">
            @foreach ($byStall as $stallName => $lines)
                @php
                    $wa = $lines->first()->stall_whatsapp;
                    $subtotal = $lines->sum(fn ($l) => $l->price * $l->quantity);
                    $text = "Halo {$stallName}, saya {$order->customer_name} mau konfirmasi pesanan {$order->code}:\n"
                        .$lines->map(fn ($l) => "- {$l->product_name} x{$l->quantity} ({$l->unit})")->implode("\n")
                        ."\nSubtotal: Rp ".number_format($subtotal, 0, ',', '.')
                        ."\nAlamat: {$order->address}"
                        .($order->note ? "\nCatatan: {$order->note}" : '')
                        ."\nMohon info ongkir dan cara pembayarannya. Terima kasih.";
                @endphp
                <section class="rounded-2xl bg-white p-5 ring-1 ring-[#e9e4d8]">
                    <h2 class="font-display text-xl font-bold text-aceh-charcoal">{{ $stallName }}</h2>
                    <ul class="mt-3 divide-y divide-[#eeeae2] text-sm">
                        @foreach ($lines as $line)
                            <li class="flex items-start justify-between gap-3 py-3">
                                <span class="min-w-0">
                                    @if ($line->product)
                                        <a href="{{ route('products.show', $line->product) }}" class="block font-semibold text-aceh-charcoal hover:text-aceh-emerald">{{ $line->product_name }}</a>
                                    @else
                                        <span class="block font-semibold text-aceh-charcoal">{{ $line->product_name }}</span>
                                    @endif
                                    <span class="block text-xs text-stone-500">{{ $line->quantity }} × Rp {{ number_format($line->price, 0, ',', '.') }} / {{ $line->unit }}</span>
                                </span>
                                <span class="shrink-0 font-semibold">Rp {{ number_format($line->price * $line->quantity, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="flex items-baseline justify-between border-t border-[#eeeae2] pt-3 text-sm">
                        <span class="text-stone-500">Subtotal lapak</span>
                        <span class="font-bold text-aceh-emerald">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if ($wa && $order->status !== 'batal')
                        <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode($text) }}" target="_blank" rel="noopener"
                           class="mt-4 flex w-full items-center justify-center gap-2 rounded-full bg-[#1f8f4e] px-5 py-3 text-sm font-bold text-white hover:bg-[#1a7a42]">
                            Konfirmasi ke {{ $stallName }} via WhatsApp
                        </a>
                    @endif
                </section>
            @endforeach
        </div>

        <aside class="space-y-4">
            <div class="rounded-2xl bg-aceh-emerald p-6 text-white">
                <div class="flex items-baseline justify-between">
                    <span class="text-sm">Total</span>
                    <span class="font-display text-3xl font-extrabold text-aceh-gold">{{ $order->rupiah }}</span>
                </div>
                <p class="mt-2 text-xs text-white/60">Belum termasuk ongkir.</p>
            </div>
            <div class="rounded-2xl bg-white p-5 text-sm ring-1 ring-[#e9e4d8]">
                <h2 class="font-bold text-aceh-charcoal">Dikirim ke</h2>
                <p class="mt-2 font-semibold">{{ $order->customer_name }}</p>
                <p class="text-stone-600">+{{ $order->phone }}</p>
                <p class="mt-2 whitespace-pre-line text-stone-600">{{ $order->address }}</p>
                @if ($order->note)
                    <p class="mt-3 border-t border-[#eeeae2] pt-3 text-stone-600"><span class="font-semibold text-aceh-charcoal">Catatan:</span> {{ $order->note }}</p>
                @endif
            </div>
            @if ($order->status === 'baru')
                <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    <button type="submit" class="w-full rounded-full border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-700 hover:bg-red-50">Batalkan pesanan</button>
                </form>
            @endif
        </aside>
    </div>
@endsection
