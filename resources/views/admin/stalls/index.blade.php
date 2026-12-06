@extends('layouts.app')

@section('title', 'Lapak')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">Kelola</p>
            <h1 class="mt-1 font-display text-3xl font-medium sm:text-4xl">Lapak UMKM</h1>
        </div>
        <a href="{{ route('admin.lapak.create') }}" class="rounded-full bg-aceh-emerald px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 transition hover:bg-[#1D5948]">+ Tambah lapak</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-[#e9e4d8] bg-white shadow-sm">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-aceh-sage/40 text-[11px] uppercase tracking-wider text-stone-600">
                <tr>
                    <th class="px-5 py-3 font-semibold">Lapak</th>
                    <th class="px-5 py-3 font-semibold">Pemilik</th>
                    <th class="px-5 py-3 font-semibold">Lokasi</th>
                    <th class="px-5 py-3 font-semibold">Produk</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eeeae2]">
                @forelse ($stalls as $stall)
                    <tr>
                        <td class="px-5 py-3 font-medium">{{ $stall->name }}</td>
                        <td class="px-5 py-3 text-stone-600">{{ $stall->owner }}</td>
                        <td class="px-5 py-3 text-stone-600">{{ $stall->village ?: '-' }}</td>
                        <td class="px-5 py-3 text-stone-600">{{ $stall->products_count }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.lapak.edit', $stall) }}" class="text-xs font-semibold text-aceh-emerald hover:text-aceh-gold">Edit</a>
                                <form action="{{ route('admin.lapak.destroy', $stall) }}" method="POST" onsubmit="return confirm('Hapus lapak ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-stone-500">Belum ada lapak.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
