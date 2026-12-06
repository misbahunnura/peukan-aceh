@extends('layouts.app')

@section('title', 'Favorit Saya')

@section('content')
    <section class="pb-8 pt-3 sm:pb-10">
        <div data-reveal="up" class="max-w-2xl">
            <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">Koleksi pribadimu</p>
            <h1 class="mt-3 font-display text-4xl font-medium text-aceh-charcoal sm:text-5xl">Favorit Saya</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-stone-500">Produk yang kamu simpan dengan ikon hati ada di sini, supaya mudah ditemukan lagi.</p>
        </div>
    </section>

    @if ($products->isEmpty())
        <div data-reveal="up" class="rounded-3xl border border-[#e9e4d8] bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-aceh-sage/60 text-2xl" aria-hidden="true">♡</span>
            <p class="mt-5 font-display text-2xl text-aceh-charcoal">Belum ada favorit</p>
            <p class="mx-auto mt-2 max-w-sm text-sm text-stone-500">Ketuk ikon hati di pojok foto produk untuk menyimpannya di sini.</p>
            <a href="{{ route('products.index') }}"
               class="mt-7 inline-flex items-center gap-3 rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 hover:-translate-y-0.5 hover:bg-[#1D5948]">
                Jelajahi produk <span aria-hidden="true">→</span>
            </a>
        </div>
    @else
        <div data-reveal-stagger class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" :remove-card="true" />
            @endforeach
        </div>
        <div data-reveal="up" class="mt-10">{{ $products->links() }}</div>
    @endif
@endsection
