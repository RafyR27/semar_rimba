<section id="pengurus" class="scroll-mt-20 py-20 lg:py-28 bg-white text-stone-900 border-b border-stone-200">
    <div class="w-full px-6 lg:px-35 space-y-12">
        {{-- Section Header with Equal Edges --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-6 border-b border-stone-200">
            <div data-reveal="up" class="space-y-2 max-w-2xl">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-stone-900 leading-tight text-balance">
                    Struktur Pengurus {{ $displayName }}
                </h2>
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Susunan pengurus aktif yang menggerakkan organisasi dan setiap matra divisi.
                </p>
            </div>

            @if ($activePengurusCount > 0)
                <div data-reveal="side" style="--reveal-delay: 80ms" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-stone-100 border border-stone-200 text-xs font-bold text-stone-800 self-start sm:self-end shrink-0">
                    <span class="size-2 rounded-full bg-amber-500"></span>
                    <span class="tabular-nums">{{ $activePengurusCount }} Pengurus Aktif</span>
                </div>
            @endif
        </div>

        {{-- Grouped Pengurus by Divisi (Versi 3) --}}
        @if ($pengurusGroups->isEmpty())
            <div class="p-8 rounded-2xl bg-stone-50 border border-stone-200 text-center">
                <p class="text-sm text-stone-600">
                    Belum ada data pengurus aktif yang ditampilkan saat ini.
                </p>
            </div>
        @else
            <div class="space-y-12">
                @foreach ($pengurusGroups as $groupName => $members)
                    @php
                        $groupTitle = $groupName === 'Pengurus Inti' ? 'Pengurus Inti' : 'Divisi ' . $groupName;
                    @endphp
                    <div data-reveal="up" class="space-y-5">
                        {{-- Group Header --}}
                        <div class="flex items-center justify-between gap-4 pb-3 border-b border-stone-200">
                            <div class="flex items-center gap-3">
                                <span class="size-2 rounded-full bg-amber-500 shrink-0"></span>
                                <h3 class="text-lg sm:text-xl font-black tracking-tight text-stone-900">
                                    {{ $groupTitle }}
                                </h3>
                            </div>
                            <span class="text-xs font-semibold text-stone-500 tabular-nums">
                                {{ $members->count() }} orang
                            </span>
                        </div>

                        {{-- Member Cards Grid --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                            @foreach ($members as $member)
                                @php
                                    $initials = collect(preg_split('/\s+/', trim($member->nama)) ?: [])
                                        ->filter()
                                        ->take(2)
                                        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
                                        ->implode('');
                                @endphp
                                <article class="group p-4 sm:p-5 rounded-2xl bg-stone-50 border border-stone-200 hover:bg-white hover:border-amber-500/60 hover:shadow-sm hover:-translate-y-0.5 transition duration-300 flex items-center gap-4">
                                    {{-- Photo / Monogram Frame --}}
                                    <div class="size-16 rounded-xl overflow-hidden bg-[#0B1510] border border-stone-200 shrink-0 flex items-center justify-center">
                                        @if (filled($member->image_url))
                                            <img
                                                src="{{ $member->image_url }}"
                                                alt="{{ $member->nama }}"
                                                class="size-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.03]"
                                                loading="lazy"
                                            />
                                        @else
                                            <span class="text-sm font-black tracking-wider text-gold">
                                                {{ $initials ?: 'SR' }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Member Info --}}
                                    <div class="min-w-0 space-y-0.5">
                                        <h4 class="text-sm sm:text-base font-bold text-stone-900 leading-snug truncate">
                                            {{ $member->nama }}
                                        </h4>
                                        <p class="text-xs font-semibold text-amber-700 truncate">
                                            {{ $member->jabatan }}
                                        </p>
                                        @if (filled($member->angkatan))
                                            <p class="text-xs text-stone-500 tabular-nums">
                                                Angkatan {{ $member->angkatan }}
                                            </p>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
