@extends('layouts.app')

@section('title', $stall->exists ? 'Edit lapak' : 'Tambah lapak')

@section('content')
    @php
        $input = 'mt-2 w-full rounded-xl border border-[#e0dacb] bg-white px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20';
        $label = 'text-xs font-semibold uppercase tracking-wider text-stone-600';
    @endphp

    <a href="{{ route('admin.lapak.index') }}" class="text-xs font-semibold uppercase tracking-[.14em] text-aceh-emerald hover:text-aceh-gold">← Kembali</a>
    <h1 class="mt-3 font-display text-3xl font-medium sm:text-4xl">{{ $stall->exists ? 'Edit lapak' : 'Tambah lapak' }}</h1>

    <form action="{{ $stall->exists ? route('admin.lapak.update', $stall) : route('admin.lapak.store') }}" method="POST"
          enctype="multipart/form-data"
          class="mt-6 max-w-2xl space-y-5 rounded-2xl border border-[#e9e4d8] bg-white p-6 shadow-sm">
        @csrf
        @if ($stall->exists) @method('PUT') @endif

        <div>
            <label for="name" class="{{ $label }}">Nama lapak</label>
            <input id="name" name="name" type="text" value="{{ old('name', $stall->name) }}" required maxlength="120" class="{{ $input }}">
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="owner" class="{{ $label }}">Nama pemilik</label>
                <input id="owner" name="owner" type="text" value="{{ old('owner', $stall->owner) }}" required maxlength="120" class="{{ $input }}">
            </div>
            <div>
                <label for="village" class="{{ $label }}">Kota / gampong</label>
                <input id="village" name="village" type="text" value="{{ old('village', $stall->village) }}" maxlength="120" class="{{ $input }}">
            </div>
        </div>

        <div>
            <label for="region" class="{{ $label }}">Daerah asal</label>
            <input id="region" name="region" type="text" list="region-list" value="{{ old('region', $stall->region) }}" maxlength="60" placeholder="Contoh: Sigli" class="{{ $input }}">
            <datalist id="region-list">
                @foreach (['Sigli', 'Tangse', 'Geumpang', 'Mutiara', 'Glumpang Tiga', 'Sakti', 'Keumala', 'Delima'] as $r)
                    <option value="{{ $r }}"></option>
                @endforeach
            </datalist>
            <p class="mt-1.5 text-xs text-stone-500">Dipakai untuk bagian “Jelajahi per daerah” dan filter daerah di daftar produk.</p>
        </div>

        <div>
            <label for="whatsapp" class="{{ $label }}">Nomor WhatsApp</label>
            <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp', $stall->whatsapp) }}" placeholder="081234567890" class="{{ $input }}">
            <p class="mt-1.5 text-xs text-stone-500">Dipakai untuk tombol “Pesan via WhatsApp”. Boleh diawali 0, otomatis diubah ke format 62.</p>
        </div>

        <div>
            <label for="description" class="{{ $label }}">Deskripsi</label>
            <textarea id="description" name="description" rows="4" maxlength="1000" class="{{ $input }}">{{ old('description', $stall->description) }}</textarea>
        </div>

        <div>
            <label for="story" class="{{ $label }}">Cerita lapak</label>
            <textarea id="story" name="story" rows="6" maxlength="2000" placeholder="Ceritakan awal mula lapak, siapa pemiliknya, dan apa yang membuat produknya istimewa." class="{{ $input }}">{{ old('story', $stall->story) }}</textarea>
            <p class="mt-1.5 text-xs text-stone-500">Pisahkan paragraf dengan satu baris kosong.</p>
        </div>

        <div>
            <label for="photo" class="{{ $label }}">Foto pemilik / lapak</label>
            @if ($stall->photo_url)
                <div class="mt-2 flex items-center gap-4">
                    <img src="{{ $stall->photo_url }}" alt="" class="h-20 w-20 rounded-xl object-cover">
                    <label class="flex items-center gap-2 text-sm text-stone-600">
                        <input type="checkbox" name="remove_photo" value="1" class="rounded border-stone-300"> Hapus foto ini
                    </label>
                </div>
            @endif
            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-3 block w-full text-sm text-stone-600 file:mr-4 file:rounded-full file:border-0 file:bg-aceh-sage file:px-4 file:py-2 file:text-sm file:font-semibold file:text-aceh-emerald">
            <p class="mt-1.5 text-xs text-stone-500">JPG, PNG, atau WebP, maksimal 8 MB. Foto otomatis dikecilkan saat diupload. Foto baru menggantikan yang lama.</p>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1D5948]">Simpan</button>
            <a href="{{ route('admin.lapak.index') }}" class="rounded-full border border-[#e0dacb] px-6 py-3 text-sm font-semibold text-stone-600 hover:border-aceh-emerald">Batal</a>
        </div>
    </form>
@endsection
