@extends('layouts.app')

@section('title', $category->exists ? 'Edit kategori' : 'Tambah kategori')

@section('content')
    @php
        $input = 'mt-2 w-full rounded-xl border border-[#e0dacb] bg-white px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20';
        $label = 'text-xs font-semibold uppercase tracking-wider text-stone-600';
    @endphp

    <a href="{{ route('admin.kategori.index') }}" class="text-xs font-semibold uppercase tracking-[.14em] text-aceh-emerald hover:text-aceh-gold">← Kembali</a>
    <h1 class="mt-3 font-display text-3xl font-medium sm:text-4xl">{{ $category->exists ? 'Edit kategori' : 'Tambah kategori' }}</h1>

    <form action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data"
          class="mt-6 max-w-xl space-y-5 rounded-2xl border border-[#e9e4d8] bg-white p-6 shadow-sm">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div>
            <label for="name" class="{{ $label }}">Nama kategori</label>
            <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required maxlength="100" class="{{ $input }}">
        </div>

        <div>
            <label for="icon" class="{{ $label }}">Ikon (emoji)</label>
            <input id="icon" name="icon" type="text" value="{{ old('icon', $category->icon) }}" maxlength="10" placeholder="contoh: ☕" class="{{ $input }}">
        </div>

        <div>
            <label for="image" class="{{ $label }}">Foto kategori (tampil di beranda)</label>
            @if ($category->image_url)
                <div class="mt-3 flex items-center gap-4">
                    <img src="{{ $category->image_url }}" alt="" class="h-24 w-20 rounded-xl border border-[#e9e4d8] object-cover">
                    <label class="flex items-center gap-2 text-sm text-stone-600">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-stone-300"> Hapus foto ini
                    </label>
                </div>
            @endif
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                   class="{{ $input }} file:mr-4 file:rounded-full file:border-0 file:bg-aceh-sage file:px-4 file:py-2 file:text-xs file:font-semibold file:text-aceh-emerald">
            <p class="mt-1.5 text-xs text-stone-500">JPG, PNG, atau WebP, maksimal 8 MB. Foto potret (4:5) paling pas. Kalau dikosongkan, beranda memakai foto bawaan.</p>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1D5948]">Simpan</button>
            <a href="{{ route('admin.kategori.index') }}" class="rounded-full border border-[#e0dacb] px-6 py-3 text-sm font-semibold text-stone-600 hover:border-aceh-emerald">Batal</a>
        </div>
    </form>
@endsection
