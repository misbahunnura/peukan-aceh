@extends('layouts.app')

@section('title', 'Tampilan beranda')

@section('content')
    @php
        $input = 'mt-2 w-full rounded-xl border border-[#e0dacb] bg-white px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20';
        $label = 'text-xs font-semibold uppercase tracking-wider text-stone-600';
    @endphp

    <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">Kelola</p>
    <h1 class="mt-1 font-display text-3xl font-medium sm:text-4xl">Tampilan beranda</h1>

    <form action="{{ route('admin.tampilan.update') }}" method="POST" enctype="multipart/form-data"
          class="mt-6 max-w-2xl space-y-5 rounded-2xl border border-[#e9e4d8] bg-white p-6 shadow-sm">
        @csrf @method('PUT')

        <div>
            <label for="hero_image" class="{{ $label }}">Foto hero (besar di bagian atas beranda)</label>
            @if ($heroImage)
                <div class="mt-3">
                    <img src="{{ asset('storage/'.$heroImage) }}" alt="Foto hero saat ini" class="h-40 w-full rounded-xl border border-[#e9e4d8] object-cover sm:w-80">
                    <label class="mt-3 flex items-center gap-2 text-sm text-stone-600">
                        <input type="checkbox" name="remove_hero" value="1" class="h-4 w-4 rounded border-stone-300"> Hapus foto ini (kembali ke foto bawaan)
                    </label>
                </div>
            @else
                <p class="mt-2 text-sm text-stone-500">Belum ada. Beranda sekarang memakai foto produk unggulan atau foto bawaan.</p>
            @endif
            <input id="hero_image" name="hero_image" type="file" accept="image/jpeg,image/png,image/webp"
                   class="{{ $input }} file:mr-4 file:rounded-full file:border-0 file:bg-aceh-sage file:px-4 file:py-2 file:text-xs file:font-semibold file:text-aceh-emerald">
            <p class="mt-1.5 text-xs text-stone-500">JPG, PNG, atau WebP, maksimal 8 MB. Pakai foto lanskap yang tajam (minimal 1600 px lebar). Otomatis dikecilkan saat diupload.</p>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1D5948]">Simpan</button>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="rounded-full border border-[#e0dacb] px-6 py-3 text-sm font-semibold text-stone-600 hover:border-aceh-emerald">Lihat beranda ↗</a>
        </div>
    </form>

    <p class="mt-5 max-w-2xl text-sm text-stone-500">Foto kategori diatur di <a href="{{ route('admin.kategori.index') }}" class="font-semibold text-aceh-emerald underline decoration-aceh-gold">Kategori</a> (Edit tiap kategori).</p>
@endsection
