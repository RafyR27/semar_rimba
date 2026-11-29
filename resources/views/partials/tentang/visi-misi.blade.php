@php
    $romanNumerals = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
@endphp

<section id="visi-misi" class="scroll-mt-20 py-20 lg:py-28 bg-[#0B1510] text-white border-b border-white/10">
    <div class="w-full px-6 lg:px-35 space-y-20">
        {{-- Top Block: Visi & Misi Split Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            {{-- Visi Column --}}
            <div class="lg:col-span-5 space-y-6">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-white leading-tight text-balance">
                    Visi &amp; Misi Pengabdian
                </h2>

                <div class="p-7 sm:p-8 rounded-2xl bg-[#080A08] border border-white/15 space-y-4">
                    <h3 class="text-lg font-bold text-gold">
                        Visi Organisasi
                    </h3>
                    @if (filled($profile?->visi))
                        <p class="text-lg sm:text-xl font-bold text-white leading-snug text-pretty">
                            {{ $profile->visi }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- Misi Column --}}
            <div class="lg:col-span-7">
                <div class="rounded-2xl bg-[#080A08]/70 border border-white/10 divide-y divide-white/10">
                    <div class="p-6 sm:p-8">
                        <h3 class="text-xl font-black text-white">
                            Pilar Misi {{ $displayName }}
                        </h3>
                    </div>

                    @foreach ($missionItems as $index => $item)
                        <div class="p-6 sm:p-8 flex flex-col sm:flex-row gap-4 sm:gap-6 items-start">
                            <span class="px-3 py-1 rounded bg-gold/15 border border-gold/30 text-gold font-black text-xs shrink-0">
                                Misi {{ $romanNumerals[$index] ?? $index + 1 }}
                            </span>
                            <div class="space-y-1.5">
                                <h4 class="text-base sm:text-lg font-bold text-white">
                                    {{ $item['judul'] }}
                                </h4>
                                @if ($item['deskripsi'])
                                    <p class="text-sm text-stone-300 leading-relaxed">
                                        {{ $item['deskripsi'] }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
