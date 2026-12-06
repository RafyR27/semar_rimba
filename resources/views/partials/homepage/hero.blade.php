@php
    $activeBanners = $heroBanners ?? collect();

    $heroSlides = $activeBanners->isNotEmpty()
        ? $activeBanners->map(fn ($banner) => [
            'title' => $banner->title ?: 'SEMAR RIMBA',
            'subtitle' => $banner->subtitle,
            'description' => $banner->description,
            'button_text' => $banner->button_text,
            'button_url' => $banner->button_url,
            'image_url' => $banner->image_url,
        ])->values()->all()
        : [
            [
                'title' => 'SEMAR RIMBA',
                'subtitle' => 'UKM Pecinta Alam Politeknik STIA LAN Bandung',
                'description' => 'Berdiri sejak tahun 1998 di lingkungan Politeknik STIA LAN Bandung, SEMAR RIMBA merupakan wadah pembinaan karakter, penjelajahan alam bebas nusantara, serta pengabdian, dan kemanusiaan.',
                'button_text' => 'Mengenal Profil Kami',
                'button_url' => '#tentang',
                'image_url' => asset('images/gambar2.webp'),
            ],
            [
                'title' => 'Penjelajahan & Pengabdian',
                'subtitle' => 'Tabah, Terampil, Tangguh, Lestari',
                'description' => 'Menjelajahi alam terbuka dengan disiplin keselamatan, observasi ekologi, serta kesiapsiagaan operasi kemanusiaan.',
                'button_text' => 'Lihat Kegiatan',
                'button_url' => '#kegiatan',
                'image_url' => asset('images/gambar1.webp'),
            ],
        ];
@endphp

