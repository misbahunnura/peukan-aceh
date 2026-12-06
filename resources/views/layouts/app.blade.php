<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B261E">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Peukan Pidie') · Peukan Pidie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Playfair+Display:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $cartCount = app(\App\Support\Cart::class)->count();
    $favTotal = count(app('favorite.ids'));
@endphp
<body class="bg-aceh-ivory text-aceh-charcoal antialiased has-tabbar">

<header class="site-header z-30 border-b border-white/10 text-white lg:sticky lg:top-0">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-8 gap-y-3 px-4 py-3 sm:px-6 lg:px-8 lg:py-4">
        <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3" aria-label="Peukan Pidie, beranda">
            <span class="relative flex h-11 w-11 items-center justify-center rounded-full border border-aceh-gold/70 text-aceh-gold transition group-hover:rotate-6 group-hover:bg-white/5 sm:h-14 sm:w-14">
                <svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="24" cy="24" r="20"/>
                    <path d="M24 35V18m0 12c-8-1-12-6-12-13 8 0 13 4 12 13Zm0-7c1-7 6-11 13-11 0 8-5 13-13 13"/>
                    <path d="M17 35h14"/>
                </svg>
                <span class="absolute -bottom-1 -right-1 h-2.5 w-2.5 rounded-full border-2 border-aceh-emerald bg-aceh-gold"></span>
            </span>
            <span class="font-display text-xl font-bold leading-none tracking-tight sm:text-2xl">
                Peukan <span class="text-aceh-gold">Pidie</span>
                <span class="mt-1 hidden text-[11px] font-medium tracking-wide text-white/70 sm:block">Pasar Digital Kebanggaan Pidie</span>
            </span>
        </a>

        @auth
        <form action="{{ route('logout') }}" method="POST" class="lg:hidden">
            @csrf
            <button type="submit" class="rounded-full border border-white/25 px-4 py-1.5 text-xs font-semibold text-white/90">Keluar</button>
        </form>
        @else
        <a href="{{ route('login') }}" class="rounded-full border border-white/25 px-4 py-1.5 text-xs font-semibold text-white/90 lg:hidden">Masuk</a>
        @endauth

        <form action="{{ route('products.index') }}" method="GET" role="search"
              class="order-3 flex w-full overflow-hidden rounded-full border border-white/20 bg-white/10 transition focus-within:border-aceh-gold/80 focus-within:bg-white/15 lg:order-none lg:w-auto lg:max-w-sm lg:flex-1">
            <label for="site-search" class="sr-only">Cari produk</label>
            <input id="site-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk unggulan..."
                   class="w-full min-w-0 bg-transparent py-2.5 pl-5 pr-2 text-sm text-white placeholder:text-white/55 focus:outline-none">
            <button type="submit" aria-label="Cari" class="flex shrink-0 items-center gap-2 px-4 text-sm font-semibold text-aceh-gold hover:text-white">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="10.8" cy="10.8" r="6.8"></circle>
                    <path d="m16 16 4.2 4.2"></path>
                </svg>
                <span class="hidden sm:inline">Cari</span>
            </button>
        </form>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-6 text-sm font-medium lg:flex">
            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif class="site-nav-link inline-flex items-center gap-1.5 text-white/90 hover:text-aceh-gold">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 9-7 9 7M5.5 9.5V20h13V9.5M10 20v-6h4v6"/></svg>
                Beranda
            </a>
            <a href="{{ route('products.index') }}" class="site-nav-link inline-flex items-center gap-1.5 text-white/90 hover:text-aceh-gold">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="4" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1"/></svg>
                Semua Produk
            </a>
            <a href="{{ route('home') }}#lapak-umkm" class="site-nav-link inline-flex items-center gap-1.5 text-white/90 hover:text-aceh-gold">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18l-2-6H5zM5 10v10h14V10M9 20v-6h6v6"/></svg>
                Lapak UMKM
            </a>
            <a href="{{ route('cart.index') }}" class="site-nav-link inline-flex items-center gap-1.5 text-white/90 hover:text-aceh-gold">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.2 11h11.3L21 8H6"/><circle cx="10" cy="19" r="1"/><circle cx="18" cy="19" r="1"/></svg>
                Keranjang
                <span data-cart-count class="cart-badge {{ $cartCount ? '' : 'hidden' }} rounded-full bg-aceh-gold px-1.5 py-0.5 text-[10px] font-bold leading-none text-aceh-emerald">{{ $cartCount }}</span>
            </a>
            @auth
                <a href="{{ route('favorites.index') }}" class="site-nav-link inline-flex items-center gap-1.5 text-white/90 hover:text-aceh-gold">
                    Favorit
                    <span data-fav-count class="{{ $favTotal ? '' : 'hidden' }} rounded-full bg-aceh-gold px-1.5 py-0.5 text-[10px] font-bold leading-none text-aceh-emerald">{{ $favTotal }}</span>
                </a>
                <a href="{{ route('orders.index') }}" class="site-nav-link text-white/90 hover:text-aceh-gold">Pesanan</a>
                <a href="{{ route('profile.show') }}" class="site-nav-link text-white/90 hover:text-aceh-gold">Profil</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="site-nav-link text-aceh-gold hover:text-white">Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="site-nav-link text-white/90 hover:text-aceh-gold">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="site-nav-link inline-flex items-center gap-1.5 text-white/90 hover:text-aceh-gold">
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="rounded-full bg-aceh-gold px-4 py-1.5 font-semibold text-aceh-emerald hover:bg-[#E8C77E]">Daftar <span aria-hidden="true">→</span></a>
            @endauth
        </nav>
    </div>
    <div aria-hidden="true" class="rebung rebung-sm text-aceh-gold/80"></div>
