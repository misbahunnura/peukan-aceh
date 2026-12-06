@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">Ringkasan</p>
            <h1 class="mt-1 font-display text-3xl font-medium sm:text-4xl">Halo, {{ auth()->user()->name }}</h1>
        </div>
        <a href="{{ route('admin.produk.create') }}"
           class="rounded-full bg-aceh-emerald px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 transition hover:bg-[#1D5948]">+ Tambah produk</a>
    </div>

    @php
        $cards = [
            ['Produk', $totalProducts, 'admin.produk.index'],
            ['Produk pilihan', $featuredCount, 'admin.produk.index'],
            ['Lapak', $totalStalls, 'admin.lapak.index'],
            ['Kategori', $totalCategories, 'admin.kategori.index'],
            ['Pesanan baru', $newOrders, 'admin.pesanan.index'],
            ['Semua pesanan', $totalOrders, 'admin.pesanan.index'],
        ];
    @endphp

    <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-3">
        @foreach ($cards as [$label, $value, $route])
            <a href="{{ route($route) }}" class="rounded-2xl border border-[#e9e4d8] bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-aceh-gold/60 hover:shadow-lg">
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ $label }}</p>
                <p class="mt-2 font-display text-4xl text-aceh-emerald">{{ $value }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border border-[#e9e4d8] bg-white p-5 shadow-sm">
            <h2 class="font-semibold">Stok menipis <span class="text-xs font-normal text-stone-500">(5 atau kurang)</span></h2>
            @forelse ($lowStock as $item)
                <a href="{{ route('admin.produk.edit', $item) }}" class="mt-3 flex items-center justify-between gap-3 border-t border-[#eeeae2] pt-3 text-sm hover:text-aceh-emerald">
                    <span class="min-w-0">
                        <span class="block truncate font-medium">{{ $item->name }}</span>
                        <span class="block truncate text-xs text-stone-500">{{ $item->stall->name }}</span>
                    </span>
                    <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $item->stock === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ $item->stock === 0 ? 'Habis' : $item->stock.' '.$item->unit }}
                    </span>
                </a>
            @empty
                <p class="mt-3 text-sm text-stone-500">Semua produk stoknya aman.</p>
            @endforelse
        </section>

        <section class="rounded-2xl border border-[#e9e4d8] bg-white p-5 shadow-sm">
            <h2 class="font-semibold">Produk terbaru</h2>
            @forelse ($latest as $item)
                <a href="{{ route('admin.produk.edit', $item) }}" class="mt-3 flex items-center justify-between gap-3 border-t border-[#eeeae2] pt-3 text-sm hover:text-aceh-emerald">
                    <span class="min-w-0">
                        <span class="block truncate font-medium">{{ $item->name }}</span>
                        <span class="block truncate text-xs text-stone-500">{{ $item->category->name }} · {{ $item->stall->name }}</span>
                    </span>
                    <span class="shrink-0 font-semibold text-aceh-emerald">{{ $item->rupiah }}</span>
                </a>
            @empty
                <p class="mt-3 text-sm text-stone-500">Belum ada produk.</p>
            @endforelse
        </section>
    </div>
@endsection
