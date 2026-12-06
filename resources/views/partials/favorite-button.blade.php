{{-- Tombol hati. Variabel: $product, $class (opsional posisi), $removeCard (opsional, true di halaman favorit) --}}
@php $isFav = in_array($product->getKey(), app('favorite.ids')); @endphp
@guest
    <a href="{{ route('login') }}" aria-label="Masuk untuk menyimpan {{ $product->name }} ke favorit" title="Masuk untuk menyimpan ke favorit"
       class="fav-btn flex h-9 w-9 items-center justify-center rounded-full border border-white/70 bg-white/90 shadow-sm hover:scale-110 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-aceh-gold {{ $class ?? '' }}">
        <svg aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none">
            <path stroke-linejoin="round" d="M12 21s-7-4.35-9.5-9.1C.9 8.6 2.9 4.5 6.7 4.5c2 0 3.7 1.1 5.3 3 1.6-1.9 3.3-3 5.3-3 3.8 0 5.8 4.1 4.2 7.4C19 16.65 12 21 12 21Z"/>
        </svg>
    </a>
@else
<form action="{{ route('favorites.toggle', $product) }}" method="POST"
      data-fav-form @if (! empty($removeCard)) data-remove-card @endif
      class="{{ $class ?? '' }}">
    @csrf
    <button type="submit"
            aria-pressed="{{ $isFav ? 'true' : 'false' }}"
            aria-label="{{ $isFav ? 'Hapus dari favorit' : 'Simpan ke favorit' }}: {{ $product->name }}"
            title="{{ $isFav ? 'Hapus dari favorit' : 'Simpan ke favorit' }}"
            class="fav-btn flex h-9 w-9 items-center justify-center rounded-full border border-white/70 bg-white/90 shadow-sm hover:scale-110 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-aceh-gold {{ $isFav ? 'is-fav' : '' }}">
        <svg aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
             fill="{{ $isFav ? 'currentColor' : 'none' }}">
            <path stroke-linejoin="round" d="M12 21s-7-4.35-9.5-9.1C.9 8.6 2.9 4.5 6.7 4.5c2 0 3.7 1.1 5.3 3 1.6-1.9 3.3-3 5.3-3 3.8 0 5.8 4.1 4.2 7.4C19 16.65 12 21 12 21Z"/>
        </svg>
    </button>
</form>
@endguest