</header>

@include('partials.admin-bar')

<main class="mx-auto min-h-[65vh] max-w-7xl px-4 py-5 sm:px-6 sm:py-10 lg:px-8">
    @yield('content')
</main>

<div aria-hidden="true" class="rebung mt-8 text-aceh-emerald"></div>
<footer class="relative overflow-hidden bg-aceh-emerald text-white">
    <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border border-aceh-gold/10"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -right-8 -top-16 h-56 w-56 rounded-full border border-aceh-gold/10"></div>
    <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-[1.4fr_.8fr_1fr] lg:px-8 lg:py-14">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3" aria-label="Peukan Pidie, beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-full border border-aceh-gold/70 text-aceh-gold">
                    <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="24" cy="24" r="20"/><path d="M24 35V18m0 12c-8-1-12-6-12-13 8 0 13 4 12 13Zm0-7c1-7 6-11 13-11 0 8-5 13-13 13M17 35h14"/></svg>
                </span>
                <span class="font-display text-xl font-bold">Peukan <span class="text-aceh-gold">Pidie</span></span>
            </a>
            <p class="mt-5 max-w-sm text-sm leading-7 text-white/70">
                Ruang temu produk khas Pidie dan para pelaku UMKM lokal. Temukan cita rasa, hasil bumi, dan cerita dari gampong-gampong Pidie.
            </p>
        </div>
        <div>
            <h2 class="text-sm font-bold text-aceh-gold">Jelajahi</h2>
            <div class="mt-5 flex flex-col items-start gap-3 text-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-aceh-gold">Beranda</a>
                <a href="{{ route('products.index') }}" class="hover:text-aceh-gold">Semua Produk</a>
                <a href="{{ route('home') }}#lapak-umkm" class="hover:text-aceh-gold">Lapak UMKM</a>
                <a href="{{ route('cart.index') }}" class="hover:text-aceh-gold">Keranjang</a>
            </div>
        </div>
        <div>
            <h2 class="text-sm font-bold text-aceh-gold">Tentang Peukan</h2>
            <p class="mt-5 text-sm leading-7 text-white/70">Mendukung produk lokal dan menghubungkan setiap lapak dengan lebih banyak pelanggan.</p>
            <p class="mt-4 font-display text-lg font-bold text-white">Rasa Pidie, Hasil Bumoe</p>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-white/50 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <span>© {{ date('Y') }} Peukan Pidie. Hak cipta dilindungi.</span>
            <span>Dibuat dengan bangga di Pidie</span>
        </div>
    </div>
