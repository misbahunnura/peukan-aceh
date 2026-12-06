@extends('layouts.app')

@section('title', $product->exists ? 'Edit produk' : 'Tambah produk')

@section('content')
    @php
        $input = 'mt-2 w-full rounded-xl border border-[#e0dacb] bg-white px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20';
        $label = 'text-xs font-semibold uppercase tracking-wider text-stone-600';
    @endphp

    <a href="{{ route('admin.produk.index') }}" class="text-xs font-semibold uppercase tracking-[.14em] text-aceh-emerald hover:text-aceh-gold">← Kembali</a>
    <h1 class="mt-3 font-display text-3xl font-medium sm:text-4xl">{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1>

    @if ($categories->isEmpty() || $stalls->isEmpty())
        <div class="mt-6 max-w-2xl rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900">
            Produk butuh minimal satu
            <a href="{{ route('admin.kategori.create') }}" class="font-semibold underline">kategori</a> dan satu
            <a href="{{ route('admin.lapak.create') }}" class="font-semibold underline">lapak</a>. Buat keduanya dulu.
        </div>
    @else
        <form action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}" method="POST" enctype="multipart/form-data"
              class="mt-6 max-w-3xl space-y-5 rounded-2xl border border-[#e9e4d8] bg-white p-6 shadow-sm">
            @csrf
            @if ($product->exists) @method('PUT') @endif

            <div>
                <label for="name" class="{{ $label }}">Nama produk</label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required maxlength="150" class="{{ $input }}">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="{{ $label }}">Kategori</label>
                    <select id="category_id" name="category_id" required class="{{ $input }}">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->icon }} {{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="stall_id" class="{{ $label }}">Lapak</label>
                    <select id="stall_id" name="stall_id" required class="{{ $input }}">
                        <option value="">Pilih lapak</option>
                        @foreach ($stalls as $stall)
                            <option value="{{ $stall->id }}" @selected((string) old('stall_id', $product->stall_id) === (string) $stall->id)>{{ $stall->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <div>
                    <label for="price" class="{{ $label }}">Harga (Rp)</label>
                    <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $product->price) }}" required class="{{ $input }}">
                </div>
                <div>
                    <label for="unit" class="{{ $label }}">Satuan</label>
                    <input id="unit" name="unit" type="text" value="{{ old('unit', $product->unit) }}" required maxlength="30" placeholder="bungkus, botol, pcs" class="{{ $input }}">
                </div>
                <div>
                    <label for="stock" class="{{ $label }}">Stok</label>
                    <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock) }}" required class="{{ $input }}">
                </div>
            </div>

            <div>
                <label for="description" class="{{ $label }}">Deskripsi</label>
                <textarea id="description" name="description" rows="4" maxlength="2000" class="{{ $input }}">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label for="image" class="{{ $label }}">Gambar produk</label>
                @if ($product->image_url)
                    <div class="mt-3 flex items-center gap-4">
                        <img src="{{ $product->image_url }}" alt="Gambar {{ $product->name }}" class="h-24 w-24 rounded-xl border border-[#e9e4d8] object-cover">
                        <label class="flex items-center gap-2 text-sm text-stone-600">
                            <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-stone-300 text-aceh-emerald focus:ring-aceh-emerald">
                            Hapus gambar ini
                        </label>
                    </div>
                @endif
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                       class="{{ $input }} file:mr-4 file:rounded-full file:border-0 file:bg-aceh-sage file:px-4 file:py-2 file:text-xs file:font-semibold file:text-aceh-emerald">
                <p class="mt-1.5 text-xs text-stone-500">JPG, PNG, atau WebP, maksimal 8 MB. Foto otomatis dikecilkan saat diupload. Kalau dikosongkan, situs memakai gambar bawaan kategori.</p>
            </div>

            <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="h-4 w-4 rounded border-stone-300 text-aceh-emerald focus:ring-aceh-emerald">
                Tampilkan sebagai produk pilihan di beranda
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1D5948]">Simpan</button>
                <a href="{{ route('admin.produk.index') }}" class="rounded-full border border-[#e0dacb] px-6 py-3 text-sm font-semibold text-stone-600 hover:border-aceh-emerald">Batal</a>
            </div>
        </form>
    @endif
@endsection
