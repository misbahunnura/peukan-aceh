@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">Kelola</p>
            <h1 class="mt-1 font-display text-3xl font-medium sm:text-4xl">Produk</h1>
        </div>
        <a href="{{ route('admin.produk.create') }}" class="rounded-full bg-aceh-emerald px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 transition hover:bg-[#1D5948]">+ Tambah produk</a>
    </div>

    <form method="GET" action="{{ route('admin.produk.index') }}" class="mt-6 flex flex-wrap gap-3">
        <label for="q" class="sr-only">Cari produk</label>
        <input id="q" type="search" name="q" value="{{ $search }}" placeholder="Cari nama produk..."
               class="min-w-0 flex-1 rounded-full border border-[#e0dacb] bg-white px-5 py-2.5 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20 sm:max-w-xs">
        <label for="kategori" class="sr-only">Kategori</label>
        <select id="kategori" name="kategori" class="rounded-full border border-[#e0dacb] bg-white px-5 py-2.5 text-sm focus:border-aceh-emerald focus:outline-none">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $activeCategory === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-full bg-aceh-sage px-5 py-2.5 text-sm font-semibold text-aceh-emerald hover:bg-aceh-sage/70">Terapkan</button>
        @if ($search || $activeCategory)
            <a href="{{ route('admin.produk.index') }}" class="px-2 py-2.5 text-sm text-stone-500 hover:text-aceh-emerald">Reset</a>
        @endif
    </form>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-[#e9e4d8] bg-white shadow-sm">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-aceh-sage/40 text-[11px] uppercase tracking-wider text-stone-600">
                <tr>
                    <th class="px-5 py-3 font-semibold">Produk</th>
                    <th class="px-5 py-3 font-semibold">Kategori</th>
                    <th class="px-5 py-3 font-semibold">Lapak</th>
                    <th class="px-5 py-3 font-semibold">Harga</th>
                    <th class="px-5 py-3 font-semibold">Stok</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eeeae2]">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="" class="h-11 w-11 shrink-0 rounded-lg object-cover">
                                @else
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-aceh-sage/60 text-lg">{{ $product->category->icon ?? '🛍️' }}</span>
                                @endif
                                <span class="min-w-0">
                                    <span class="block truncate font-medium">{{ $product->name }}</span>
                                    @if ($product->is_featured)
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-aceh-gold">Pilihan</span>
                                    @endif
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-stone-600">{{ $product->category->name }}</td>
                        <td class="px-5 py-3 text-stone-600">{{ $product->stall->name }}</td>
                        <td class="whitespace-nowrap px-5 py-3 font-medium text-aceh-emerald">{{ $product->rupiah }}</td>
                        <td class="px-5 py-3">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->stock === 0 ? 'bg-red-100 text-red-700' : ($product->stock <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-700') }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('products.show', $product) }}" target="_blank" rel="noopener" class="text-xs font-semibold text-stone-500 hover:text-aceh-emerald">Lihat</a>
                                <a href="{{ route('admin.produk.edit', $product) }}" class="text-xs font-semibold text-aceh-emerald hover:text-aceh-gold">Edit</a>
                                <form action="{{ route('admin.produk.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-stone-500">Tidak ada produk yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
