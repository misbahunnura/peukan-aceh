@extends('layouts.app')

@section('title', 'Semua Produk')

@section('content')
    @php
        $chip = 'inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2.5 text-sm font-semibold transition active:scale-[.97] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aceh-gold';
        $on = 'border-aceh-emerald bg-aceh-emerald text-white';
        $off = 'border-[#e0dacb] bg-white text-stone-600 hover:border-aceh-gold hover:text-aceh-emerald';
        $keep = fn (array $extra) => array_filter(array_merge(['q' => $search, 'kategori' => $activeCategory, 'daerah' => $activeRegion], $extra));
    @endphp

    <section class="pb-5 pt-1 sm:pb-8">
        <h1 class="font-display text-4xl font-extrabold tracking-tight text-aceh-charcoal sm:text-5xl">
            @if ($search) Hasil pencarian @else Semua Produk @endif
        </h1>
        @if ($search)
            <p class="mt-2 text-sm text-stone-500">Menampilkan pilihan untuk <span class="font-semibold text-aceh-emerald">“{{ $search }}”</span></p>
        @else
            <p class="mt-2 max-w-xl text-sm leading-6 text-stone-500">Jelajahi kuliner khas, hasil bumi, dan produk pilihan dari para pelaku UMKM Pidie.</p>
        @endif
    </section>

    <section aria-label="Filter produk" class="mb-6 space-y-3 sm:mb-9">
        <div role="group" aria-label="Kategori produk" class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0">
            <a href="{{ route('products.index', $keep(['kategori' => null])) }}" aria-current="{{ ! $activeCategory ? 'page' : 'false' }}"
               class="{{ $chip }} {{ ! $activeCategory ? $on : $off }}">Semua kategori</a>
            @foreach ($categories as $cat)
                <a href="{{ route('products.index', $keep(['kategori' => $cat->slug])) }}" aria-current="{{ $activeCategory === $cat->slug ? 'page' : 'false' }}"
                   class="{{ $chip }} {{ $activeCategory === $cat->slug ? $on : $off }}">
                    <x-category-marker :category="$cat" /> {{ $cat->name }}
                </a>
            @endforeach
        </div>

        @if ($regions->count())
            <div role="group" aria-label="Daerah asal" class="no-scrollbar -mx-4 flex items-center gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0">
                <span class="shrink-0 pr-1 text-sm font-bold text-aceh-emerald">Daerah</span>
                <a href="{{ route('products.index', $keep(['daerah' => null])) }}" aria-current="{{ ! $activeRegion ? 'page' : 'false' }}"
                   class="{{ $chip }} {{ ! $activeRegion ? 'border-aceh-gold bg-aceh-gold text-aceh-emerald' : $off }}">Semua</a>
                @foreach ($regions as $region)
                    <a href="{{ route('products.index', $keep(['daerah' => $region])) }}" aria-current="{{ $activeRegion === $region ? 'page' : 'false' }}"
                       class="{{ $chip }} {{ $activeRegion === $region ? 'border-aceh-gold bg-aceh-gold text-aceh-emerald' : $off }}">{{ $region }}</a>
                @endforeach
            </div>
        @endif
    </section>

    @if ($products->isEmpty())
        <div class="rounded-3xl border border-[#e9e4d8] bg-white px-6 py-14 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-aceh-sage/60 text-2xl" aria-hidden="true">⌕</span>
            <p class="mt-5 font-display text-2xl font-bold text-aceh-charcoal">Produk belum ditemukan</p>
            <p class="mt-2 text-sm text-stone-500">Coba kata kunci, kategori, atau daerah lain.</p>
            <a href="{{ route('products.index') }}" class="mt-6 inline-flex rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white">Hapus semua filter</a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="mt-10">{{ $products->links() }}</div>
    @endif
@endsection
