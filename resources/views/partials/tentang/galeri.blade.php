<section id="galeri"
    class="scroll-mt-20 py-20 lg:py-28 bg-offwhite text-stone-900 border-b border-stone-200 overflow-hidden"
    x-data="{
        scrollRail(direction) {
            const rail = this.$refs.rail;
            if (!rail) return;
            rail.scrollBy({ left: direction * 520, behavior: 'smooth' });
        }
    }">
    <div class="w-full px-6 lg:px-35 space-y-10">
        {{-- Editorial Header with Equal Edges --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-6 border-b border-stone-300/80">
            <h2 data-reveal="up"
                class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-stone-900 leading-tight text-balance">
                Galeri Dokumentasi
            </h2>

            @if ($galleries->isNotEmpty())
                <div data-reveal="side" style="--reveal-delay: 80ms" class="flex items-center gap-2.5 self-start sm:self-end">
                    <button type="button"
                        @click="scrollRail(-1)"
                        class="size-10 rounded-full border border-stone-300 bg-white hover:border-stone-900 hover:-translate-y-0.5 active:scale-[0.96] text-stone-900 flex items-center justify-center transition cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        aria-label="Geser galeri ke kiri">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <button type="button"
                        @click="scrollRail(1)"
                        class="size-10 rounded-full border border-stone-300 bg-white hover:border-stone-900 hover:-translate-y-0.5 active:scale-[0.96] text-stone-900 flex items-center justify-center transition cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        aria-label="Geser galeri ke kanan">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <a href="{{ route('galeri.index') }}"
                        class="ml-1.5 min-h-[40px] px-5 py-2.5 rounded-full bg-[#080A08] hover:bg-stone-800 hover:-translate-y-0.5 active:scale-[0.98] text-white text-xs sm:text-sm font-bold tracking-wide transition inline-flex items-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        <span>Lihat Semua Galeri</span>
                        <svg class="size-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </a>
                </div>
            @endif
        </div>

        {{-- Horizontal Filmstrip Rail (Non-Clickable Pure Photographs) --}}
        @if ($galleries->isNotEmpty())
            <div x-ref="rail"
                class="flex gap-5 overflow-x-auto pb-2 scroll-smooth snap-x snap-mandatory [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach ($galleries as $gallery)
                    @php
                        $photoUrl = filled($gallery->image_url) ? $gallery->image_url : asset('images/no-image.jpg');
                    @endphp
                    <div class="group shrink-0 w-[82vw] sm:w-[440px] lg:w-[500px] aspect-[16/10] rounded-xl overflow-hidden bg-stone-900 border border-stone-200 snap-start select-none">
                        <img src="{{ $photoUrl }}"
                            alt="{{ $gallery->title }}"
                            class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                            loading="lazy" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
