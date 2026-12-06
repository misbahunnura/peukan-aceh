@props(['product', 'removeCard' => false, 'big' => false])

@php
    $categoryImages = [
        'Kopi & Minuman' => '302899',
        'Kuliner Pidie' => '1640777',
        'Camilan Tradisional' => '6044228',
        'Hasil Bumi Pidie' => '1300972',
        'Bumbu Dapur' => '264537',
    ];
    $categoryName = $product->category->name ?? '';
    $image = $categoryImages[$categoryName] ?? '302899';
@endphp

<div class="relative flex h-full flex-col {{ $big ? 'col-span-2' : '' }}">
<a href="{{ route('products.show', $product) }}"
   class="group relative isolate block w-full flex-1 overflow-hidden rounded-[1.25rem] bg-aceh-emerald shadow-md shadow-aceh-emerald/10 ring-1 ring-black/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aceh-gold {{ $big ? 'aspect-[4/3] lg:aspect-auto lg:min-h-[28rem]' : 'aspect-[3/4]' }}">
    @if ($product->image_url)
        {{-- Foto upload (sering potret): tampil utuh, sisanya diisi versi blur supaya tidak terpotong --}}
        <img src="{{ $product->image_url }}" alt="" aria-hidden="true" loading="lazy"
             class="absolute inset-0 -z-10 h-full w-full scale-125 object-cover opacity-70 blur-2xl">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async"
             class="absolute inset-0 -z-10 h-full w-full object-contain transition duration-700 group-hover:scale-105">
    @else
        <img src="https://images.pexels.com/photos/{{ $image }}/pexels-photo-{{ $image }}.jpeg?auto=compress&cs=tinysrgb&w=900"
             alt="{{ $product->name }}" loading="lazy" decoding="async"
             class="absolute inset-0 -z-10 h-full w-full object-cover transition duration-700 group-hover:scale-105">
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-[#0B261E] via-[#0B261E]/35 to-transparent {{ $big ? 'via-40%' : 'via-45%' }}"></div>

    <span class="absolute left-3 top-3 flex items-center gap-1.5 rounded-full bg-aceh-emerald/85 py-1 pl-1.5 pr-2.5 text-[11px] font-semibold text-white backdrop-blur">
        <x-category-marker :category="$product->category" />
        <span class="max-w-[7rem] truncate">{{ $categoryName }}</span>
    </span>

    <div class="absolute inset-x-0 bottom-0 p-3.5 text-white sm:p-4 {{ $big ? 'lg:p-6' : '' }}">
        @if ($product->is_featured)
            <span class="mb-2 inline-block rounded-full bg-aceh-gold px-2.5 py-0.5 text-[10px] font-bold text-aceh-emerald">Pilihan</span>
        @endif
        <h3 class="line-2 font-display font-bold leading-tight {{ $big ? 'text-xl sm:text-2xl lg:text-3xl' : 'text-[15px] sm:text-base' }}">{{ $product->name }}</h3>
        <p class="mt-1.5 flex flex-wrap items-baseline gap-x-1 {{ $big ? 'text-lg' : 'text-sm' }}">
            <span class="font-bold text-aceh-gold">{{ $product->rupiah }}</span>
            <span class="text-[11px] text-white/70">/ {{ $product->unit }}</span>
        </p>
        @if (($product->reviews_count ?? 0) > 0)
            <p class="mt-1 flex items-center gap-1 text-[11px] text-white/85" aria-label="Rating {{ number_format($product->reviews_avg_rating, 1) }} dari 5, {{ $product->reviews_count }} ulasan">
                <svg aria-hidden="true" class="h-3.5 w-3.5 text-aceh-gold" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.8 2.7 5.8 6.3.7-4.7 4.3 1.3 6.3L12 16.7 6.4 20l1.3-6.3L3 9.3l6.3-.7L12 2.8Z"/></svg>
                <span class="font-semibold">{{ number_format($product->reviews_avg_rating, 1) }}</span>
                <span class="text-white/60">({{ $product->reviews_count }})</span>
            </p>
        @endif
        <p class="mt-1 truncate text-[11px] text-white/70">{{ $product->stall->name }}@if ($product->stall->region), {{ $product->stall->region }}@endif</p>
    </div>
</a>
@include('partials.favorite-button', ['product' => $product, 'class' => 'absolute right-3 top-3 z-10', 'removeCard' => $removeCard])
@include('partials.admin-product-actions', ['product' => $product])
</div>
