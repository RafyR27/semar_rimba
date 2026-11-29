@php
    $alamat = $profile?->alamat;
    $googleMapsUrl = $profile?->google_maps_url;
    $email = $profile?->email;
    $telepon = $profile?->telepon;
    $whatsapp = $profile?->whatsapp;
    $instagramUrl = $profile?->instagram_url;
    $tiktokUrl = $profile?->tiktok_url;
@endphp

<x-layouts::public :title="'Kontak &amp; Korespondensi — ' . $displayName">
    {{-- Compact Dark Editorial Hero --}}
    <section id="hero-kontak" class="relative overflow-hidden text-white bg-[#0B1510] border-b border-white/10">
        <div class="relative z-10 w-full px-6 lg:px-35 py-12 lg:py-16 space-y-6">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-stone-300">
                <ol class="inline-flex items-center gap-2 list-none p-0 m-0">
                    <li>
                        <a href="{{ route('home') }}"
                            class="hover:text-gold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                            Beranda
                        </a>
                    </li>
                    <li aria-hidden="true" class="text-stone-500 select-none">/</li>
                    <li>
                        <span class="text-gold font-semibold" aria-current="page">Kontak</span>
                    </li>
                </ol>
            </nav>

            <h1 data-reveal="up"
                class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-[1.1] text-balance">
                Kontak &amp; Korespondensi
            </h1>
        </div>
    </section>

    {{-- Editorial Correspondence Ledger (Pure DB, No Quick Message Form) --}}
    <section id="kanal-kontak"
        class="py-14 lg:py-20 bg-offwhite text-stone-900 border-b border-stone-200 min-h-[50vh]"
        x-data="{
            copied: false,
            copyText(text) {
                if (!text || !navigator.clipboard) return;
                navigator.clipboard.writeText(text);
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 1800);
            }
        }">
        <div class="w-full px-6 lg:px-35">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                {{-- Left Column: Sekretariat --}}
                <div class="lg:col-span-5 space-y-6 pt-6 border-t-2 border-stone-900">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-stone-500">
                        Sekretariat {{ $displayName }}
                    </h2>

                    @if (filled($alamat))
                        <p class="text-xl sm:text-2xl font-black text-stone-900 leading-snug text-pretty">
                            {!! nl2br(e($alamat)) !!}
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-1">
                            <button type="button"
                                @click="copyText({{ \Illuminate\Support\Js::from($alamat) }})"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#080A08] hover:bg-stone-800 text-white text-xs font-bold transition cursor-pointer active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                                <svg x-show="!copied" class="size-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                </svg>
                                <svg x-show="copied" x-cloak class="size-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                                </svg>
                                <span x-text="copied ? 'Alamat Tersalin' : 'Salin Alamat'"></span>
                            </button>

                            @if (filled($googleMapsUrl))
                                <a href="{{ $googleMapsUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-black text-stone-900 underline decoration-gold decoration-2 underline-offset-4 hover:text-gold-hover transition-colors">
                                    <span>Buka Google Maps</span>
                                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    @elseif (filled($googleMapsUrl))
                        <a href="{{ $googleMapsUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 text-base font-black text-stone-900 underline decoration-gold decoration-2 underline-offset-4 hover:text-gold-hover transition-colors">
                            <span>Lihat Lokasi di Google Maps</span>
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                            </svg>
                        </a>
                    @else
                        <p class="text-sm text-stone-600">Alamat sekretariat belum tersedia.</p>
                    @endif
                </div>

                {{-- Right Column: Kanal Terhubung (Only Filled Channels from DB) --}}
                <div class="lg:col-span-7 pt-6 border-t-2 border-stone-900 space-y-4">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-stone-500">
                        Kanal Resmi Terhubung
                    </h2>

                    @php
                        $hasChannels = filled($email) || filled($telepon) || filled($whatsapp) || filled($instagramUrl) || filled($tiktokUrl);
                    @endphp

                    @if ($hasChannels)
                        <div class="divide-y divide-stone-300/80 border-b border-stone-300/80">
                            @if (filled($email))
                                <a href="mailto:{{ $email }}"
                                    class="py-5 flex items-center justify-between gap-4 group focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <svg class="size-5 text-stone-700 group-hover:text-gold-hover shrink-0 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <rect x="2" y="4" width="20" height="16" rx="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                        </svg>
                                        <div class="min-w-0">
                                            <span class="block text-xs font-semibold text-stone-500">Surel</span>
                                            <span class="block text-base sm:text-lg font-black text-stone-900 group-hover:text-gold-hover transition-colors truncate">{{ $email }}</span>
                                        </div>
                                    </div>
                                    <svg class="size-4 text-stone-400 group-hover:text-stone-900 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                    </svg>
                                </a>
                            @endif

                            @if (filled($telepon))
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $telepon) }}"
                                    class="py-5 flex items-center justify-between gap-4 group focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <svg class="size-5 text-stone-700 group-hover:text-gold-hover shrink-0 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z" />
                                        </svg>
                                        <div class="min-w-0">
                                            <span class="block text-xs font-semibold text-stone-500">Telepon</span>
                                            <span class="block text-base sm:text-lg font-black text-stone-900 group-hover:text-gold-hover transition-colors">{{ $telepon }}</span>
                                        </div>
                                    </div>
                                    <svg class="size-4 text-stone-400 group-hover:text-stone-900 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                    </svg>
                                </a>
                            @endif

                            @if (filled($whatsapp))
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" rel="noopener noreferrer"
                                    class="py-5 flex items-center justify-between gap-4 group focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <svg class="size-5 text-stone-700 group-hover:text-gold-hover shrink-0 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1Zm0 0a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
                                        </svg>
                                        <div class="min-w-0">
                                            <span class="block text-xs font-semibold text-stone-500">WhatsApp</span>
                                            <span class="block text-base sm:text-lg font-black text-stone-900 group-hover:text-gold-hover transition-colors">{{ $whatsapp }}</span>
                                        </div>
                                    </div>
                                    <svg class="size-4 text-stone-400 group-hover:text-stone-900 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                    </svg>
                                </a>
                            @endif

                            @if (filled($instagramUrl))
                                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="py-5 flex items-center justify-between gap-4 group focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <svg class="size-5 text-stone-700 group-hover:text-gold-hover shrink-0 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                                        </svg>
                                        <div class="min-w-0">
                                            <span class="block text-xs font-semibold text-stone-500">Instagram</span>
                                            <span class="block text-base sm:text-lg font-black text-stone-900 group-hover:text-gold-hover transition-colors">{{ '@'.ltrim(basename(rtrim($instagramUrl, '/')), '@') }}</span>
                                        </div>
                                    </div>
                                    <svg class="size-4 text-stone-400 group-hover:text-stone-900 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                    </svg>
                                </a>
                            @endif

                            @if (filled($tiktokUrl))
                                <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="py-5 flex items-center justify-between gap-4 group focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-xs">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <svg class="size-5 text-stone-700 group-hover:text-gold-hover shrink-0 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5" />
                                        </svg>
                                        <div class="min-w-0">
                                            <span class="block text-xs font-semibold text-stone-500">TikTok</span>
                                            <span class="block text-base sm:text-lg font-black text-stone-900 group-hover:text-gold-hover transition-colors">{{ '@'.ltrim(basename(rtrim($tiktokUrl, '/')), '@') }}</span>
                                        </div>
                                    </div>
                                    <svg class="size-4 text-stone-400 group-hover:text-stone-900 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    @else
                        <p class="py-6 text-sm text-stone-600 border-b border-stone-300/80">
                            Belum ada kanal kontak digital yang ditambahkan.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts::public>
