@extends('layouts.app')

@section('title', $stall->name)

@section('content')
    <a href="{{ route('home') }}#lapak-umkm"
       class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-aceh-emerald hover:text-aceh-gold">
        <span aria-hidden="true">←</span> Kembali ke lapak
    </a>

    <section class="relative isolate overflow-hidden rounded-[1.5rem] bg-aceh-emerald text-white shadow-xl shadow-aceh-emerald/15 lg:rounded-[2rem]">
        <div class="grid lg:grid-cols-[.8fr_1.2fr]">
            @if ($stall->photo_url)
                <div class="relative aspect-[4/3] lg:aspect-auto lg:min-h-[26rem]">
                    <img src="{{ $stall->photo_url }}" alt="Foto {{ $stall->owner }}, pemilik {{ $stall->name }}" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-aceh-emerald via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:via-transparent lg:to-aceh-emerald"></div>
                </div>
            @else
                <div class="flex items-center justify-center bg-[#0B261E] py-10 lg:min-h-[26rem]">
                    <span class="flex h-28 w-28 items-center justify-center rounded-[2rem] border border-aceh-gold/50 font-display text-6xl font-extrabold text-aceh-gold">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($stall->name, 0, 1)) }}
                    </span>
                </div>
            @endif

            <div class="px-5 pb-9 pt-5 sm:px-10 lg:flex lg:flex-col lg:justify-center lg:py-12">
                @if ($stall->region)
                    <span class="inline-block rounded-full bg-aceh-gold px-3 py-1 text-xs font-bold text-aceh-emerald">{{ $stall->region }}</span>
                @endif
                <h1 class="mt-3 font-display text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl">{{ $stall->name }}</h1>
                <p class="mt-2 text-sm text-white/70">{{ $stall->owner }}, {{ $stall->village }}</p>
                <p class="mt-4 max-w-xl text-[15px] leading-7 text-white/85">{{ $stall->description }}</p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if ($stall->whatsapp)
                        <a href="https://wa.me/{{ $stall->whatsapp }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 rounded-full bg-aceh-gold px-6 py-3.5 text-sm font-bold text-aceh-emerald transition hover:bg-[#E8C77E] active:scale-[.98]">
                            Hubungi via WhatsApp <span aria-hidden="true">↗</span>
                        </a>
                    @endif
                    @include('partials.admin-stall-actions', ['stall' => $stall])
                </div>
                <p class="mt-5 text-sm text-white/60">{{ $stall->products->count() }} produk lokal</p>
            </div>
        </div>
        <div aria-hidden="true" class="rebung text-aceh-gold"></div>
    </section>

    @if ($stall->story)
        <section class="mx-auto max-w-3xl px-1 py-12 sm:py-16">
            <h2 class="font-display text-2xl font-bold text-aceh-emerald sm:text-3xl">Cerita di balik lapak</h2>
            <div class="mt-5 border-l-4 border-aceh-gold pl-5 sm:pl-7">
                @foreach (preg_split('/\R{2,}/', trim($stall->story)) as $paragraph)
                    <p class="font-display text-xl font-medium leading-[1.6] text-aceh-charcoal sm:text-2xl sm:leading-[1.55] {{ $loop->first ? '' : 'mt-5' }}">{{ $paragraph }}</p>
                @endforeach
            </div>
            <p class="mt-5 pl-6 text-sm font-semibold text-stone-500 sm:pl-8">{{ $stall->owner }}, {{ $stall->village }}</p>
        </section>
    @endif

    <section class="{{ $stall->story ? '' : 'pt-10' }} pb-4">
        <h2 class="mb-5 font-display text-3xl font-extrabold tracking-tight text-aceh-charcoal">Produk dari {{ $stall->name }}</h2>
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            @foreach ($stall->products as $product)
                @php $product->setRelation('stall', $stall); @endphp
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
@endsection