</footer>

@php
    $tabs = [
        ['home', 'Beranda', request()->routeIs('home'), '<path d="M3.5 11 12 4l8.5 7M5.5 9.7V20h13V9.7"/><path d="M10 20v-5.5h4V20"/>', null],
        ['products.index', 'Produk', request()->routeIs('products.*') || request()->routeIs('stalls.*'), '<rect x="4" y="4" width="6.5" height="6.5" rx="1.6"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.6"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.6"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.6"/>', null],
        ['cart.index', 'Keranjang', request()->routeIs('cart.*') || request()->routeIs('checkout.*'), '<path d="M3.5 4.5h2.2l1.7 9.2h9.6l1.6-6.7H7"/><circle cx="9.5" cy="18.5" r="1.3"/><circle cx="16.5" cy="18.5" r="1.3"/>', 'cart'],
    ];
    if (auth()->check()) {
        $tabs[] = ['favorites.index', 'Favorit', request()->routeIs('favorites.*'), '<path stroke-linejoin="round" d="M12 20s-6.8-4.2-9.2-8.8C1.3 8.2 3.2 4.6 6.7 4.6c1.9 0 3.5 1 5.3 2.9 1.8-1.9 3.4-2.9 5.3-2.9 3.5 0 5.4 3.6 3.9 6.6C18.8 15.8 12 20 12 20Z"/>', 'fav'];
        $tabs[] = ['profile.show', 'Profil', request()->routeIs('profile.*') || request()->routeIs('orders.*'), '<circle cx="12" cy="8.5" r="3.8"/><path d="M4.5 20c.9-3.7 3.9-5.6 7.5-5.6s6.6 1.9 7.5 5.6"/>', null];
        if (auth()->user()->is_admin) {
            $tabs[] = ['admin.dashboard', 'Admin', request()->routeIs('admin.*'), '<path d="M12 3.5 4.5 6.6v5.2c0 4.3 3 7.4 7.5 8.7 4.5-1.3 7.5-4.4 7.5-8.7V6.6L12 3.5Z"/><path d="m9 12 2.3 2.3L15.3 10"/>', null];
        }
    } else {
        $tabs[] = ['login', 'Masuk', request()->routeIs('login') || request()->routeIs('register'), '<path d="M14 4.5h4.5a1.5 1.5 0 0 1 1.5 1.5v12a1.5 1.5 0 0 1-1.5 1.5H14"/><path d="M4 12h10m-3.5-3.5L14 12l-3.5 3.5"/>', null];
    }
@endphp
<nav aria-label="Menu bawah" class="safe-bottom fixed inset-x-0 bottom-0 z-40 border-t border-aceh-gold/30 bg-aceh-emerald/95 text-white/75 backdrop-blur lg:hidden">
    <div class="grid" style="grid-template-columns: repeat({{ count($tabs) }}, minmax(0, 1fr));">
        @foreach ($tabs as [$routeName, $label, $active, $icon, $badge])
            <a href="{{ route($routeName) }}" @if ($active) aria-current="page" @endif
               class="tab-link relative flex flex-col items-center gap-1 pb-2 pt-2.5 text-[11px] font-semibold">
                <span class="relative">
                    <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                    @if ($badge === 'fav')
                        <span data-fav-count class="{{ $favTotal ? '' : 'hidden' }} absolute -right-2.5 -top-1.5 min-w-[1.1rem] rounded-full bg-aceh-gold px-1 py-0.5 text-center text-[10px] font-bold leading-none text-aceh-emerald">{{ $favTotal }}</span>
                    @elseif ($badge === 'cart')
                        <span data-cart-count class="cart-badge {{ $cartCount ? '' : 'hidden' }} absolute -right-2.5 -top-1.5 min-w-[1.1rem] rounded-full bg-aceh-gold px-1 py-0.5 text-center text-[10px] font-bold leading-none text-aceh-emerald">{{ $cartCount }}</span>
                    @endif
                </span>
                {{ $label }}
            </a>
        @endforeach
    </div>
