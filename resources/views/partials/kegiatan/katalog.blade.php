<section id="katalog" class="py-14 lg:py-20 bg-offwhite text-stone-900 border-b border-stone-200 min-h-[50vh]">
    <div class="w-full px-6 lg:px-35 space-y-8">
        {{-- Search & Active Filter Bar --}}
        <div data-reveal="up" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-stone-300/80">
            <p class="text-xs sm:text-sm font-semibold text-stone-600">
                @if ($activities->total() > 0)
                    Menampilkan {{ $activities->firstItem() }}&ndash;{{ $activities->lastItem() }} dari {{ $activities->total() }} kegiatan
                @else
                    Tidak ada kegiatan yang cocok
                @endif
                @if ($selectedCategory !== 'Semua')
                    <span class="text-stone-900 font-bold">&mdash; {{ $selectedCategory }}</span>
                @endif
            </p>

            <form method="GET" action="{{ route('kegiatan') }}" class="flex items-center gap-2 w-full sm:w-auto">
                @if ($selectedCategory !== 'Semua')
                    <input type="hidden" name="category" value="{{ $selectedCategory }}" />
                @endif
                <input type="search"
                    name="search"
                    value="{{ $searchQuery }}"
                    placeholder="Cari judul atau lokasi..."
                    aria-label="Cari judul atau lokasi kegiatan"
                    class="w-full sm:w-64 px-4 py-2 rounded-lg border border-stone-300 bg-white text-sm text-stone-900 placeholder:text-stone-400 focus:outline-none focus:border-stone-900 transition" />
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-[#080A08] hover:bg-stone-800 text-white text-xs font-bold transition cursor-pointer shrink-0">
                    Cari
                </button>
                @if ($searchQuery !== '' || $selectedCategory !== 'Semua')
                    <a href="{{ route('kegiatan') }}"
                        class="px-3 py-2 rounded-lg border border-stone-300 hover:border-stone-900 text-xs font-semibold text-stone-700 transition shrink-0">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Expeditions Ledger Rows --}}
        @if ($activities->isEmpty())
            <div class="py-16 text-center border-t border-b border-stone-300/80">
                <p class="text-base sm:text-lg font-semibold text-stone-600">
                    Belum ada kegiatan yang dipublikasikan.
                </p>
            </div>
        @else
            <div class="divide-y divide-stone-300/80 border-t border-b border-stone-300/80">
                @foreach ($activities as $activity)
                    @php
                        $photoUrl = filled($activity->image_url) ? $activity->image_url : asset('images/no-image.jpg');
                        $eventDate = $activity->event_date?->translatedFormat('d M Y');
                        $excerpt = \Illuminate\Support\Str::limit(trim(strip_tags((string) $activity->description)), 160);
                    @endphp
                    <article data-reveal="card" style="--reveal-delay: {{ min($loop->index * 60, 360) }}ms" class="group py-6 sm:py-7 grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-8 items-center transition-colors">
                        {{-- Left: Thumbnail & Category/Date --}}
                        <div class="md:col-span-3 flex items-center gap-4">
                            <a href="{{ route('kegiatan.show', $activity->slug) }}"
                                class="size-20 sm:size-22 rounded-xl overflow-hidden shrink-0 bg-stone-900 border border-stone-200 block focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                                <img src="{{ $photoUrl }}"
                                    alt="{{ $activity->title }}"
                                    class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                                    loading="lazy" />
                            </a>
                            <div class="min-w-0">
                                @if (filled($activity->category))
                                    <span class="block text-xs font-bold uppercase tracking-wider text-moss">
                                        {{ $activity->category }}
                                    </span>
                                @endif
                                @if ($eventDate)
                                    <time datetime="{{ $activity->event_date?->toDateString() }}"
                                        class="block text-xs font-semibold text-stone-500 mt-1 tabular-nums">
                                        {{ $eventDate }}
                                    </time>
                                @endif
                            </div>
                        </div>

                        {{-- Middle: Title & Excerpt --}}
                        <div class="md:col-span-6 space-y-1.5">
                            <h2 class="text-lg sm:text-xl font-black tracking-tight text-stone-900 leading-snug">
                                <a href="{{ route('kegiatan.show', $activity->slug) }}"
                                    class="hover:text-gold-hover transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                                    {{ $activity->title }}
                                </a>
                            </h2>
                            @if ($excerpt !== '')
                                <p class="text-sm text-stone-600 leading-relaxed line-clamp-2 max-w-[65ch]">
                                    {{ $excerpt }}
                                </p>
                            @endif
                        </div>

                        {{-- Right: Location & Detail Link --}}
                        <div class="md:col-span-3 flex md:flex-col md:items-end justify-between gap-2.5">
                            @if (filled($activity->location))
                                <span class="text-xs font-medium text-stone-500 md:text-right">
                                    {{ $activity->location }}
                                </span>
                            @endif

                            <a href="{{ route('kegiatan.show', $activity->slug) }}"
                                class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-black text-stone-900 underline decoration-gold decoration-2 underline-offset-4 hover:text-gold-hover transition-colors shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                                <span>Lihat Detail</span>
                                <svg class="size-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($activities->hasPages())
                <div data-reveal="up" class="pt-4">
                    {{ $activities->links() }}
                </div>
            @endif
        @endif
    </div>
</section>
