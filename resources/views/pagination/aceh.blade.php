@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Halaman" class="flex flex-wrap items-center justify-center gap-1.5">
        @if ($paginator->onFirstPage())
            <span class="rounded-full border border-[#e0dacb] px-4 py-2 text-sm text-stone-400">← Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-full border border-[#e0dacb] bg-white px-4 py-2 text-sm font-semibold text-aceh-emerald hover:border-aceh-gold">← Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-sm text-stone-400">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="hidden min-w-[2.5rem] rounded-full bg-aceh-emerald px-3 py-2 text-center text-sm font-bold text-white sm:inline-block">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="hidden min-w-[2.5rem] rounded-full border border-[#e0dacb] bg-white px-3 py-2 text-center text-sm font-semibold text-stone-600 hover:border-aceh-gold sm:inline-block" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        <span class="px-2 text-sm font-semibold text-stone-500 sm:hidden">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-full border border-[#e0dacb] bg-white px-4 py-2 text-sm font-semibold text-aceh-emerald hover:border-aceh-gold">Berikutnya →</a>
        @else
            <span class="rounded-full border border-[#e0dacb] px-4 py-2 text-sm text-stone-400">Berikutnya →</span>
        @endif
    </nav>
@endif