<section id="hero"
    class="relative overflow-hidden bg-offwhite text-[#2a1d12] min-h-[calc(100dvh-80px)] flex flex-col border-b border-[#e5d8bf]">

    {{-- Warm Cream & Gold Atmospheric Glow --}}
    <div class="absolute inset-0 pointer-events-none select-none z-0 bg-[radial-gradient(ellipse_at_top,_rgba(231,185,31,0.14),_transparent_65%)]"
        aria-hidden="true"></div>

    {{-- Hero Banner Slider (CMS-driven + Cream-Veiled Atmospheric Backdrop) --}}
    <div class="swiper hero-swiper relative flex-1 w-full flex flex-col">
        <div class="swiper-wrapper flex-1">
            @foreach ($heroSlides as $slide)
                <div class="swiper-slide relative">
                    {{-- Soft Atmospheric Slide Backdrop Image (z-0) --}}
                    <div class="absolute inset-0 pointer-events-none overflow-hidden select-none z-0">
                        <div class="{{ $loop->first ? 'hero-backdrop-enter ' : '' }}size-full">
                            <img src="{{ $slide['image_url'] }}" alt="{{ $slide['title'] }}"
                                class="size-full object-cover object-center opacity-[0.08] mix-blend-multiply"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}" />
                        </div>
                        <div class="absolute inset-0 bg-linear-to-b from-[#faf8f3]/80 via-[#faf8f3]/68 to-[#faf8f3]/94"></div>
                    </div>

                    {{-- Ornamen Awan Kiri (Bergerak Horizontal Perlahan) --}}
                    <div class="hero-wayang-decor hero-awan-left hidden md:block md:w-48 lg:w-72 xl:w-88 2xl:w-[24rem] md:-left-6 lg:-left-6 -bottom-1 z-[6] pointer-events-none select-none"
                        aria-hidden="true">
                        <img src="{{ asset('images/wayang-awan.png') }}" alt=""
                            class="hero-wayang-img opacity-65"
                            loading="eager" decoding="async" />
                    </div>

                    {{-- Ornamen Awan Kanan (Mirror & Bergerak Horizontal Perlahan) --}}
                    <div class="hero-wayang-decor hero-awan-right hidden md:block md:w-48 lg:w-72 xl:w-88 2xl:w-[24rem] md:-right-6 lg:-right-6 -bottom-1 z-[6] pointer-events-none select-none"
                        aria-hidden="true">
                        <img src="{{ asset('images/wayang-awan.png') }}" alt=""
                            class="hero-wayang-img hero-wayang-mirror opacity-65"
                            loading="eager" decoding="async" />
                    </div>

                    {{-- Wayang Semar & Ornamen Awan Kiri (z-10, Menghadap ke Tengah, Sedikit Keluar Viewport) --}}
                    <div class="hero-wayang-decor hero-wayang-left hidden md:block md:w-44 lg:w-64 xl:w-80 2xl:w-[22.5rem] md:-left-8 lg:-left-10 xl:-left-8 -bottom-2 z-10 pointer-events-none select-none"
                        aria-hidden="true">
                        <img src="{{ asset('images/wayang-semar.png') }}" alt=""
                            class="hero-wayang-img opacity-90 lg:opacity-95 drop-shadow-[0_10px_24px_rgba(74,47,26,0.12)]"
                            loading="eager" decoding="async" />
                    </div>

                    {{-- Wayang Semar & Ornamen Awan Kanan (z-10, Mirror scaleX(-1), Menghadap ke Tengah) --}}
                    <div class="hero-wayang-decor hero-wayang-right hidden md:block md:w-44 lg:w-64 xl:w-80 2xl:w-[22.5rem] md:-right-8 lg:-right-10 xl:-right-8 -bottom-2 z-10 pointer-events-none select-none"
                        aria-hidden="true">
                        <img src="{{ asset('images/wayang-semar.png') }}" alt=""
                            class="hero-wayang-img hero-wayang-mirror opacity-90 lg:opacity-95 drop-shadow-[0_10px_24px_rgba(74,47,26,0.12)]"
                            loading="eager" decoding="async" />
                    </div>

                    {{-- Centered Focal Content: Logo, Identity, Headline, Description, CTA (z-20) --}}
                    <div class="relative z-20 min-h-[calc(100dvh-80px)] flex flex-col items-center justify-center text-center px-6 sm:px-14 md:px-44 lg:px-60 xl:px-76 pt-12 pb-28 sm:pb-32">
                        <div class="w-full max-w-2xl mx-auto flex flex-col items-center space-y-4 sm:space-y-5">
                            {{-- Organization Emblem & Identity --}}
                            <div class="{{ $loop->first ? 'hero-subtitle-enter ' : '' }}flex flex-col items-center gap-2.5">
                                <div class="size-16 sm:size-20 rounded-full bg-[#fffdf8]/95 border border-[#d6b265]/60 p-2.5 shadow-sm shadow-[#4a2f1a]/10 flex items-center justify-center">
                                    <img src="{{ asset('images/logo.png') }}" alt="Logo SEMAR RIMBA"
                                        class="size-full object-contain" loading="eager" />
                                </div>
                                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#f1e7d2]/85 border border-[#c9a356]/45 text-[11px] font-bold uppercase tracking-[0.2em] text-[#6d491c]">
                                    SEMAR RIMBA &middot; EST. 1998
                                </span>
                            </div>

                            {{-- Headline & Subtitle --}}
                            <div class="space-y-2.5">
                                <h1
                                    class="{{ $loop->first ? 'hero-title-enter ' : '' }}text-4xl sm:text-5xl lg:text-6xl font-black tracking-wider text-[#2a1d12] leading-[1.12] text-balance font-yellow">
                                    {{ $slide['title'] }}
                                </h1>

                                @if (filled($slide['subtitle']))
                                    <p
                                        class="{{ $loop->first ? 'hero-subtitle-enter ' : '' }}block text-sm sm:text-base lg:text-lg font-bold text-[#9a6710] tracking-wide leading-snug">
                                        {{ $slide['subtitle'] }}
                                    </p>
                                @endif
                            </div>

                            {{-- Description --}}
                            @if (filled($slide['description']))
                                <p
                                    class="{{ $loop->first ? 'hero-desc-enter ' : '' }}text-sm sm:text-base text-[#4f3e2e] leading-relaxed text-pretty max-w-xl mx-auto">
                                    {{ $slide['description'] }}
                                </p>
                            @endif

                            {{-- Centered CTA Button --}}
                            @if (filled($slide['button_text']) && filled($slide['button_url']))
                                <div class="{{ $loop->first ? 'hero-cta-enter ' : '' }}pt-2 flex flex-wrap items-center justify-center gap-4">
                                    <a href="{{ $slide['button_url'] }}"
                                        class="px-7 py-3 rounded-full bg-gold hover:bg-gold-hover text-[#24180d] border border-[#b98916]/45 font-bold text-sm tracking-wide transition shadow-md shadow-[#5c3d24]/10 inline-flex items-center gap-2 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8a5d19] focus-visible:ring-offset-2 focus-visible:ring-offset-[#faf8f3]">
                                        <span>{{ $slide['button_text'] }}</span>
                                        <svg class="size-4 text-[#24180d] group-hover:translate-x-0.5 transition" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 12h14m-7-7 7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Bottom Stats Bar (z-20, Centered Within Safe Framing Column) --}}
    <div class="absolute inset-x-0 bottom-0 z-20 px-6 md:px-44 lg:px-64 pb-6 sm:pb-8 pointer-events-none">
        <div class="max-w-xl mx-auto">
            <div class="grid grid-cols-4 divide-x divide-[#c9b38c]/70 text-center items-center">
                {{-- Item 1 --}}
                <div class="hero-stat-enter px-1.5 sm:px-3" style="--stat-index: 0">
                    <p
                        class="italic font-bold text-[#2a1d12] text-base sm:text-xl tracking-tight leading-tight">
                        Berdiri
                    </p>
                    <p class="text-[10px] sm:text-xs text-[#6e563f] font-sans tracking-wide mt-1">
                        Sejak 1998
                    </p>
                </div>

                {{-- Item 2 --}}
                <div class="hero-stat-enter px-1.5 sm:px-3" style="--stat-index: 1">
                    <p
                        class="italic font-bold text-[#2a1d12] text-base sm:text-xl tracking-tight leading-tight">
                        4
                    </p>
                    <p class="text-[10px] sm:text-xs text-[#6e563f] font-sans tracking-wide mt-1">
                        Divisi
                    </p>
                </div>

                {{-- Item 3 --}}
                <div class="hero-stat-enter px-1.5 sm:px-3" style="--stat-index: 2">
                    <p
                        class="italic font-bold text-[#2a1d12] text-base sm:text-xl tracking-tight leading-tight">
                        30
                    </p>
                    <p class="text-[10px] sm:text-xs text-[#6e563f] font-sans tracking-wide mt-1">
                        Anggota
                    </p>
                </div>

                {{-- Item 4 --}}
                <div class="hero-stat-enter px-1.5 sm:px-3" style="--stat-index: 3">
                    <p
                        class="italic font-bold text-[#2a1d12] text-base sm:text-xl tracking-tight leading-tight">
                        Konservasi
                    </p>
                    <p class="text-[10px] sm:text-xs text-[#6e563f] font-sans tracking-wide mt-1">
                        Ekologi
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
