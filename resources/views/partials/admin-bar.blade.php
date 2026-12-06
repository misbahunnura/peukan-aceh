{{-- Bar admin + pesan sukses/galat. Dipasang sekali di layouts/app.blade.php --}}
@php
    $isAdmin = auth()->check() && auth()->user()->is_admin;
@endphp

@if ($isAdmin)
    @php
        $adminLinks = [
            ['admin.produk.create', '+ Tambah Produk', 'admin.produk.create'],
            ['admin.produk.index', 'Kelola Produk', 'admin.produk.index'],
            ['admin.lapak.index', 'Lapak', 'admin.lapak.*'],
            ['admin.kategori.index', 'Kategori', 'admin.kategori.*'],
            ['admin.pesanan.index', 'Pesanan', 'admin.pesanan.*'],
            ['admin.tampilan.edit', 'Tampilan', 'admin.tampilan.*'],
            ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
        ];
    @endphp
    <div class="border-b border-aceh-gold/30 bg-aceh-sage/70">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-5 gap-y-1 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <span class="font-semibold uppercase tracking-[.18em] text-aceh-emerald">Mode admin</span>
            <nav aria-label="Menu admin" class="flex flex-wrap items-center gap-1">
                @foreach ($adminLinks as [$route, $label, $pattern])
                    <a href="{{ route($route) }}"
                       class="rounded-full px-3 py-1.5 font-medium transition {{ request()->routeIs($pattern) ? 'bg-aceh-emerald text-white' : 'text-aceh-emerald hover:bg-white/70' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
@endif

<div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8 empty:hidden">
    @if (session('success'))
        <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-medium text-red-800">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any() && request()->routeIs('admin.*'))
        <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <p class="font-semibold">Ada isian yang perlu diperbaiki:</p>
            <ul class="mt-2 list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
