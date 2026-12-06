{{-- Isi halaman error. Variabel: $code, $heading, $message, $icon --}}
<section class="mx-auto flex min-h-[55vh] max-w-xl flex-col items-center justify-center py-10 text-center">
    <div class="relative">
        <p class="font-display text-[7rem] font-medium leading-none text-aceh-emerald/15 sm:text-[9rem]">{{ $code }}</p>
        <span class="absolute inset-0 flex items-center justify-center text-5xl" aria-hidden="true">{{ $icon }}</span>
    </div>
    <h1 class="mt-4 font-display text-3xl font-medium text-aceh-charcoal sm:text-4xl">{{ $heading }}</h1>
    <p class="mt-3 max-w-md text-sm leading-7 text-stone-500">{{ $message }}</p>
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ url('/') }}"
           class="inline-flex items-center gap-3 rounded-full bg-aceh-emerald px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-aceh-emerald/15 hover:-translate-y-0.5 hover:bg-[#1D5948]">
            Kembali ke beranda
        </a>
        <a href="{{ url('/produk') }}"
           class="inline-flex items-center rounded-full border border-aceh-emerald/30 bg-white px-6 py-3 text-sm font-semibold text-aceh-emerald hover:bg-aceh-sage">
            Lihat produk
        </a>
    </div>
</section>
