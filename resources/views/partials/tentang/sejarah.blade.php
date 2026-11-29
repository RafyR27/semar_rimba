<section id="sejarah" class="scroll-mt-20 py-20 lg:py-28 bg-offwhite text-stone-900 border-b border-stone-200 overflow-hidden">
    <div class="w-full px-6 lg:px-35">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            {{-- Left Column: Sticky Editorial Title --}}
            <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-5">
                <h2 data-reveal="up"
                    class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-stone-900 leading-[1.12] text-balance">
                    Sejarah &amp; Asal-Usul {{ $displayName }}
                </h2>

                <div data-reveal="up" style="--reveal-delay: 80ms" class="w-14 h-[2px] bg-gold"></div>
            </div>

            {{-- Right Column: Typographic Editorial Body (Pure DB) --}}
            @if ($sejarahParagraphs !== [])
                <div data-reveal="up" style="--reveal-delay: 120ms"
                    class="lg:col-span-8 pt-6 lg:pt-7 border-t-2 border-stone-900 space-y-6">
                    @foreach ($sejarahParagraphs as $index => $paragraph)
                        @if ($index === 0)
                            <p class="text-lg sm:text-xl lg:text-[22px] font-semibold text-stone-900 leading-relaxed text-pretty max-w-[65ch]">
                                {{ $paragraph }}
                            </p>
                        @else
                            <p class="text-sm sm:text-base text-stone-700 leading-[1.85] text-pretty max-w-[68ch]">
                                {{ $paragraph }}
                            </p>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
