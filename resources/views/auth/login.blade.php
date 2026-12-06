@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <x-auth-card eyebrow="Selamat datang kembali" title="Masuk" subtitle="Masuk ke akunmu untuk menjelajahi produk khas Pidie.">
        <form action="{{ route('login.store') }}" method="POST" class="space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="text-xs font-semibold uppercase tracking-wider text-stone-600">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="nama@email.com"
                       class="mt-2 w-full rounded-xl border @error('email') border-red-400 @else border-[#e0dacb] @enderror bg-aceh-ivory/50 px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20">
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="text-xs font-semibold uppercase tracking-wider text-stone-600">Kata sandi</label>
                <div class="relative mt-2">
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           class="w-full rounded-xl border @error('password') border-red-400 @else border-[#e0dacb] @enderror bg-aceh-ivory/50 py-3 pl-4 pr-28 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20">
                    <button type="button" data-toggle-password="password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full px-3 py-1 text-xs font-semibold text-aceh-emerald hover:bg-aceh-sage">Lihat</button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-stone-300 text-aceh-emerald focus:ring-aceh-emerald">
                Ingat saya di perangkat ini
            </label>

            <button type="submit"
                    class="w-full rounded-full bg-aceh-emerald px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 transition hover:-translate-y-0.5 hover:bg-[#1D5948]">
                Masuk
            </button>
        </form>

        <p class="mt-7 text-center text-sm text-stone-500">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-aceh-emerald hover:underline">Daftar sekarang</a>
        </p>
    </x-auth-card>
@endsection
