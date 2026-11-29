@php
    $totalCategories = $categories->count();
@endphp

<section id="hero-kegiatan"
    class="relative overflow-hidden text-white bg-[#0B1510] border-b border-white/10">
    {{-- Atmospheric Backdrop --}}
    <div class="hero-backdrop-enter absolute inset-0 pointer-events-none overflow-hidden select-none z-0">
        <img src="{{ asset('images/gambar1.webp') }}"
            alt=""
            aria-hidden="true"
            role="presentation"
            class="size-full object-cover object-center opacity-20"
            loading="eager" />
        <div class="absolute inset-0 bg-linear-to-t from-[#0B1510] via-[#0B1510]/80 to-[#0B1510]/60"></div>
    </div>

    <div class="relative z-10 w-full px-6 lg:px-35 py-12 lg:py-16 space-y-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="hero-subtitle-enter text-xs font-medium text-stone-300">
            <ol class="inline-flex items-center gap-2 list-none p-0 m-0">
                <li>
                    <a href="{{ route('home') }}"
                        class="hover:text-gold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                        Beranda
                    </a>
                </li>
                <li aria-hidden="true" class="text-stone-500 select-none">/</li>
                <li>
                    <span class="text-gold font-semibold" aria-current="page">Kegiatan</span>
                </li>
            </ol>
        </nav>

        {{-- Editorial Title + Live DB Counts + Category Pills --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">
            <div class="max-w-2xl space-y-3">
                <h1 class="hero-title-enter text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-[1.1] text-balance">
                    Buku Catatan Kegiatan
                </h1>
                <p class="hero-desc-enter text-sm sm:text-base text-stone-300 leading-relaxed text-pretty max-w-xl">
                    Daftar terstruktur kegiatan lapangan, pembinaan kaderisasi, ekspedisi medan, dan aksi konservasi SEMAR RIMBA.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-6 lg:justify-end">
                <div class="flex items-center gap-6 border-r border-white/15 pr-6">
                    <div class="hero-stat-enter" style="--stat-index: 0">
                        <span class="block text-2xl font-black tabular-nums leading-none text-white">{{ $totalActivities }}</span>
                        <span class="block text-[11px] font-bold uppercase tracking-widest text-stone-400 mt-1.5">Kegiatan</span>
                    </div>
                    <div class="hero-stat-enter" style="--stat-index: 1">
                        <span class="block text-2xl font-black tabular-nums leading-none text-gold">{{ $totalCategories }}</span>
                        <span class="block text-[11px] font-bold uppercase tracking-widest text-stone-400 mt-1.5">Kategori</span>
                    </div>
                </div>

                @if ($categories->isNotEmpty())
                    <div class="hero-cta-enter flex flex-wrap gap-2">
                        <a href="{{ route('kegiatan', array_filter(['search' => $searchQuery])) }}"
                            class="px-4 py-2 rounded-full text-xs font-bold transition active:scale-[0.98] {{ $selectedCategory === 'Semua' ? 'bg-gold text-stone-950' : 'bg-white/10 text-stone-200 hover:bg-white/20' }}">
                            Semua
                        </a>
                        @foreach ($categories as $category)
                            <a href="{{ route('kegiatan', array_filter(['category' => $category, 'search' => $searchQuery])) }}"
                                class="px-4 py-2 rounded-full text-xs font-bold transition active:scale-[0.98] {{ $selectedCategory === $category ? 'bg-gold text-stone-950' : 'bg-white/10 text-stone-200 hover:bg-white/20' }}">
                                {{ $category }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
