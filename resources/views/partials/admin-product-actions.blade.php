{{-- Tombol Edit & Hapus produk, hanya terlihat oleh admin --}}
@if (auth()->check() && auth()->user()->is_admin)
    <div class="mt-3 flex items-center gap-2 {{ $class ?? '' }}">
        <a href="{{ route('admin.produk.edit', $product) }}"
           class="rounded-full border border-aceh-emerald/30 bg-white px-4 py-1.5 text-xs font-semibold text-aceh-emerald hover:bg-aceh-sage">
            Edit
        </a>
        <form action="{{ route('admin.produk.destroy', $product) }}" method="POST"
              onsubmit="return confirm('Hapus produk &quot;{{ addslashes($product->name) }}&quot;? Tindakan ini tidak bisa dibatalkan.')">
            @csrf
            @method('DELETE')
            <input type="hidden" name="from_site" value="1">
            <button type="submit" class="rounded-full border border-red-200 bg-white px-4 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                Hapus
            </button>
        </form>
    </div>
@endif
