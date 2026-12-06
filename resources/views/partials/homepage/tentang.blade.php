@php
    $deskripsiSingkat = filled($profile?->deskripsi_singkat)
        ? $profile->deskripsi_singkat
        : 'Unit Kegiatan Mahasiswa Pecinta Alam SEMAR RIMBA hadir sebagai wahana pembentukan karakter mandiri dan kepemimpinan rimbawan muda.';
@endphp

<section id="tentang" class="relative overflow-hidden py-20 bg-offwhite text-stone-900 border-b border-stone-200">
    {{-- Wayang Semar Silhouette (Bottom-Right Background) --}}
    <div class="pointer-events-none select-none absolute -bottom-6 -right-6 sm:-right-4 md:right-0 z-0" aria-hidden="true">
        <img src="{{ asset('images/wayang-semar.png') }}" alt=""
            class="w-52 sm:w-64 md:w-72 lg:w-80 h-auto object-contain -scale-x-100 brightness-0 opacity-[0.07]"
            loading="lazy" decoding="async" />
    </div>

    <div class="relative z-10 max-w-7xl px-6 lg:px-35">
        {{-- Section Title & Intro --}}
        <div class="max-w-3xl">
            <p data-reveal="up" class="text-[11px] font-bold uppercase tracking-[0.25em] text-stone-500 mb-2">
                {{ $profile?->displayName() ?? 'SEMAR RIMBA' }}
            </p>
            <h2 data-reveal="up" style="--reveal-delay: 80ms"
                class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-stone-900 leading-tight text-balance">
                TENTANG KAMI
            </h2>
            <p data-reveal="up" style="--reveal-delay: 160ms"
                class="mt-4 text-base sm:text-lg text-stone-600 leading-relaxed text-pretty">
                {{ $deskripsiSingkat }}
            </p>
        </div>
    </div>
</section>
