@php
    $kegiatanSlides = $kegiatanSlides ?? [];
    $totalSlides = count($kegiatanSlides);
    $initialRemaining = max(0, $totalSlides - 1);
@endphp

<section id="kegiatan" class="bg-[#0B1510] text-white relative overflow-hidden">
    <div class="swiper kegiatan-swiper relative w-full">
        <div class="swiper-wrapper">
            @foreach ($kegiatanSlides as $slide)
                <div class="swiper-slide">
                    <div class="relative w-full grid grid-cols-1 md:grid-cols-2 lg:min-h-[70vh]">
                        {{-- Left Photo --}}
                        <div class="w-full h-[40vh] md:h-auto lg:min-h-[70vh] overflow-hidden bg-[#080A08]">
                            <img data-reveal="image" src="{{ $slide['image_url'] }}" alt="{{ $slide['title'] }}"
                                class="size-full object-cover" loading="{{ $loop->first ? 'eager' : 'lazy' }}" />
                        </div>

                        {{-- Right Editorial Copy --}}
                        <div class="flex flex-col justify-center px-6 lg:px-20 pt-10 pb-24 md:py-16 lg:pb-24">
                            @if (filled($slide['category']) || filled($slide['event_date']) || filled($slide['location']))
                                <p class="text-xs font-bold uppercase tracking-widest text-gold/90 mb-3">
                                    {{ collect([$slide['category'], $slide['event_date'], $slide['location']])->filter()->implode(' • ') }}
                                </p>
                            @endif

                            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight leading-tight text-balance">
                                {{ $slide['title'] }}
                            </h2>

                            <p class="mt-4 text-sm sm:text-base text-stone-300 leading-relaxed text-pretty max-w-xl">
                                {{ $slide['description'] }}
                            </p>

                            <div class="mt-6 flex flex-wrap items-center gap-6">
                                <a href="{{ $slide['detail_url'] }}"
                                    class="inline-flex items-center gap-2 text-sm font-bold text-gold underline-offset-4 hover:underline">
                                    <span>Lihat detail kegiatan</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </a>

                                <a href="{{ route('kegiatan') }}"
                                    class="text-sm font-medium text-stone-300 hover:text-white transition-colors">
                                    Semua kegiatan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Bottom Counter Bar (Pinned to Right Column on Desktop, Full Width on Mobile) --}}
    @if ($totalSlides > 1)
        <div class="absolute inset-x-0 bottom-0 z-20 pointer-events-none">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="hidden md:block"></div>
                <div class="px-6 lg:px-20 pb-6 sm:pb-8 flex items-center justify-between gap-4 pointer-events-auto">
                    <div class="flex items-center gap-3 text-xs sm:text-sm font-mono tabular-nums">
                        <span class="font-bold text-white" data-kegiatan-counter>
                            01 / {{ str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="text-white/25" aria-hidden="true">|</span>
                        <span class="text-gold font-sans font-semibold" data-kegiatan-remaining>
                            Sisa {{ $initialRemaining }} slide
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" data-kegiatan-prev
                            class="size-9 rounded-full border border-white/20 bg-[#080A08]/60 hover:bg-white/15 hover:border-gold/60 text-white flex items-center justify-center transition cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                            aria-label="Kegiatan sebelumnya">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button" data-kegiatan-next
                            class="size-9 rounded-full border border-white/20 bg-[#080A08]/60 hover:bg-white/15 hover:border-gold/60 text-white flex items-center justify-center transition cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                            aria-label="Kegiatan selanjutnya">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>