</nav>

<script>
    (() => {
        const targets = Array.from(document.querySelectorAll('[data-reveal]'));
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const header = document.querySelector('.site-header');

        if (header) {
            const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
            window.addEventListener('scroll', updateHeader, { passive: true });
            updateHeader();
        }

        if (reducedMotion || !('IntersectionObserver' in window)) {
            targets.forEach((target) => target.classList.add('is-visible'));
            return;
        }

        document.documentElement.classList.add('js-reveal');

        document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
            Array.from(group.children)
                .filter((child) => child.hasAttribute('data-reveal'))
                .forEach((child, index) => {
                    child.style.setProperty('--reveal-delay', `${Math.min(index, 5) * 90}ms`);
                });
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                entry.target.classList.toggle('is-visible', entry.isIntersecting);
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

        targets.forEach((target) => observer.observe(target));

        const parallax = document.querySelector('[data-parallax]');
        if (parallax) {
            let framePending = false;
            const updateParallax = () => {
                const bounds = parallax.getBoundingClientRect();
                if (bounds.bottom > 0 && bounds.top < window.innerHeight) {
                    const offset = (bounds.top + bounds.height / 2 - window.innerHeight / 2) * -0.035;
                    parallax.style.transform = `translate3d(0, ${offset}px, 0) scale(1.08)`;
                }
                framePending = false;
            };
            const requestParallaxUpdate = () => {
                if (!framePending) {
                    window.requestAnimationFrame(updateParallax);
                    framePending = true;
                }
            };
            window.addEventListener('scroll', requestParallaxUpdate, { passive: true });
            updateParallax();
        }
    })();
</script>

<script>
    // Tombol favorit: simpan/hapus tanpa memuat ulang halaman
    (() => {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

        const render = (action, fav) => {
            document.querySelectorAll('[data-fav-form]').forEach((form) => {
                if (form.getAttribute('action') !== action) return;
                const btn = form.querySelector('.fav-btn');
                const label = fav ? 'Hapus dari favorit' : 'Simpan ke favorit';
                btn.classList.toggle('is-fav', fav);
                btn.setAttribute('aria-pressed', fav ? 'true' : 'false');
                btn.title = label;
                btn.querySelector('svg').setAttribute('fill', fav ? 'currentColor' : 'none');
            });
        };

        document.querySelectorAll('[data-fav-form]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const btn = form.querySelector('button');
                btn.disabled = true;
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}) },
                        body: new FormData(form),
                    });
                    if (!res.ok) throw new Error('gagal');
                    const data = await res.json();
                    render(form.getAttribute('action'), data.favorite);
                    document.querySelectorAll('[data-fav-count]').forEach((el) => {
                        el.textContent = data.count;
                        el.classList.toggle('hidden', data.count === 0);
                    });
                    if (!data.favorite && form.hasAttribute('data-remove-card')) {
                        const card = form.parentElement;
                        card.style.transition = 'opacity 300ms ease, transform 300ms ease';
                        card.style.opacity = '0';
                        card.style.transform = 'scale(.96)';
                        setTimeout(() => card.remove(), 320);
                    }
                } catch (e) {
                    form.submit(); // cadangan: kirim form biasa
                } finally {
                    btn.disabled = false;
                }
            });
        });
    })();
</script>

</body>
</html>
