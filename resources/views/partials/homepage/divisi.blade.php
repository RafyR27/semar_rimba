@php
    $dbDivisions = $divisis ?? collect();
@endphp

<section id="divisi" class="py-20 bg-offwhite text-stone-900 border-b border-stone-200 overflow-hidden">
    <div class="w-full px-6 lg:px-35" x-data="{ openIndex: 0 }">
        {{-- Editorial Section Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b-2 border-stone-900">
            <div class="max-w-2xl">
                <h2 data-reveal="up"
                    class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-stone-900 leading-tight text-balance">
                    Divisi Operasional Lapangan
                </h2>
                <p data-reveal="up" style="--reveal-delay: 80ms"
                    class="mt-3 text-base sm:text-lg text-stone-600 leading-relaxed text-pretty">
                    Spesialisasi penjelajahan alam bebas yang menjadi fondasi kompetensi teknis, disiplin keselamatan,
                    dan penguasaan medan setiap rimbawan SEMAR RIMBA.
                </p>
            </div>

            <a data-reveal="side" style="--reveal-delay: 120ms" href="#kontak"
                class="group inline-flex items-center gap-2 text-sm font-black text-stone-900 underline decoration-gold decoration-2 underline-offset-4 hover:text-gold-hover transition-colors shrink-0 self-start sm:self-end focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                <span>Lihat Divisi</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                    class="size-4 text-gold-hover group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform">
                    <path d="M7 17L17 7M17 7H7M17 7V17" />
                </svg>
            </a>
        </div>

        @if ($dbDivisions->isEmpty())
            <div data-reveal="up" class="py-14 border-b border-stone-300/80 text-center">
                <p class="text-base sm:text-lg font-semibold text-stone-600">
                    Belum ada divisi
                </p>
            </div>
        @else
            {{-- Minimalist Typographic Ledger --}}
            <div class="divide-y divide-stone-300/80 border-b border-stone-300/80">
                @foreach ($dbDivisions as $index => $divisi)
                    <article data-reveal="up" style="--reveal-delay: {{ min($index * 70, 280) }}ms">
                        <button type="button"
                            @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
                            :aria-expanded="(openIndex === {{ $index }}).toString()"
                            aria-controls="divisi-panel-{{ $index }}"
                            class="w-full py-6 sm:py-7 flex items-center justify-between gap-4 text-left cursor-pointer group focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-black tracking-tight transition-colors"
                                :class="openIndex === {{ $index }} ? 'text-stone-950' : 'text-stone-800 group-hover:text-gold-hover'">
                                {{ $divisi->nama }}
                            </h3>

                            <span
                                class="shrink-0 size-9 rounded-full border flex items-center justify-center transition-all duration-300"
                                :class="openIndex === {{ $index }}
                                    ? 'bg-stone-900 text-gold border-stone-900 rotate-45'
                                    : 'border-stone-300 text-stone-600 group-hover:border-stone-900 group-hover:text-stone-900'"
                                aria-hidden="true">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                                </svg>
                            </span>
                        </button>

                        <div id="divisi-panel-{{ $index }}"
                            x-show="openIndex === {{ $index }}"
                            @if ($index !== 0) x-cloak @endif
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            class="pb-8 pt-1 grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-10 items-center">
                            <div class="md:col-span-5 relative h-52 sm:h-56 rounded-xl overflow-hidden bg-stone-900">
                                <img src="{{ filled($divisi->image_url) ? $divisi->image_url : asset('images/no-image.jpg') }}"
                                    alt="Divisi {{ $divisi->nama }} SEMAR RIMBA"
                                    class="size-full object-cover transition-transform duration-700 ease-out hover:scale-105"
                                    loading="lazy" />
                                <div class="absolute inset-0 bg-gradient-to-t from-[#080A08]/45 via-transparent to-transparent pointer-events-none"></div>
                            </div>

                            <div class="md:col-span-7">
                                <p class="text-sm sm:text-base text-stone-700 leading-relaxed text-pretty max-w-2xl">
                                    {{ filled($divisi->deskripsi) ? $divisi->deskripsi : 'Belum ada deskripsi untuk divisi ini.' }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
