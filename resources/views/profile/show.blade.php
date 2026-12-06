@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    @php
        $field = 'mt-2 w-full rounded-xl border bg-aceh-ivory/50 px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20';
        $label = 'text-xs font-semibold uppercase tracking-wider text-stone-600';
    @endphp

    <section class="pb-8 pt-3">
        <div data-reveal="up" class="flex flex-wrap items-center gap-5">
            <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border border-aceh-gold/70 bg-aceh-emerald font-display text-4xl text-aceh-gold">
                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">Profil saya</p>
                <h1 class="mt-1 truncate font-display text-3xl font-medium text-aceh-charcoal sm:text-4xl">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-stone-500">
                    {{ $user->email }}
                    @if ($user->is_admin)
                        <span class="ml-2 rounded-full bg-aceh-gold/25 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-aceh-emerald">Admin</span>
                    @endif
                </p>
                <p class="mt-1 text-xs text-stone-400">Bergabung {{ $user->created_at?->translatedFormat('d F Y') }}</p>
            </div>
        </div>
    </section>

    <a href="{{ route('orders.index') }}" class="mb-6 flex items-center justify-between gap-4 rounded-2xl bg-aceh-emerald p-5 text-white transition hover:bg-[#1D5948]">
        <span>
            <span class="block font-display text-xl font-bold">Pesanan saya</span>
            <span class="block text-xs text-white/70">{{ $orderCount }} pesanan · lihat status dan riwayat</span>
        </span>
        <span class="text-aceh-gold" aria-hidden="true">→</span>
    </a>

    <div class="grid items-start gap-6 lg:grid-cols-2">
        <form action="{{ route('profile.update') }}" method="POST" data-reveal="up" novalidate
              class="rounded-3xl border border-[#e9e4d8] bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @method('PUT')
            <h2 class="font-display text-2xl text-aceh-charcoal">Data diri</h2>
            <p class="mt-1 text-sm text-stone-500">Ubah nama yang tampil di akunmu.</p>

            <div class="mt-6">
                <label for="name" class="{{ $label }}">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"
                       class="{{ $field }} {{ $errors->has('name') ? 'border-red-400' : 'border-[#e0dacb]' }}">
                @error('name') <p class="mt-1.5 text-xs text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="mt-5">
                <label for="email" class="{{ $label }}">Email</label>
                <input id="email" type="email" value="{{ $user->email }}" disabled
                       class="{{ $field }} cursor-not-allowed border-[#e0dacb] text-stone-500">
            </div>

            <button type="submit"
                    class="mt-6 rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 hover:-translate-y-0.5 hover:bg-[#1D5948]">
                Simpan nama
            </button>
        </form>

        <form action="{{ route('profile.password') }}" method="POST" data-reveal="up" novalidate
              class="rounded-3xl border border-[#e9e4d8] bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @method('PUT')
            <h2 class="font-display text-2xl text-aceh-charcoal">Ganti kata sandi</h2>
            <p class="mt-1 text-sm text-stone-500">Gunakan minimal 8 karakter.</p>

            <div class="mt-6">
                <label for="current_password" class="{{ $label }}">Kata sandi saat ini</label>
                <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                       class="{{ $field }} {{ $errors->has('current_password') ? 'border-red-400' : 'border-[#e0dacb]' }}">
                @error('current_password') <p class="mt-1.5 text-xs text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="mt-5">
                <label for="password" class="{{ $label }}">Kata sandi baru</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="{{ $field }} {{ $errors->has('password') ? 'border-red-400' : 'border-[#e0dacb]' }}">
                @error('password') <p class="mt-1.5 text-xs text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="mt-5">
                <label for="password_confirmation" class="{{ $label }}">Ulangi kata sandi baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="{{ $field }} border-[#e0dacb]">
            </div>

            <button type="submit"
                    class="mt-6 rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 hover:-translate-y-0.5 hover:bg-[#1D5948]">
                Ganti kata sandi
            </button>
        </form>
    </div>

    <section data-reveal="up" class="mt-14 border-t border-[#e5dfd3] pt-10">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">{{ $favoriteCount }} produk tersimpan</p>
                <h2 class="mt-2 font-display text-3xl font-medium text-aceh-charcoal">Favorit terbaru</h2>
            </div>
            @if ($favoriteCount > 0)
                <a href="{{ route('favorites.index') }}" class="text-sm font-semibold text-aceh-emerald hover:text-aceh-gold">Lihat semua →</a>
            @endif
        </div>

        @if ($favorites->isEmpty())
            <div class="rounded-3xl border border-[#e9e4d8] bg-white px-6 py-12 text-center">
                <p class="font-display text-xl text-aceh-charcoal">Belum ada favorit</p>
                <p class="mt-2 text-sm text-stone-500">Ketuk ikon hati pada produk untuk menyimpannya.</p>
                <a href="{{ route('products.index') }}" class="mt-5 inline-block text-sm font-semibold text-aceh-emerald hover:text-aceh-gold">Jelajahi produk →</a>
            </div>
        @else
            <div data-reveal-stagger class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach ($favorites as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
