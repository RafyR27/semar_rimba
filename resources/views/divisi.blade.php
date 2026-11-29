<x-layouts::public :title="'Divisi Operasional — SEMAR RIMBA Politeknik STIA LAN Bandung'">
    {{-- Compact Editorial Hero --}}
    <section id="hero-divisi" class="relative overflow-hidden text-white bg-[#0B1510] border-b border-white/10">
        <div class="hero-backdrop-enter absolute inset-0 pointer-events-none overflow-hidden select-none z-0">
            <img src="{{ asset('images/gambar2.webp') }}"
                alt=""
                aria-hidden="true"
                role="presentation"
                class="size-full object-cover object-center opacity-20"
                loading="eager" />
            <div class="absolute inset-0 bg-linear-to-t from-[#0B1510] via-[#0B1510]/80 to-[#0B1510]/60"></div>
        </div>

        <div class="relative z-10 w-full px-6 lg:px-35 py-12 lg:py-16 space-y-8">
            <nav aria-label="Breadcrumb" class="hero-subtitle-enter text-xs font-medium text-stone-300">
                <ol class="inline-flex items-center gap-2 list-none p-0 m-0">
                    <li>
                        <a href="{{ route('home') }}"
                            class="hover:text-gold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                            Beranda
                        </a>
                    </li>
                    <li aria-hidden="true" class="text-stone-500 select-none">/</li>
                    <li>
                        <span class="text-gold font-semibold" aria-current="page">Divisi</span>
                    </li>
                </ol>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl space-y-3">
                    <h1 class="hero-title-enter text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-[1.1] text-balance">
                        Divisi Operasional &amp; Biro
                    </h1>
                    <p class="hero-desc-enter text-sm sm:text-base text-stone-300 leading-relaxed text-pretty max-w-xl">
                        Spesialisasi penjelajahan alam bebas dan biro pendukung beserta jajaran pengurus aktif SEMAR RIMBA.
                    </p>
                </div>

                <div class="hero-stat-enter shrink-0 border-t md:border-t-0 pt-4 md:pt-0 border-white/15">
                    <span class="block text-2xl font-black tabular-nums leading-none text-gold">{{ $divisis->count() }}</span>
                    <span class="block text-[11px] font-bold uppercase tracking-widest text-stone-400 mt-1.5">Divisi Aktif</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Editorial Division Ledger --}}
    <section id="daftar-divisi" class="py-14 lg:py-20 bg-offwhite text-stone-900 border-b border-stone-200 min-h-[50vh]">
        <div class="w-full px-6 lg:px-35">
            @if ($divisis->isEmpty())
                <div class="py-16 text-center border-t border-b border-stone-300/80">
                    <p class="text-base sm:text-lg font-semibold text-stone-600">
                        Belum ada divisi
                    </p>
                </div>
            @else
                <div class="divide-y divide-stone-300/80 border-t border-b border-stone-300/80">
                    @foreach ($divisis as $divisi)
                        @php($photoUrl = filled($divisi->image_url) ? $divisi->image_url : asset('images/no-image.jpg'))
                        <article id="divisi-{{ $divisi->id }}"
                            data-reveal="card"
                            style="--reveal-delay: {{ min($loop->index * 70, 350) }}ms"
                            class="group py-8 sm:py-10 grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-10 items-start">
                            {{-- Left: Division Photo --}}
                            <div class="md:col-span-4 aspect-[16/10] rounded-xl overflow-hidden bg-stone-900 border border-stone-200">
                                <img src="{{ $photoUrl }}"
                                    alt="{{ $divisi->nama }}"
                                    class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                                    loading="lazy" />
                            </div>

                            {{-- Right: Name, Description & Pengurus Roster --}}
                            <div class="md:col-span-8 space-y-5">
                                <div class="space-y-2">
                                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-black tracking-tight text-stone-900">
                                        {{ $divisi->nama }}
                                    </h2>
                                    <p class="text-sm sm:text-base text-stone-600 leading-relaxed max-w-[65ch]">
                                        {{ filled($divisi->deskripsi) ? $divisi->deskripsi : 'Belum ada deskripsi untuk divisi ini.' }}
                                    </p>
                                </div>

                                @if ($divisi->pengurus->isNotEmpty())
                                    <div class="pt-4 border-t border-stone-200/80 flex flex-wrap gap-2.5">
                                        @foreach ($divisi->pengurus as $pengurus)
                                            <div class="inline-flex items-center gap-2.5 px-3 py-2 rounded-lg bg-white border border-stone-200 text-xs">
                                                @if (filled($pengurus->image_url))
                                                    <img src="{{ $pengurus->image_url }}"
                                                        alt="{{ $pengurus->nama }}"
                                                        class="size-6 rounded-full object-cover shrink-0 border border-stone-200" />
                                                @endif
                                                <div>
                                                    <span class="font-bold text-stone-900">{{ $pengurus->nama }}</span>
                                                    <span class="text-stone-500">
                                                        &middot; {{ $pengurus->jabatan }}@if (filled($pengurus->angkatan)) ({{ $pengurus->angkatan }})@endif
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @include('partials.homepage.medsos')
</x-layouts::public>
