@extends('layouts.app')

@section('title', $product->name)

@section('content')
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

    <a href="{{ route('products.index') }}"
       class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-aceh-emerald hover:text-aceh-gold">
        <span aria-hidden="true">←</span> Kembali ke katalog
    </a>

    <div class="grid items-start gap-6 lg:grid-cols-[1.05fr_.95fr] lg:gap-14">
        <div class="relative isolate overflow-hidden rounded-[1.5rem] bg-aceh-emerald shadow-xl shadow-aceh-emerald/15">
            <div class="relative aspect-square overflow-hidden sm:aspect-[4/3]">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="" aria-hidden="true"
                         class="absolute inset-0 h-full w-full scale-125 object-cover opacity-70 blur-2xl">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" fetchpriority="high"
                         class="relative h-full w-full object-contain">
                @else
                    <img src="https://images.pexels.com/photos/{{ $image }}/pexels-photo-{{ $image }}.jpeg?auto=compress&cs=tinysrgb&w=1600"
                         alt="{{ $product->name }}" fetchpriority="high"
                         class="h-full w-full object-cover">
                @endif
            </div>
            <span class="absolute left-3 top-3 flex items-center gap-1.5 rounded-full bg-aceh-emerald/85 py-1.5 pl-2 pr-3 text-xs font-semibold text-white backdrop-blur">
                <x-category-marker :category="$product->category" />{{ $categoryName }}
            </span>
            @include('partials.favorite-button', ['product' => $product, 'class' => 'absolute right-3 top-3 z-10'])
            <div aria-hidden="true" class="rebung absolute inset-x-0 bottom-0 text-aceh-gold"></div>
        </div>

        <div class="lg:py-4">
            <div class="flex flex-wrap items-center gap-2">
                @if ($product->is_featured)
                    <span class="rounded-full bg-aceh-gold px-3 py-1 text-xs font-bold text-aceh-emerald">Pilihan Peukan</span>
                @endif
                @if ($product->stall->region)
                    <a href="{{ route('products.index', ['daerah' => $product->stall->region]) }}"
                       class="rounded-full border border-aceh-emerald/25 bg-white px-3 py-1 text-xs font-semibold text-aceh-emerald hover:border-aceh-gold">
                        Asal: {{ $product->stall->region }}
                    </a>
                @endif
            </div>
            <h1 class="mt-3 font-display text-4xl font-extrabold leading-[1.05] tracking-tight text-aceh-charcoal sm:text-5xl">{{ $product->name }}</h1>
            <a href="#ulasan" class="mt-3 inline-flex items-center gap-2 text-sm text-stone-600 hover:text-aceh-emerald">
                @if ($product->reviews_count)
                    <x-stars :rating="$product->reviews_avg_rating" />
                    <span class="font-semibold text-aceh-charcoal">{{ number_format($product->reviews_avg_rating, 1) }}</span>
                    <span>({{ $product->reviews_count }} ulasan)</span>
                @else
                    <span>Belum ada ulasan</span>
                @endif
            </a>
            @include('partials.admin-product-actions', ['product' => $product])
            <p class="mt-4 font-display text-3xl font-bold text-aceh-emerald">
                {{ $product->rupiah }}
                <span class="font-sans text-sm font-normal text-stone-500">/ {{ $product->unit }}</span>
            </p>

            <div class="my-6 h-px bg-gradient-to-r from-aceh-gold/70 via-[#e6e1d6] to-transparent"></div>
            <h2 class="text-sm font-bold text-aceh-charcoal">Tentang produk</h2>
            <p class="mt-2 text-[15px] leading-7 text-stone-600">{{ $product->description }}</p>
            <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-aceh-sage/60 px-3 py-1.5 text-xs font-medium {{ $product->stock > 0 ? 'text-aceh-emerald' : 'text-red-700' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $product->stock > 0 ? 'bg-emerald-600' : 'bg-red-500' }}"></span>
                {{ $product->stock > 0 ? 'Stok tersedia: ' . $product->stock : 'Stok habis' }}
            </p>

            <a href="{{ route('stalls.show', $product->stall) }}"
               class="mt-6 flex items-center gap-4 rounded-2xl bg-white p-4 ring-1 ring-[#e9e4d8] transition hover:ring-aceh-gold/60">
                @if ($product->stall->photo_url)
                    <img src="{{ $product->stall->photo_url }}" alt="" class="h-12 w-12 shrink-0 rounded-xl object-cover">
                @else
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-aceh-emerald font-display text-lg font-bold text-aceh-gold">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($product->stall->name, 0, 1)) }}
                    </span>
                @endif
                <span class="min-w-0 flex-1">
                    <span class="block text-xs text-stone-500">Dijual oleh</span>
                    <span class="block truncate text-sm font-bold text-aceh-charcoal">{{ $product->stall->name }}</span>
                    <span class="block text-xs text-stone-500">{{ $product->stall->owner }}, {{ $product->stall->village }}</span>
                </span>
                <span class="text-aceh-gold" aria-hidden="true">↗</span>
            </a>

            @php
                $pesan = urlencode("Halo {$product->stall->name}, saya mau tanya soal {$product->name}.");
            @endphp
            {{-- Di HP bar ini menempel di atas bar tab supaya selalu terjangkau --}}
            <div class="h-20 lg:hidden"></div>
            <div class="fixed inset-x-3 z-30 lg:static lg:mt-5" style="bottom: calc(4.75rem + env(safe-area-inset-bottom, 0px));">
                <div class="flex items-stretch gap-2 rounded-full bg-white/95 p-1.5 shadow-xl shadow-black/20 ring-1 ring-black/10 backdrop-blur lg:bg-transparent lg:p-0 lg:shadow-none lg:ring-0">
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex min-w-0 flex-1 gap-2">
                            @csrf
                            <label for="qty" class="sr-only">Jumlah</label>
                            <input id="qty" type="number" name="quantity" value="1" min="1" max="{{ min($product->stock, 99) }}" inputmode="numeric"
                                   class="w-16 shrink-0 rounded-full border border-[#e0dacb] bg-white px-2 text-center text-sm font-semibold focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20">
                            <button type="submit"
                                    class="flex min-w-0 flex-1 items-center justify-center gap-2 rounded-full bg-aceh-emerald px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-aceh-emerald/20 transition hover:bg-[#1D5948] active:scale-[.98]">
                                <svg aria-hidden="true" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 4.5h2.2l1.7 9.2h9.6l1.6-6.7H7"/><circle cx="9.5" cy="18.5" r="1.3"/><circle cx="16.5" cy="18.5" r="1.3"/></svg>
                                <span class="truncate">Tambah ke Keranjang</span>
                            </button>
                        </form>
                    @else
                        <span class="flex flex-1 items-center justify-center rounded-full bg-stone-200 px-5 py-3.5 text-sm font-bold text-stone-500">Stok habis</span>
                    @endif
                    @if ($product->stall->whatsapp)
                        <a href="https://wa.me/{{ $product->stall->whatsapp }}?text={{ $pesan }}" target="_blank" rel="noopener"
                           aria-label="Tanya lapak via WhatsApp" title="Tanya lapak via WhatsApp"
                           class="flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#1f8f4e] px-4 text-sm font-bold text-white shadow-lg shadow-black/15 transition hover:bg-[#1a7a42] active:scale-[.98] lg:px-5">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.04 2a9.9 9.9 0 0 0-8.48 15.01L2.5 22l5.12-1.34A9.96 9.96 0 1 0 12.04 2Zm0 18.1a8.1 8.1 0 0 1-4.13-1.13l-.3-.18-3.04.8.81-2.97-.2-.31A8.14 8.14 0 1 1 12.04 20.1Zm4.46-6.1c-.25-.13-1.47-.73-1.7-.81-.23-.08-.4-.13-.56.13-.17.25-.64.8-.79.96-.14.17-.29.19-.54.06-.25-.13-1.05-.39-2-.1-.74-.66-1.24-1.48-1.39-.47-.14-.25-.02-.38.11-.5.12-.12.25-.29.37-.43.13-.15.17-.25.25-.42.09-.17.04-.31-.02-.44-.07-.12-.56-1.35-.77-1.85-.2-.48-.4-.41-.56-.42h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.09s.9 2.43 1.02 2.6c.13.17 1.77 2.7 4.29 3.78.6.26 1.07.41 1.44.52.6.19 1.15.16 1.58.1.48-.08 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.17-.48-.3Z"/>
                            </svg>
                            <span class="hidden lg:inline">Tanya lapak</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ULASAN --}}
    <section id="ulasan" class="mt-12 scroll-mt-24 border-t border-[#e5dfd3] pt-8 sm:mt-20 sm:pt-12">
        <h2 class="font-display text-3xl font-extrabold tracking-tight text-aceh-charcoal">Ulasan pembeli</h2>

        <div class="mt-6 grid items-start gap-8 lg:grid-cols-[320px_1fr] lg:gap-14">
            <div class="space-y-6">
                <div class="rounded-2xl bg-white p-5 ring-1 ring-[#e9e4d8]">
                    @if ($product->reviews_count)
                        <div class="flex items-center gap-4">
                            <p class="font-display text-5xl font-extrabold text-aceh-emerald">{{ number_format($product->reviews_avg_rating, 1) }}</p>
                            <div>
                                <x-stars :rating="$product->reviews_avg_rating" size="h-5 w-5" />
                                <p class="mt-1 text-xs text-stone-500">dari {{ $product->reviews_count }} ulasan</p>
                            </div>
                        </div>
                        <div class="mt-4 space-y-1.5">
                            @foreach ([5, 4, 3, 2, 1] as $star)
                                @php $n = $breakdown[$star] ?? 0; $pct = $product->reviews_count ? round($n / $product->reviews_count * 100) : 0; @endphp
                                <div class="flex items-center gap-2 text-xs text-stone-600">
                                    <span class="w-3 text-right">{{ $star }}</span>
                                    <span class="h-2 flex-1 overflow-hidden rounded-full bg-stone-100"><span class="block h-full rounded-full bg-aceh-gold" style="width: {{ $pct }}%"></span></span>
                                    <span class="w-6 text-right tabular-nums">{{ $n }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="font-display text-xl font-bold text-aceh-charcoal">Belum ada ulasan</p>
                        <p class="mt-1 text-sm text-stone-500">Jadilah yang pertama membagikan pengalamanmu.</p>
                    @endif
                </div>

                @auth
                    @php $ratingNow = (int) old('rating', $myReview?->rating ?? 0); @endphp
                    <form action="{{ route('reviews.store', $product) }}" method="POST" class="rounded-2xl bg-white p-5 ring-1 ring-[#e9e4d8]">
                        @csrf
                        <h3 class="text-sm font-bold text-aceh-charcoal">{{ $myReview ? 'Ulasanmu (bisa diubah)' : 'Tulis ulasan' }}</h3>
                        <fieldset class="mt-3">
                            <legend class="sr-only">Beri bintang</legend>
                            <div class="star-input flex flex-row-reverse justify-end gap-1">
                                @foreach ([5, 4, 3, 2, 1] as $star)
                                    <input type="radio" name="rating" id="star{{ $star }}" value="{{ $star }}" class="peer sr-only" @checked($ratingNow === $star) required>
                                    <label for="star{{ $star }}" title="{{ $star }} bintang" class="cursor-pointer">
                                        <span class="sr-only">{{ $star }} bintang</span>
                                        <svg aria-hidden="true" class="h-8 w-8 text-stone-300 transition" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.8 2.7 5.8 6.3.7-4.7 4.3 1.3 6.3L12 16.7 6.4 20l1.3-6.3L3 9.3l6.3-.7L12 2.8Z"/></svg>
                                    </label>
                                @endforeach
                            </div>
                            @error('rating') <p class="mt-2 text-xs text-red-700">{{ $message }}</p> @enderror
                        </fieldset>
                        <label for="comment" class="sr-only">Ulasan</label>
                        <textarea id="comment" name="comment" rows="3" maxlength="1000" placeholder="Ceritakan rasa, kualitas, atau pengirimannya (boleh dikosongkan)"
                                  class="mt-3 w-full rounded-xl border border-[#e0dacb] bg-aceh-ivory/50 px-4 py-3 text-sm focus:border-aceh-emerald focus:outline-none focus:ring-2 focus:ring-aceh-emerald/20">{{ old('comment', $myReview?->comment) }}</textarea>
                        @error('comment') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                        <button type="submit" class="mt-3 w-full rounded-full bg-aceh-emerald px-5 py-3 text-sm font-bold text-white hover:bg-[#1D5948]">{{ $myReview ? 'Perbarui ulasan' : 'Kirim ulasan' }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-2xl border border-dashed border-aceh-gold/70 bg-white/60 p-5 text-center text-sm font-semibold text-aceh-emerald hover:bg-white">
                        Masuk untuk menulis ulasan →
                    </a>
                @endauth
            </div>

            <div class="space-y-3">
                @forelse ($reviews as $review)
                    <article class="rounded-2xl bg-white p-5 ring-1 ring-[#e9e4d8]">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-aceh-emerald font-display text-base font-bold text-aceh-gold">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($review->user->name ?? '?', 0, 1)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-aceh-charcoal">{{ $review->user->name ?? 'Pengguna' }}</p>
                                <div class="mt-0.5 flex items-center gap-2 text-xs text-stone-500">
                                    <x-stars :rating="$review->rating" size="h-3.5 w-3.5" />
                                    <span>{{ $review->updated_at->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                            @if (auth()->check() && (auth()->id() === $review->user_id || auth()->user()->is_admin))
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            @endif
                        </div>
                        @if ($review->comment)
                            <p class="mt-3 whitespace-pre-line text-[15px] leading-7 text-stone-700">{{ $review->comment }}</p>
                        @endif
                    </article>
                @empty
                    <p class="rounded-2xl bg-white/60 p-6 text-sm text-stone-500 ring-1 ring-[#e9e4d8]">Belum ada ulasan untuk produk ini.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="mt-12 border-t border-[#e5dfd3] pt-8 sm:mt-20 sm:pt-12">
            <h2 class="mb-5 font-display text-3xl font-extrabold tracking-tight text-aceh-charcoal">Produk serupa</h2>
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach ($related as $item)
                    @php $item->setRelation('category', $product->category); @endphp
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
