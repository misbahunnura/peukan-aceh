@props(['category', 'size' => 'sm'])

@php
    $tones = [
        'kopi-minuman' => 'bg-[#E3C47A] text-aceh-emerald',
        'kuliner-pidie' => 'bg-[#D98C68] text-white',
        'camilan-tradisional' => 'bg-[#C7925E] text-white',
        'hasil-bumi-pidie' => 'bg-[#9BAB76] text-aceh-emerald',
        'bumbu-dapur' => 'bg-[#C6A15C] text-aceh-emerald',
    ];
    $sizes = [
        'sm' => 'h-2.5 w-2.5',
        'lg' => 'h-9 w-9 shadow-md shadow-black/20 ring-1 ring-white/35',
    ];
    $tone = $tones[$category->slug] ?? 'bg-aceh-gold text-aceh-emerald';
    $dimension = $sizes[$size] ?? $sizes['sm'];
@endphp

<span aria-hidden="true" class="inline-flex shrink-0 items-center justify-center rounded-full {{ $dimension }} {{ $tone }}">
    @if ($size === 'lg')
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
            <path d="m12 2.8 2.7 5.8 6.3.7-4.7 4.3 1.3 6.3L12 16.7 6.4 20l1.3-6.3L3 9.3l6.3-.7L12 2.8Z"/>
        </svg>
    @endif
</span>
