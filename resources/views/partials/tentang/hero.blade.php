<section id="hero-tentang"
    class="relative overflow-hidden text-white flex flex-col justify-between bg-forest-dark min-h-[calc(88dvh-80px)] px-6 lg:px-30 pt-10 pb-10 lg:pt-16 lg:pb-12 border-b border-white/10">
    {{-- Atmospheric Expedition Backdrop --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden select-none z-0">
        <img src="{{ asset('images/gambar2.webp') }}"
            alt=""
            aria-hidden="true"
            role="presentation"
            width="1920"
            height="1283"
            class="size-full object-cover object-center opacity-30 scale-105"
            loading="eager"
            fetchpriority="high" />
        <div class="absolute inset-0 bg-linear-to-t from-forest-dark via-forest-dark/70 to-forest-dark/40"></div>
        <div class="absolute inset-0 bg-linear-to-r from-forest-dark via-forest-dark/60 to-transparent"></div>
    </div>

    {{-- Top Breadcrumb Navigation --}}
    <div class="relative z-10">
        <nav aria-label="Breadcrumb" class="text-xs font-medium text-stone-300">
            <ol class="inline-flex items-center gap-2 list-none p-0 m-0">
                <li>
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center py-1 px-1.5 -my-1 -mx-1.5 rounded-xs hover:text-gold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        Beranda
                    </a>
                </li>
                <li aria-hidden="true" class="text-stone-500 select-none">/</li>
                <li>
                    <span class="text-gold font-semibold" aria-current="page">Tentang Kami</span>
                </li>
            </ol>
        </nav>
    </div>

    {{-- Main Editorial Headline & Narrative --}}
    <div class="relative z-10 my-auto py-10 lg:py-14">
        <div class="max-w-3xl space-y-5">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-[1.08] text-balance">
                Tentang {{ $displayName }}
            </h1>

            @if (filled($profile?->deskripsi_singkat))
                <p class="text-base sm:text-lg text-stone-200 leading-relaxed text-pretty max-w-2xl">
                    {{ $profile->deskripsi_singkat }}
                </p>
            @endif
        </div>
    </div>

    {{-- Bottom Identity Ledger Strip (DB-driven) --}}
    <div class="relative z-10 pt-6 sm:pt-8 border-t border-white/15">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 sm:divide-x sm:divide-white/20">
            <div class="sm:pr-6">
                <h3 class="text-xs font-medium text-stone-300">Sekretariat</h3>
                @if (filled($profile?->alamat))
                    <p class="text-base sm:text-lg font-black text-white mt-1 leading-snug">{{ $profile->alamat }}</p>
                @endif
            </div>
            <div class="sm:px-6">
                <h3 class="text-xs font-medium text-stone-300">Pengurus Aktif</h3>
                @if ($activePengurusCount > 0)
                    <p class="text-base sm:text-lg font-black text-gold mt-1">{{ $activePengurusCount }} Pengurus</p>
                @endif
            </div>
            <div class="sm:pl-6">
                <h3 class="text-xs font-medium text-stone-300">Divisi Aktif</h3>
                @if ($activeDivisis->isNotEmpty())
                    <p class="text-base sm:text-lg font-black text-white mt-1 leading-snug">{{ $activeDivisis->implode(', ') }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
