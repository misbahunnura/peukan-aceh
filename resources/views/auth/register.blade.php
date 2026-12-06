@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <x-auth-card eyebrow="Bergabung" title="Buat akun" subtitle="Daftar gratis untuk menjelajahi produk dan lapak UMKM Pidie.">
        <form action="{{ route('register.store') }}" method="POST" class="space-y-5" novalidate>
            @csrf

            @foreach ([
                ['name', 'Nama lengkap', 'text', 'name', 'Nama kamu'],
                ['email', 'Email', 'email', 'username', 'nama@email.com'],
                ['password', 'Kata sandi', 'password', 'new-password', 'Minimal 8 karakter'],
                ['password_confirmation', 'Ulangi kata sandi', 'password', 'new-password', 'Ketik ulang kata sandi'],
            ] as [$field, $label, $type, $auto, $hint])
                <div>
                    <label for="{{ $field }}" class="text-xs font-semibold uppercase tracking-wider text-stone-600">{{ $label }}</label>
                    <div class="relative mt-2">
                        <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" required autocomplete="{{ $auto }}"
                               placeholder="{{ $hint }}"
                               @if ($type !== 'password') value="{{ old($field) }}" @endif
                               @if ($loop->first) autofocus @endif
                               class="w-full rounded-xl border @error($field) border-red-400 @else border-[#e0dacb] @enderror bg-aceh-ivory/50 py-3 pl-4 {{ $type === 'password' ? 'pr-28' : 'pr-4' }} text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20">
                        @if ($type === 'password')
                            <button type="button" data-toggle-password="{{ $field }}"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full px-3 py-1 text-xs font-semibold text-aceh-emerald hover:bg-aceh-sage">Lihat</button>
                        @endif
                    </div>
                    @error($field)
                        <p class="mt-1.5 text-xs text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button type="submit"
                    class="w-full rounded-full bg-aceh-emerald px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 transition hover:-translate-y-0.5 hover:bg-[#1D5948]">
                Daftar
            </button>
        </form>

        <p class="mt-7 text-center text-sm text-stone-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-aceh-emerald hover:underline">Masuk</a>
        </p>
    </x-auth-card>
@endsection
