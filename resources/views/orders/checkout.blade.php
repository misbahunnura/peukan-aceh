@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    @php
        $field = 'mt-2 w-full rounded-xl border border-[#e0dacb] bg-white px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20';
        $label = 'text-xs font-semibold uppercase tracking-wider text-stone-600';
    @endphp

    <a href="{{ route('cart.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-aceh-emerald hover:text-aceh-gold"><span aria-hidden="true">←</span> Kembali ke keranjang</a>
    <h1 class="font-display text-4xl font-extrabold tracking-tight text-aceh-charcoal sm:text-5xl">Checkout</h1>

    @if ($errors->any())
        <div role="alert" class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <p class="font-semibold">Ada isian yang perlu diperbaiki:</p>
            <ul class="mt-2 list-inside list-disc space-y-0.5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_380px] lg:gap-10">
        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-5 rounded-2xl bg-white p-6 ring-1 ring-[#e9e4d8] sm:p-8">
            @csrf
            <h2 class="font-display text-2xl text-aceh-charcoal">Data pengiriman</h2>
            <div>
                <label for="customer_name" class="{{ $label }}">Nama penerima</label>
                <input id="customer_name" name="customer_name" type="text" required maxlength="120" autocomplete="name" value="{{ old('customer_name', $user->name) }}" class="{{ $field }}">
            </div>
            <div>
                <label for="phone" class="{{ $label }}">Nomor HP / WhatsApp</label>
                <input id="phone" name="phone" type="tel" required inputmode="tel" autocomplete="tel" placeholder="081234567890" value="{{ old('phone') }}" class="{{ $field }}">
            </div>
            <div>
                <label for="address" class="{{ $label }}">Alamat lengkap</label>
                <textarea id="address" name="address" rows="3" required maxlength="500" autocomplete="street-address" placeholder="Nama jalan, gampong, kecamatan, kota, kode pos" class="{{ $field }}">{{ old('address') }}</textarea>
            </div>
            <div>
                <label for="note" class="{{ $label }}">Catatan (opsional)</label>
                <textarea id="note" name="note" rows="2" maxlength="500" placeholder="Contoh: kopi digiling halus" class="{{ $field }}">{{ old('note') }}</textarea>
            </div>
            <button type="submit" class="w-full rounded-full bg-aceh-emerald px-6 py-4 text-sm font-bold text-white shadow-lg shadow-aceh-emerald/15 hover:bg-[#1D5948]">Buat pesanan</button>
            <p class="text-center text-xs text-stone-500">Pembayaran dan ongkir disepakati langsung dengan lapak lewat WhatsApp setelah pesanan dibuat.</p>
        </form>

        <aside class="rounded-2xl bg-aceh-emerald p-6 text-white lg:sticky lg:top-28">
            <h2 class="font-display text-2xl font-bold">Pesananmu</h2>
            <ul class="mt-4 divide-y divide-white/15 text-sm">
                @foreach ($items as $row)
                    <li class="flex items-start justify-between gap-3 py-3">
                        <span class="min-w-0"><span class="block truncate font-semibold">{{ $row['product']->name }}</span><span class="block text-xs text-white/60">{{ $row['quantity'] }} × {{ $row['product']->rupiah }} · {{ $row['product']->stall->name }}</span></span>
                        <span class="shrink-0 font-semibold">Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3 flex items-baseline justify-between border-t border-white/20 pt-4">
                <span class="text-sm">Total</span>
                <span class="font-display text-3xl font-extrabold text-aceh-gold">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </aside>
    </div>
@endsection
