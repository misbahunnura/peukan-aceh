@props(['eyebrow' => '', 'title' => '', 'subtitle' => ''])

<section class="mx-auto my-2 grid max-w-5xl overflow-hidden rounded-[2rem] border border-[#e9e4d8] bg-white shadow-2xl shadow-aceh-emerald/10 lg:grid-cols-[1.05fr_1fr]">
    {{-- Panel kiri: gambar + sapaan (disembunyikan di layar kecil) --}}
    <aside class="relative hidden min-h-[560px] overflow-hidden bg-aceh-emerald text-white lg:flex lg:flex-col lg:justify-between lg:p-10">
        <img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e3/Rumoh_Aceh_-_Aceh_Pavilion_TMII_%282025%29_-_img_01.jpg/1280px-Rumoh_Aceh_-_Aceh_Pavilion_TMII_%282025%29_-_img_01.jpg"
             alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 h-full w-full object-cover object-[63%_55%] opacity-45">
        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-b from-aceh-emerald/80 via-aceh-emerald/70 to-aceh-emerald"></div>
        <div aria-hidden="true" class="absolute -right-16 -top-20 h-64 w-64 rounded-full border border-aceh-gold/25"></div>
        <div aria-hidden="true" class="absolute -right-6 -top-10 h-44 w-44 rounded-full border border-aceh-gold/20"></div>

        <div class="relative flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-full border border-aceh-gold/70 font-display text-xl text-aceh-gold">P</span>
            <span class="text-lg font-semibold">Peukan <span class="font-display text-aceh-gold">Pidie</span></span>
        </div>

        <div class="relative">
            <p class="text-[10px] font-semibold uppercase tracking-[.28em] text-aceh-gold">Warisan rasa, karya pilihan</p>
            <h2 class="mt-4 font-display text-4xl font-medium leading-tight">
                Temukan cita rasa <span class="text-aceh-gold">Pidie</span> dalam setiap pilihan.
            </h2>
            <ul class="mt-7 space-y-3 text-sm text-white/80">
                @foreach (['Produk khas dari lapak UMKM Pidie', 'Pesan langsung lewat WhatsApp', 'Emping mulieng, kuliner, dan hasil bumi Pidie'] as $point)
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-aceh-gold/60 text-[10px] text-aceh-gold" aria-hidden="true">✓</span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="relative">
            <p class="font-display text-lg text-white/90">Rasa Pidie, Hasil Bumoe</p>
            <a href="https://commons.wikimedia.org/wiki/File:Rumoh_Aceh_-_Aceh_Pavilion_TMII_(2025)_-_img_01.jpg"
               target="_blank" rel="noopener noreferrer" class="mt-2 inline-block text-[9px] text-white/55 hover:text-aceh-gold">
                Foto Rumoh Aceh: Chainwit. · CC BY 4.0
            </a>
        </div>
    </aside>

    {{-- Panel kanan: form --}}
    <div class="p-7 sm:p-10 lg:p-12">
        <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-aceh-emerald">{{ $eyebrow }}</p>
        <h1 class="mt-2 font-display text-4xl font-medium text-aceh-charcoal">{{ $title }}</h1>
        <p class="mt-2 text-sm text-stone-500">{{ $subtitle }}</p>

        <div class="mt-8">
            {{ $slot }}
        </div>
    </div>
</section>

<script>
    // Tombol "Lihat/Sembunyikan" untuk kolom kata sandi
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Sembunyikan' : 'Lihat';
        });
    });
</script>
