@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <section class="pb-5 pt-1 sm:pb-8">
        <h1 class="font-display text-4xl font-extrabold tracking-tight text-aceh-charcoal sm:text-5xl">Keranjang</h1>
        <p class="mt-2 text-sm text-stone-500">Periksa pesananmu sebelum checkout.</p>
    </section>

    @if ($items->isEmpty())
        <div class="rounded-3xl border border-[#e9e4d8] bg-white px-6 py-14 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-aceh-sage/60 text-2xl" aria-hidden="true">🛒</span>
            <p class="mt-5 font-display text-2xl font-bold text-aceh-charcoal">Keranjangmu masih kosong</p>
            <p class="mt-2 text-sm text-stone-500">Pilih produk khas Pidie favoritmu, lalu tambahkan ke sini.</p>
            <a href="{{ route('products.index') }}" class="mt-6 inline-flex rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white">Jelajahi produk</a>
        </div>
    @else
        <div class="grid items-start gap-6 lg:grid-cols-[1fr_360px] lg:gap-10">
            <ul class="space-y-3">
                @foreach ($items as $row)
                    @php $p = $row['product']; @endphp
                    <li class="flex gap-4 rounded-2xl bg-white p-4 ring-1 ring-[#e9e4d8]">
                        <a href="{{ route('products.show', $p) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-aceh-emerald sm:h-24 sm:w-24">
                            @if ($p->image_url)
                                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="flex h-full w-full items-center justify-center font-display text-2xl font-bold text-aceh-gold">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($p->name, 0, 1)) }}</span>
                            @endif
                        </a>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('products.show', $p) }}" class="line-2 font-display text-lg font-bold leading-snug text-aceh-charcoal hover:text-aceh-emerald">{{ $p->name }}</a>
                            <p class="mt-0.5 truncate text-xs text-stone-500">{{ $p->stall->name }}</p>
                            <p class="mt-1 text-sm font-bold text-aceh-emerald">{{ $p->rupiah }} <span class="text-xs font-normal text-stone-500">/ {{ $p->unit }}</span></p>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                <form action="{{ route('cart.update', $p) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <label for="q{{ $p->id }}" class="sr-only">Jumlah {{ $p->name }}</label>
                                    <input id="q{{ $p->id }}" type="number" name="quantity" value="{{ $row['quantity'] }}" min="0" max="{{ min($p->stock, 99) }}" inputmode="numeric"
                                           class="w-16 rounded-full border border-[#e0dacb] bg-white px-2 py-1.5 text-center text-sm font-semibold focus:border-aceh-emerald focus:outline-none">
                                    <button type="submit" class="rounded-full border border-aceh-emerald/30 px-3 py-1.5 text-xs font-semibold text-aceh-emerald hover:bg-aceh-sage">Ubah</button>
                                </form>
                                <p class="font-display text-lg font-bold text-aceh-charcoal">Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</p>
                            </div>
                            @if ($row['quantity'] >= $p->stock)
                                <p class="mt-2 text-[11px] font-medium text-amber-700">Jumlah maksimal sesuai stok ({{ $p->stock }}).</p>
                            @endif
                        </div>
                        <form action="{{ route('cart.remove', $p) }}" method="POST" class="shrink-0">
                            @csrf @method('DELETE')
                            <button type="submit" aria-label="Hapus {{ $p->name }} dari keranjang" title="Hapus"
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-stone-400 hover:bg-red-50 hover:text-red-600">
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <aside class="rounded-2xl bg-aceh-emerald p-6 text-white shadow-xl shadow-aceh-emerald/15 lg:sticky lg:top-28">
                <h2 class="font-display text-2xl font-bold">Ringkasan</h2>
                <dl class="mt-5 space-y-2 text-sm text-white/80">
                    <div class="flex justify-between"><dt>Jumlah barang</dt><dd>{{ $items->sum('quantity') }}</dd></div>
                    <div class="flex justify-between"><dt>Ongkir</dt><dd>Disepakati dengan lapak</dd></div>
                </dl>
                <div class="mt-4 flex items-baseline justify-between border-t border-white/20 pt-4">
                    <span class="text-sm">Total</span>
                    <span class="font-display text-3xl font-extrabold text-aceh-gold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                @auth
                    <a href="{{ route('checkout.create') }}" class="mt-6 flex w-full items-center justify-center rounded-full bg-aceh-gold px-6 py-4 text-sm font-bold text-aceh-emerald hover:bg-[#E8C77E]">Lanjut checkout →</a>
                @else
                    <a href="{{ route('checkout.create') }}" class="mt-6 flex w-full items-center justify-center rounded-full bg-aceh-gold px-6 py-4 text-sm font-bold text-aceh-emerald hover:bg-[#E8C77E]">Masuk untuk checkout →</a>
                    <p class="mt-3 text-center text-xs text-white/60">Isi keranjangmu tetap tersimpan setelah login.</p>
                @endauth
            </aside>
        </div>
    @endif
@endsection
