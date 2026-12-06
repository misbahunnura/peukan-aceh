@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $categoryImages = [
            'Kopi & Minuman' => '302899',
            'Kuliner Pidie' => '1640777',
            'Camilan Tradisional' => '6044228',
            'Hasil Bumi Pidie' => '1300972',
            'Bumbu Dapur' => '264537',
        ];

        $heroProduct = $featured->first(fn ($p) => $p->image_url);
        $acehHouseImage = 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e3/Rumoh_Aceh_-_Aceh_Pavilion_TMII_%282025%29_-_img_01.jpg/1280px-Rumoh_Aceh_-_Aceh_Pavilion_TMII_%282025%29_-_img_01.jpg';
        $regionPhotos = [
            'Geumpang' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f7/KITLV_A180_-_Huis_te_Geumpang%2C_KITLV_79272.tiff/lossy-page1-1280px-KITLV_A180_-_Huis_te_Geumpang%2C_KITLV_79272.tiff.jpg',
            'Sigli' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/ed/KOTA_SIGLI.JPG/1280px-KOTA_SIGLI.JPG',
            'Mutiara' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0b/Pidie_Aceh.jpg/960px-Pidie_Aceh.jpg',
            'Tangse' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/6/68/Blang_Tangse.jpg/1280px-Blang_Tangse.jpg',
        ];

        // Produk unggulan: kalau cukup banyak, yang pertama tampil besar
        $big = $featured->count() >= 5;
        if ($big) {
            $keep = 5 + intdiv($featured->count() - 5, 4) * 4;
            $featured = $featured->take($keep);
        }

        $ribbon = $categories->pluck('name')->merge($regions->keys())->values();
        $tones = ['#0B261E', '#123C32', '#1D5948', '#123C32'];
    @endphp

    {{-- HERO --}}
    <section class="motion-hero relative isolate flex min-h-[calc(100svh-11rem)] flex-col justify-end overflow-hidden rounded-[1.5rem] bg-aceh-emerald text-white shadow-xl shadow-aceh-emerald/20 sm:min-h-[560px] lg:min-h-[640px] lg:rounded-[2rem]">
        @if ($heroImage)
            <img src="{{ $heroImage }}" alt="{{ $heroProduct?->name ?? 'Pilihan produk khas Pidie' }}" fetchpriority="high"
                 class="hero-custom-photo absolute inset-0 -z-20 h-full w-full object-cover">
        @else
            <img src="{{ $acehHouseImage }}" alt="" aria-hidden="true" class="hero-house-background absolute inset-0 -z-30 h-full w-full object-cover">
        @endif
        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-t from-[#0B261E] via-[#0B261E]/80 to-[#0B261E]/15 lg:bg-gradient-to-r lg:from-[#0B261E]/90 lg:via-[#0B261E]/55 lg:to-transparent"></div>
        <div aria-hidden="true" class="hero-ornament-layer">
            <svg viewBox="0 0 1440 900" preserveAspectRatio="none" role="presentation">
                <defs>
                    <pattern id="aceh-weave" width="22" height="22" patternUnits="userSpaceOnUse">
                        <path d="M11 0 22 11 11 22 0 11Z M11 5 17 11 11 17 5 11Z" fill="none" stroke="#E8C77E" stroke-width="1"/>
                        <path d="M0 0 22 22M22 0 0 22" fill="none" stroke="#D6B66D" stroke-width=".55"/>
                    </pattern>
                    <linearGradient id="aceh-ribbon" x1="0" x2="1">
                        <stop offset="0" stop-color="#D6B66D" stop-opacity="0"/>
                        <stop offset=".48" stop-color="#E8C77E" stop-opacity=".85"/>
                        <stop offset="1" stop-color="#D6B66D" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M0 0h180L0 180zM1440 0h-180l180 180zM0 900V720l180 180zM1440 900V720l-180 180z" fill="url(#aceh-weave)" opacity=".56"/>
                <path d="M0 156V34Q0 0 34 0h122M0 112 112 0M0 76 76 0M1440 156V34q0-34-34-34h-122m156 112L1328 0m112 76L1364 0M0 744v122q0 34 34 34h122M0 788l112 112m-112-76 76 76m1364-156v122q0 34-34 34h-122m156-112-112 112m112-76-76 76" fill="none" stroke="#E8C77E" stroke-width="2" opacity=".8"/>
                <path d="M0 720C170 756 280 832 420 900M1440 690c-140 90-240 153-404 210" fill="none" stroke="url(#aceh-ribbon)" stroke-width="3"/>
            </svg>
        </div>
        <svg aria-hidden="true" class="hero-floating-leaf hero-floating-leaf--one" viewBox="0 0 64 64" fill="none">
            <path d="M9 52C13 20 32 8 56 10c1 24-11 43-43 45" fill="currentColor" fill-opacity=".72"/>
            <path d="M13 53 48 18M26 39l-2-14m12 3 12-1" stroke="#F5F0E5" stroke-opacity=".75" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <svg aria-hidden="true" class="hero-floating-leaf hero-floating-leaf--two" viewBox="0 0 64 64" fill="none">
            <path d="M9 52C13 20 32 8 56 10c1 24-11 43-43 45" fill="currentColor" fill-opacity=".72"/>
            <path d="M13 53 48 18M26 39l-2-14m12 3 12-1" stroke="#F5F0E5" stroke-opacity=".75" stroke-width="2" stroke-linecap="round"/>
        </svg>

        @if ($heroProduct && ! $heroImage)
            <a href="{{ route('products.show', $heroProduct) }}"
               class="absolute right-4 top-4 max-w-[60%] truncate rounded-full bg-aceh-emerald/80 px-3.5 py-1.5 text-xs font-semibold text-white backdrop-blur hover:bg-aceh-emerald sm:right-6 sm:top-6">
                {{ $heroProduct->name }}
            </a>
        @else
            <span class="absolute right-4 top-4 rounded-full bg-aceh-emerald/80 px-3.5 py-1.5 text-xs font-semibold text-white backdrop-blur sm:right-6 sm:top-6">Cita rasa khas Pidie</span>
        @endif

        <div class="px-5 pb-6 pt-24 sm:px-10 sm:pb-10 lg:max-w-4xl lg:px-16 lg:pb-14">
            <p class="mb-4 flex items-center gap-3 text-sm font-medium text-aceh-gold">
                <span class="h-px w-8 bg-aceh-gold"></span>
                <svg aria-hidden="true" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 2.8 14.2 7l4.6-.7-.7 4.6 4.1 2.2-4.1 2.2.7 4.6-4.6-.7-2.2 4.1-2.2-4.1-4.6.7.7-4.6L1.8 13l4.1-2.2-.7-4.6 4.6.7L12 2.8Z"/>
                    <circle cx="12" cy="13" r="2.2"/>
                </svg>
                Warisan Rasa, Kebanggaan Pidie
            </p>
            <h1 class="font-display text-[2.6rem] font-extrabold leading-[1.02] tracking-tight [text-wrap:balance] sm:text-6xl lg:text-7xl xl:text-[5.25rem]">
                Kenali cita rasa Pidie<br>dalam setiap <span class="hero-highlight">pilihan.</span>
            </h1>
            <p class="mt-5 max-w-md text-[15px] leading-7 text-white/80 sm:text-base">
                Dari emping mulieng hingga hasil bumi pilihan, jelajahi produk UMKM Pidie yang membawa cerita dari setiap gampong.
            </p>
            <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-3">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-3 rounded-full bg-aceh-gold px-7 py-4 text-sm font-bold text-aceh-emerald shadow-lg shadow-black/20 transition hover:bg-[#E8C77E] active:scale-[.98]">
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 5h2l2.2 10.1a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 1.9-1.5L21 8H6"/>
                        <circle cx="10" cy="20" r="1"/>
                        <circle cx="18" cy="20" r="1"/>
                    </svg>
                    Jelajahi Produk <span aria-hidden="true">→</span>
                </a>
                <span class="text-sm text-white/65">Pilihan lokal, penuh cerita</span>
            </div>

            <dl class="hero-stats mt-8">
                <div class="hero-stat">
                    <dt class="hero-stat-label">Produk Lokal</dt>
                    <dd class="hero-stat-value">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 4l9 6.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 19.5z"/><path d="M8 21v-7h8v7M8 10h.01M12 10h.01M16 10h.01"/></svg>
                        <span>{{ $totalProducts }}</span>
                    </dt>
                </div>
                <div class="hero-stat">
                    <dt class="hero-stat-label">Lapak UMKM</dt>
                    <dd class="hero-stat-value">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3.5 20v-1.2A5.5 5.5 0 0 1 9 13.3a5.5 5.5 0 0 1 5.5 5.5V20zM15 14a4.5 4.5 0 0 1 5.5 4.4V20h-4"/></svg>
                        <span>{{ $totalStalls }}</span>
                    </dt>
                </div>
                @if ($regions->count())
                    <div class="hero-stat">
                        <dt class="hero-stat-label">Daerah</dt>
                        <dd class="hero-stat-value">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1L3.2 9.4l6.1-.9z"/></svg>
                            <span>{{ $regions->count() }}</span>
                        </dt>
                    </div>
                @endif
            </dl>
        </div>
        <a href="#jelajahi-daerah" class="hero-scroll-hint">
            <span class="hero-scroll-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v15m-6-6 6 6 6-6"/></svg></span>
            Scroll untuk jelajahi
        </a>
        <a class="hero-photo-credit" href="https://commons.wikimedia.org/wiki/File:Rumoh_Aceh_-_Aceh_Pavilion_TMII_(2025)_-_img_01.jpg" target="_blank" rel="noopener noreferrer">
            Foto Rumoh Aceh: Chainwit. · CC BY 4.0
        </a>
        <div aria-hidden="true" class="rebung text-aceh-gold"></div>
    </section>

    {{-- PITA BERJALAN --}}
    @if ($ribbon->count())
        <div aria-hidden="true" class="-mx-4 mt-6 overflow-hidden bg-aceh-emerald py-3.5 text-aceh-gold sm:mx-0 sm:rounded-full">
            <div class="marquee-track">
                @for ($i = 0; $i < 2; $i++)
                    <div class="flex shrink-0 items-center">
                        @foreach ($ribbon->concat($ribbon) as $word)
                            <span class="px-5 font-display text-lg font-bold text-white sm:text-xl">{{ $word }}</span>
                            <span class="rebung rebung-dot text-aceh-gold"></span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    @endif

    {{-- JELAJAHI PER DAERAH --}}
    @if ($regions->count())
        <section id="jelajahi-daerah" class="scroll-mt-24 pt-12 sm:pt-16">
            <div class="mb-5 flex items-end justify-between gap-4 sm:mb-7">
                <div>
                    <h2 class="font-display text-3xl font-extrabold tracking-tight text-aceh-charcoal sm:text-4xl">Jelajahi per daerah</h2>
                    <p class="mt-1.5 text-sm text-stone-500">Setiap daerah di Pidie punya hasil bumi dan cita rasa yang istimewa.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach ($regions->take(8) as $region => $count)
                    <a href="{{ route('products.index', ['daerah' => $region]) }}"
                       class="group relative isolate flex aspect-[5/4] flex-col justify-between overflow-hidden rounded-[1.25rem] p-4 text-white transition active:scale-[.98] sm:aspect-[4/3] sm:p-5"
                       style="background: {{ $tones[$loop->index % count($tones)] }}">
                        <img src="{{ $regionPhotos[$region] ?? $acehHouseImage }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                             class="absolute inset-0 z-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <span aria-hidden="true" class="absolute inset-0 z-10 bg-gradient-to-t from-[#071813]/70 via-[#071813]/15 to-transparent opacity-40"></span>
                        <span aria-hidden="true" class="rebung absolute inset-x-0 bottom-0 z-10 h-[22px] text-aceh-gold/25 transition group-hover:text-aceh-gold/60"></span>
                        <span class="relative z-20 flex h-9 w-9 items-center justify-center rounded-full bg-aceh-emerald/75 text-aceh-gold backdrop-blur-sm transition group-hover:bg-aceh-gold group-hover:text-aceh-emerald" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        </span>
                        <span class="relative z-20">
                            <span class="block font-display text-2xl font-bold leading-tight sm:text-3xl">{{ $region }}</span>
                            <span class="mt-0.5 block text-xs text-white/70">{{ $count }} produk</span>
                        </span>
                    </a>
                @endforeach
            </div>
            <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-[10px] text-stone-500">
                <a href="https://commons.wikimedia.org/wiki/File:KITLV_A180_-_Huis_te_Geumpang,_KITLV_79272.tiff" target="_blank" rel="noopener noreferrer" class="hover:text-aceh-emerald">Geumpang: KITLV 79272 · CC BY 4.0</a>
                <a href="https://commons.wikimedia.org/wiki/File:KOTA_SIGLI.JPG" target="_blank" rel="noopener noreferrer" class="hover:text-aceh-emerald">Sigli: Ayie7791 · CC BY-SA 4.0</a>
                <a href="https://commons.wikimedia.org/wiki/File:Pidie_Aceh.jpg" target="_blank" rel="noopener noreferrer" class="hover:text-aceh-emerald">Pidie: OJI 007 · CC BY-SA 4.0</a>
                <a href="https://commons.wikimedia.org/wiki/File:Blang_Tangse.jpg" target="_blank" rel="noopener noreferrer" class="hover:text-aceh-emerald">Tangse: Si Gam · CC BY-SA 4.0</a>
            </div>
        </section>
    @endif

    {{-- KATEGORI --}}
    <section class="pt-12 sm:pt-16">
        <div class="mb-5 sm:mb-7">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-aceh-charcoal sm:text-4xl">Kategori pilihan</h2>
            <p class="mt-1.5 text-sm text-stone-500">Dari hasil bumi sampai karya para perajin.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-5">
            @foreach ($categories as $cat)
                @php
                    $categoryImage = $categoryImages[$cat->name] ?? '302899';
                    $wide = $loop->last && $loop->count % 2 === 1;
                @endphp
                <a href="{{ route('products.index', ['kategori' => $cat->slug]) }}"
                   class="group relative isolate flex flex-col justify-end overflow-hidden rounded-[1.25rem] bg-aceh-emerald p-4 text-white transition active:scale-[.98] {{ $wide ? 'col-span-2 aspect-[2/1] sm:col-span-1 sm:aspect-[4/5]' : 'aspect-[4/5]' }}">
                    <img src="{{ $cat->image_url ?? 'https://images.pexels.com/photos/'.$categoryImage.'/pexels-photo-'.$categoryImage.'.jpeg?auto=compress&cs=tinysrgb&w=700' }}"
                         alt="" loading="lazy" decoding="async"
                         class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-[#0B261E]/90 via-[#0B261E]/25 to-transparent"></div>
                    <span class="absolute left-3 top-3"><x-category-marker :category="$cat" size="lg" /></span>
                    <h3 class="font-display text-lg font-bold leading-tight">{{ $cat->name }}</h3>
                    <p class="mt-0.5 text-xs text-white/70">{{ $cat->products_count }} produk</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- PRODUK UNGGULAN --}}
    <section class="pt-12 sm:pt-16">
        <div class="mb-5 flex items-end justify-between gap-4 sm:mb-7">
            <div>
                <h2 class="font-display text-3xl font-extrabold tracking-tight text-aceh-charcoal sm:text-4xl">Produk unggulan</h2>
                <p class="mt-1.5 text-sm text-stone-500">Pilihan istimewa dari lapak-lapak lokal.</p>
            </div>
            <a href="{{ route('products.index') }}" class="shrink-0 pb-1 text-sm font-bold text-aceh-emerald underline decoration-aceh-gold decoration-2 underline-offset-4">Lihat semua</a>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 {{ $big ? 'lg:grid-flow-dense' : '' }}">
            @foreach ($featured as $product)
                @if ($big && $loop->first)
                    <div class="col-span-2 lg:row-span-2">
                        <x-product-card :product="$product" :big="true" />
                    </div>
                @else
                    <x-product-card :product="$product" />
                @endif
            @endforeach
        </div>
    </section>

    {{-- LAPAK UMKM --}}
    <section id="lapak-umkm" class="scroll-mt-24 pt-12 sm:pt-16">
        <div class="mb-5 sm:mb-7">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-aceh-charcoal sm:text-4xl">Lapak UMKM Pidie</h2>
            <p class="mt-1.5 max-w-md text-sm text-stone-500">Kenali pelaku UMKM Pidie yang mengolah hasil bumi dan menjaga cita rasa daerah.</p>
        </div>
        <div class="grid gap-3 sm:gap-4 md:grid-cols-2">
            @foreach ($stalls as $stall)
                <a href="{{ route('stalls.show', $stall) }}"
                   class="group flex gap-4 rounded-[1.25rem] bg-white p-4 shadow-sm ring-1 ring-[#e9e4d8] transition active:scale-[.99] hover:ring-aceh-gold/60 sm:p-5">
                    @if ($stall->photo_url)
                        <img src="{{ $stall->photo_url }}" alt="" loading="lazy" class="h-16 w-16 shrink-0 rounded-2xl object-cover sm:h-20 sm:w-20">
                    @else
                        <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-aceh-emerald font-display text-2xl font-bold text-aceh-gold sm:h-20 sm:w-20">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($stall->name, 0, 1)) }}
                        </span>
                    @endif
                    <span class="min-w-0 flex-1">
                        <span class="flex items-start justify-between gap-3">
                            <span class="font-display text-lg font-bold leading-snug text-aceh-charcoal sm:text-xl">{{ $stall->name }}</span>
                            @if ($stall->region)
                                <span class="shrink-0 rounded-full bg-aceh-gold/25 px-2.5 py-0.5 text-[11px] font-bold text-aceh-emerald">{{ $stall->region }}</span>
                            @endif
                        </span>
                        <span class="mt-0.5 block text-xs text-stone-500">{{ $stall->owner }}, {{ $stall->village }}</span>
                        <span class="line-2 mt-2 block text-sm leading-6 text-stone-600">{{ $stall->description }}</span>
                        <span class="mt-3 inline-flex items-center gap-2 text-xs font-bold text-aceh-emerald">
                            {{ $stall->products_count }} produk <span class="h-px w-5 bg-aceh-gold"></span> Lihat lapak
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>
@endsection
