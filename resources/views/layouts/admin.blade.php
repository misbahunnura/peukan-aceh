<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · Admin Peukan Pidie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Panel admin memakai font sendiri */
        :root {
            --font-sans: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            --font-display: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>
<body class="bg-aceh-ivory font-sans text-aceh-charcoal antialiased">

@php
    $menu = [
        ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
        ['admin.produk.index', 'Produk', 'admin.produk.*'],
        ['admin.lapak.index', 'Lapak', 'admin.lapak.*'],
        ['admin.kategori.index', 'Kategori', 'admin.kategori.*'],
        ['admin.pesanan.index', 'Pesanan', 'admin.pesanan.*'],
        ['admin.tampilan.edit', 'Tampilan', 'admin.tampilan.*'],
    ];
@endphp

<header class="sticky top-0 z-30 bg-aceh-emerald text-white shadow-lg shadow-aceh-emerald/10">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4 py-3 sm:px-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full border border-aceh-gold/70 font-display text-lg text-aceh-gold">P</span>
            <span class="text-base font-semibold leading-tight">
                Peukan <span class="font-display text-aceh-gold">Pidie</span>
                <span class="block text-[9px] font-medium uppercase tracking-[.25em] text-white/60">Panel Admin</span>
            </span>
        </a>

        <nav aria-label="Menu admin" class="order-3 flex w-full gap-1 overflow-x-auto text-sm font-medium sm:order-none sm:w-auto">
            @foreach ($menu as [$route, $label, $pattern])
                <a href="{{ route($route) }}"
                   class="whitespace-nowrap rounded-full px-4 py-2 transition {{ request()->routeIs($pattern) ? 'bg-white/15 text-aceh-gold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="text-white/80 hover:text-aceh-gold">Lihat situs ↗</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="rounded-full border border-white/25 px-4 py-1.5 text-xs font-semibold hover:border-aceh-gold hover:text-aceh-gold">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    @if (session('success'))
        <div role="status" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-medium text-red-800">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <p class="font-semibold">Ada isian yang perlu diperbaiki:</p>
            <ul class="mt-2 list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>
