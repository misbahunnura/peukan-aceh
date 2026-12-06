{{-- Tombol Edit lapak, hanya terlihat oleh admin --}}
@if (auth()->check() && auth()->user()->is_admin)
    <a href="{{ route('admin.lapak.edit', $stall) }}"
       class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-3 text-xs font-semibold text-white hover:border-aceh-gold hover:text-aceh-gold">
        Edit lapak
    </a>
@endif
