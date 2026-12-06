@props(['rating' => 0, 'size' => 'h-4 w-4'])
{{-- Bintang rating (hanya tampilan). Contoh: <x-stars :rating="4.5" /> --}}
<span class="inline-flex items-center gap-0.5" role="img" aria-label="Rating {{ number_format($rating, 1) }} dari 5">
    @for ($i = 1; $i <= 5; $i++)
        <svg aria-hidden="true" class="{{ $size }} {{ $i <= round($rating) ? 'text-aceh-gold' : 'text-stone-300' }}" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.8 2.7 5.8 6.3.7-4.7 4.3 1.3 6.3L12 16.7 6.4 20l1.3-6.3L3 9.3l6.3-.7L12 2.8Z"/></svg>
    @endfor
</span>
