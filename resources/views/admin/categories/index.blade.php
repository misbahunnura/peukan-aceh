@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">Kelola</p>
            <h1 class="mt-1 font-display text-3xl font-medium sm:text-4xl">Kategori</h1>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="rounded-full bg-aceh-emerald px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 transition hover:bg-[#1D5948]">+ Tambah kategori</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-[#e9e4d8] bg-white shadow-sm">
        <table class="w-full min-w-[480px] text-left text-sm">
            <thead class="bg-aceh-sage/40 text-[11px] uppercase tracking-wider text-stone-600">
                <tr>
                    <th class="px-5 py-3 font-semibold">Kategori</th>
                    <th class="px-5 py-3 font-semibold">Jumlah produk</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eeeae2]">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-5 py-3 font-medium">
                            @if ($category->image_url)
                                <img src="{{ $category->image_url }}" alt="" class="mr-3 inline-block h-9 w-7 rounded object-cover align-middle">
                            @endif
                            <span class="mr-2 text-lg">{{ $category->icon }}</span>{{ $category->name }}
                        </td>
                        <td class="px-5 py-3 text-stone-600">{{ $category->products_count }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.kategori.edit', $category) }}" class="text-xs font-semibold text-aceh-emerald hover:text-aceh-gold">Edit</a>
                                <form action="{{ route('admin.kategori.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-8 text-center text-stone-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
