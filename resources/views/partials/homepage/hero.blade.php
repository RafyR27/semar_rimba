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
    class="relative overflow-hidden text-white bg-[#080A08] min-h-[calc(100dvh-80px)] flex flex-col">

    {{-- Full Hero Banner Slider (Background + Text synced per database record) --}}
    <div class="swiper hero-swiper relative flex-1 w-full flex flex-col">
        <div class="swiper-wrapper flex-1">
            @foreach ($heroSlides as $slide)
                <div class="swiper-slide relative">
                    {{-- Slide Background Image --}}
                    <div class="absolute inset-0 pointer-events-none overflow-hidden select-none z-0">
                        <div class="{{ $loop->first ? 'hero-backdrop-enter ' : '' }}size-full">
                            <img src="{{ $slide['image_url'] }}" alt="{{ $slide['title'] }}"
                                class="size-full object-cover object-center opacity-70"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}" />
                        </div>
                        <div class="absolute inset-0 bg-linear-to-t from-[#080A08]/85 via-[#080A08]/25 to-transparent"></div>
                    </div>

                    {{-- Slide Foreground Copy & CTA (Anchored to Bottom on All Viewports) --}}
                    <div class="relative z-10 min-h-[calc(100dvh-80px)] flex flex-col justify-end px-6 lg:px-35 pt-24 pb-32 sm:pb-36 lg:pb-40">
                        <div class="w-full max-w-3xl space-y-4 sm:space-y-5">
                            <div>
                                <h1
                                    class="{{ $loop->first ? 'hero-title-enter ' : '' }}text-5xl lg:text-6xl font-black tracking-wider text-white leading-[1.12] text-balance font-yellow drop-shadow-sm">
                                    {{ $slide['title'] }}
                                </h1>

                                @if (filled($slide['subtitle']))
                                    <p
                                        class="{{ $loop->first ? 'hero-subtitle-enter ' : '' }}block text-sm lg:text-lg font-bold text-gold tracking-wide mt-2 leading-snug drop-shadow-sm">
                                        {{ $slide['subtitle'] }}
                                    </p>
                                @endif
                            </div>

                            @if (filled($slide['description']))
                                <p
                                    class="{{ $loop->first ? 'hero-desc-enter ' : '' }}text-sm sm:text-base text-stone-200 leading-relaxed text-pretty max-w-2xl drop-shadow-xs">
                                    {{ $slide['description'] }}
                                </p>
                            @endif

                            @if (filled($slide['button_text']) && filled($slide['button_url']))
                                <div class="{{ $loop->first ? 'hero-cta-enter ' : '' }}pt-2 flex flex-wrap items-center gap-4">
                                    <a href="{{ $slide['button_url'] }}"
                                        class="px-6 py-2.5 rounded-full bg-gold hover:bg-gold-hover text-stone-950 font-semibold text-sm tracking-wide transition shadow-lg inline-flex items-center gap-2 group focus:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-[#080A08]">
                                        <span>{{ $slide['button_text'] }}</span>
                                        <svg class="size-4 group-hover:translate-x-0.5 transition" fill="none" viewBox="0 0 24 24"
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

    {{-- Bottom Stats Bar --}}
    <div class="absolute inset-x-0 bottom-0 z-20 px-6 lg:px-35 pb-6 sm:pb-8 pointer-events-none">
        <div class="max-w-4xl mx-auto">
            <div class="grid grid-cols-4 divide-x divide-white/30 text-center items-center">
                {{-- Item 1 --}}
                <div class="hero-stat-enter px-1.5 sm:px-4" style="--stat-index: 0">
                    <p
                        class="italic font-bold text-white text-base sm:text-xl lg:text-2xl tracking-tight leading-tight">
                        Berdiri
                    </p>
                    <p class="text-[10px] sm:text-xs text-stone-300 font-sans tracking-wide mt-1">
                        Sejak 1998
                    </p>
                </div>

                {{-- Item 2 --}}
                <div class="hero-stat-enter px-1.5 sm:px-4" style="--stat-index: 1">
                    <p
                        class="italic font-bold text-white text-base sm:text-xl lg:text-2xl tracking-tight leading-tight">
                        4
                    </p>
                    <p class="text-[10px] sm:text-xs text-stone-300 font-sans tracking-wide mt-1">
                        Divisi
                    </p>
                </div>

                {{-- Item 3 --}}
                <div class="hero-stat-enter px-1.5 sm:px-4" style="--stat-index: 2">
                    <p
                        class="italic font-bold text-white text-base sm:text-xl lg:text-2xl tracking-tight leading-tight">
                        30
                    </p>
                    <p class="text-[10px] sm:text-xs text-stone-300 font-sans tracking-wide mt-1">
                        Anggota
                    </p>
                </div>

                {{-- Item 4 --}}
                <div class="hero-stat-enter px-1.5 sm:px-4" style="--stat-index: 3">
                    <p
                        class="italic font-bold text-white text-base sm:text-xl lg:text-2xl tracking-tight leading-tight">
                        Konservasi
                    </p>
                    <p class="text-[10px] sm:text-xs text-stone-300 font-sans tracking-wide mt-1">
                        Ekologi
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
