<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    @include('partials.head', [
        'title' => 'SEMAR RIMBA | Mahasiswa Pecinta Alam Politeknik STIA LAN Bandung',
    ])
</head>

<body
    class="min-h-screen bg-offwhite text-content-dark antialiased flex flex-col font-sans selection:bg-gold selection:text-black">
    {{-- Main Navigation (Matching Screenshot Header) --}}
    <header class="sticky top-0 z-40 bg-[#080A08]/95 backdrop-blur-md border-b border-white/10 text-white"
        x-data="{
            mobileOpen: false,
            activeMenu: null,
            closeTimeout: null,
            openMenu(menu) {
                clearTimeout(this.closeTimeout);
                this.activeMenu = menu;
            },
            scheduleClose() {
                this.closeTimeout = setTimeout(() => {
                    this.activeMenu = null;
                }, 180);
            },
            cancelClose() {
                clearTimeout(this.closeTimeout);
            },
            closeMenuImmediately() {
                clearTimeout(this.closeTimeout);
                this.activeMenu = null;
            }
        }"
        x-effect="document.body.classList.toggle('overflow-hidden', mobileOpen)"
        @resize.window="if (window.innerWidth >= 1024 && mobileOpen) mobileOpen = false"
        @mouseleave="scheduleClose()"
        @keydown.escape.window="closeMenuImmediately(); mobileOpen = false">
        <div class="w-full px-6 lg:px-30 h-20 flex items-center justify-between gap-4">
            {{-- Brand Identity --}}
            <a href="{{ route('home') }}"
                @mouseenter="scheduleClose()"
                class="flex items-center gap-3 group focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-md p-1">
                <div class="w-9 h-9">
                    <img src={{ asset('images/logo.png') }} alt="Semar Rimba">
                </div>
                <div class="flex flex-col text-left">
                    <span class="text-base sm:text-lg font-black text-white">
                        SEMAR RIMBA
                    </span>
                </div>
            </a>

            {{-- Desktop Menu Links --}}
            <nav class="hidden lg:flex items-center gap-10 h-full text-sm sm:text-sm font-medium text-stone-300"
                @mouseenter="cancelClose()"
                aria-label="Navigasi Utama">

                {{-- Item: Tentang --}}
                <a href="{{ route('tentang') }}"
                    @mouseenter="openMenu('tentang')"
                    @click="closeMenuImmediately()"
                    class="relative h-full flex items-center gap-1.5 transition font-medium focus:outline-none"
                    :class="activeMenu === 'tentang' ? 'text-gold' : '{{ request()->routeIs('tentang') ? 'text-gold' : 'text-stone-300 hover:text-gold' }}'">
                    <span>Tentang</span>
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-chevron-down preview-icon transition-transform duration-200"
                        :class="activeMenu === 'tentang' ? 'rotate-180 text-gold' : 'text-stone-400 group-hover:text-gold'">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                    <span class="absolute bottom-0 left-0 w-full h-[2px] bg-gold transition-all duration-200"
                        x-show="activeMenu === 'tentang' || {{ request()->routeIs('tentang') ? 'true' : 'false' }}"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-x-0"
                        x-transition:enter-end="opacity-100 scale-x-100"></span>
                </a>

                {{-- Item: Kegiatan --}}
                <a href="{{ route('kegiatan') }}"
                    @mouseenter="openMenu('kegiatan')"
                    @click="closeMenuImmediately()"
                    class="relative h-full flex items-center gap-1.5 transition font-medium focus:outline-none"
                    :class="activeMenu === 'kegiatan' ? 'text-gold' : '{{ request()->routeIs('kegiatan') ? 'text-gold' : 'text-stone-300 hover:text-gold' }}'">
                    <span>Kegiatan</span>
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-chevron-down preview-icon transition-transform duration-200"
                        :class="activeMenu === 'kegiatan' ? 'rotate-180 text-gold' : 'text-stone-400 group-hover:text-gold'">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                    <span class="absolute bottom-0 left-0 w-full h-[2px] bg-gold transition-all duration-200"
                        x-show="activeMenu === 'kegiatan' || {{ request()->routeIs('kegiatan') ? 'true' : 'false' }}"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-x-0"
                        x-transition:enter-end="opacity-100 scale-x-100"></span>
                </a>

                {{-- Item: Berita (Direct Link) --}}
                <a href="{{ route('berita.index') }}"
                    @mouseenter="scheduleClose()"
                    @click="closeMenuImmediately()"
                    class="relative h-full flex items-center transition text-sm sm:text-sm font-medium focus:outline-none {{ request()->routeIs('berita.*') ? 'text-gold' : 'text-stone-300 hover:text-gold' }}">
                    <span>Berita</span>
                    @if (request()->routeIs('berita.*'))
                        <span class="absolute bottom-0 left-0 w-full h-[2px] bg-gold"></span>
                    @endif
                </a>

                {{-- Item: Divisi (Direct Link) --}}
                <a href="{{ route('divisi.index') }}"
                    @mouseenter="scheduleClose()"
                    @click="closeMenuImmediately()"
                    class="relative h-full flex items-center transition text-sm sm:text-sm font-medium focus:outline-none {{ request()->routeIs('divisi.*') ? 'text-gold' : 'text-stone-300 hover:text-gold' }}">
                    <span>Divisi</span>
                    @if (request()->routeIs('divisi.*'))
                        <span class="absolute bottom-0 left-0 w-full h-[2px] bg-gold"></span>
                    @endif
                </a>

                {{-- Item: Galeri (Direct Link) --}}
                <a href="{{ route('galeri.index') }}"
                    @mouseenter="scheduleClose()"
                    @click="closeMenuImmediately()"
                    class="relative h-full flex items-center transition text-sm sm:text-sm font-medium focus:outline-none {{ request()->routeIs('galeri.*') ? 'text-gold' : 'text-stone-300 hover:text-gold' }}">
                    <span>Galeri</span>
                    @if (request()->routeIs('galeri.*'))
                        <span class="absolute bottom-0 left-0 w-full h-[2px] bg-gold"></span>
                    @endif
                </a>

                {{-- Item: Kontak --}}
                <a href="{{ route('kontak.index') }}"
                    @mouseenter="scheduleClose()"
                    @click="closeMenuImmediately()"
                    class="relative h-full flex items-center transition text-sm sm:text-sm font-medium focus:outline-none {{ request()->routeIs('kontak.*') ? 'text-gold' : 'text-stone-300 hover:text-gold' }}">
                    <span>Kontak</span>
                    @if (request()->routeIs('kontak.*'))
                        <span class="absolute bottom-0 left-0 w-full h-[2px] bg-gold"></span>
                    @endif
                </a>
            </nav>

            {{-- Mobile Menu Trigger --}}
            <div class="flex lg:hidden items-center gap-2">
                <button type="button" @click="mobileOpen = !mobileOpen"
                    class="p-2 rounded-lg text-stone-300 hover:text-white hover:bg-white/10 transition"
                    aria-label="Buka menu navigasi" :aria-expanded="mobileOpen.toString()">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Slide-Over Drawer (Left to Right, 3/4 Screen Width) --}}
        <div x-show="mobileOpen" x-cloak class="lg:hidden" x-data="{ openSub: null }">
            {{-- Backdrop Overlay --}}
            <div x-show="mobileOpen"
                x-transition:enter="transition-opacity ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="mobileOpen = false"
                @touchmove.prevent
                class="fixed inset-0 h-dvh w-screen bg-black/65 backdrop-blur-xs z-40"></div>

            {{-- Drawer Panel (w-3/4) --}}
            <div x-show="mobileOpen"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-250 transform"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="fixed top-0 left-0 z-50 h-dvh w-3/4 bg-[#080A08] border-r border-white/10 shadow-2xl flex flex-col justify-between overflow-y-auto overscroll-contain text-white">

                <div>
                    {{-- Drawer Header --}}
                    <div class="h-20 px-5 flex items-center justify-between border-b border-white/10">
                        <a href="{{ route('home') }}" @click="mobileOpen = false" class="flex items-center gap-2.5">
                            <img src="{{ asset('images/logo.png') }}" alt="Semar Rimba" class="size-8">
                            <div class="flex flex-col">
                                <span class="text-sm font-black tracking-wider text-white leading-none">SEMAR RIMBA</span>
                            </div>
                        </a>
                        <button type="button" @click="mobileOpen = false"
                            class="p-1.5 rounded-lg text-stone-400 hover:text-white hover:bg-white/10 transition"
                            aria-label="Tutup menu navigasi">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Accordion Navigation --}}
                    <nav class="px-4 py-5 flex flex-col divide-y divide-white/30 text-sm font-medium" aria-label="Navigasi Mobile">
                        <a href="{{ route('home') }}" @click="mobileOpen = false"
                            class="py-3 px-2 flex items-center justify-between text-stone-200 hover:text-gold font-bold transition">
                            <span>Beranda</span>
                        </a>

                        {{-- Accordion: Tentang --}}
                        <div class="py-1">
                            <button type="button" @click="openSub = openSub === 'tentang' ? null : 'tentang'"
                                class="w-full py-2.5 px-2 flex items-center justify-between text-left font-bold transition"
                                :class="openSub === 'tentang' ? 'text-gold' : 'text-stone-200 hover:text-gold'">
                                <span>Tentang</span>
                                <svg class="size-4 transition-transform duration-200"
                                    :class="openSub === 'tentang' ? 'rotate-180 text-gold' : 'text-stone-400'"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openSub === 'tentang'"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="pl-4 pr-2 pb-2.5 space-y-1 mt-1">
                                <a href="{{ route('tentang') }}#sejarah" @click="mobileOpen = false"
                                    class="block py-2 px-2 rounded-md text-stone-300 hover:text-gold hover:bg-white/5 transition">
                                    <span class="block text-sm font-bold text-white">Sejarah &amp; Asal-Usul</span>
                                    @if (filled($navProfile?->sejarah))
                                        <span class="block text-[11px] text-stone-400 mt-0.5 line-clamp-1">{{ \Illuminate\Support\Str::limit($navProfile->sejarah, 60) }}</span>
                                    @endif
                                </a>
                                <a href="{{ route('tentang') }}#visi-misi" @click="mobileOpen = false"
                                    class="block py-2 px-2 rounded-md text-stone-300 hover:text-gold hover:bg-white/5 transition">
                                    <span class="block text-sm font-bold text-white">Visi &amp; Misi Pengabdian</span>
                                    @if (filled($navProfile?->visi))
                                        <span class="block text-[11px] text-stone-400 mt-0.5 line-clamp-1">{{ \Illuminate\Support\Str::limit($navProfile->visi, 60) }}</span>
                                    @endif
                                </a>
                            </div>
                        </div>

                        {{-- Accordion: Kegiatan --}}
                        <div class="py-1">
                            <button type="button" @click="openSub = openSub === 'kegiatan' ? null : 'kegiatan'"
                                class="w-full py-2.5 px-2 flex items-center justify-between text-left font-bold transition"
                                :class="openSub === 'kegiatan' ? 'text-gold' : 'text-stone-200 hover:text-gold'">
                                <span>Kegiatan</span>
                                <svg class="size-4 transition-transform duration-200"
                                    :class="openSub === 'kegiatan' ? 'rotate-180 text-gold' : 'text-stone-400'"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openSub === 'kegiatan'"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="pl-4 pr-2 pb-2.5 space-y-1 mt-1">
                                @foreach ($navActivities as $activity)
                                    <a href="{{ route('kegiatan.show', $activity->slug) }}" @click="mobileOpen = false"
                                        class="block py-2 px-2 rounded-md text-stone-300 hover:text-gold hover:bg-white/5 transition">
                                        <span class="block text-sm font-bold text-white">{{ $activity->title }}</span>
                                        @if (filled($activity->description))
                                            <span class="block text-[11px] text-stone-400 mt-0.5 line-clamp-1">{{ \Illuminate\Support\Str::limit(strip_tags((string) $activity->description), 70) }}</span>
                                        @endif
                                    </a>
                                @endforeach
                                <a href="{{ route('kegiatan') }}" @click="mobileOpen = false"
                                    class="block py-2 px-2 rounded-md text-sm text-gold font-bold hover:underline transition">
                                    Lihat semua kegiatan &rarr;
                                </a>
                            </div>
                        </div>

                        {{-- Direct Link: Berita --}}
                        <a href="{{ route('berita.index') }}" @click="mobileOpen = false"
                            class="py-3 px-2 flex items-center justify-between font-bold transition {{ request()->routeIs('berita.*') ? 'text-gold' : 'text-stone-200 hover:text-gold' }}">
                            <span>Berita</span>
                            <span aria-hidden="true" class="text-stone-500">&rarr;</span>
                        </a>

                        {{-- Direct Link: Divisi --}}
                        <a href="{{ route('divisi.index') }}" @click="mobileOpen = false"
                            class="py-3 px-2 flex items-center justify-between font-bold transition {{ request()->routeIs('divisi.*') ? 'text-gold' : 'text-stone-200 hover:text-gold' }}">
                            <span>Divisi</span>
                            <span aria-hidden="true" class="text-stone-500">&rarr;</span>
                        </a>

                        {{-- Direct Link: Galeri --}}
                        <a href="{{ route('galeri.index') }}" @click="mobileOpen = false"
                            class="py-3 px-2 flex items-center justify-between font-bold transition {{ request()->routeIs('galeri.*') ? 'text-gold' : 'text-stone-200 hover:text-gold' }}">
                            <span>Galeri</span>
                            <span aria-hidden="true" class="text-stone-500">&rarr;</span>
                        </a>

                        {{-- Direct Link: Kontak --}}
                        <a href="{{ route('kontak.index') }}" @click="mobileOpen = false"
                            class="py-3 px-2 flex items-center justify-between font-bold transition {{ request()->routeIs('kontak.*') ? 'text-gold' : 'text-stone-200 hover:text-gold' }}">
                            <span>Kontak</span>
                            <span aria-hidden="true" class="text-stone-500">&rarr;</span>
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        {{-- Desktop Mega Menu Dropdown Section --}}
        <div x-show="activeMenu !== null"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @mouseenter="cancelClose()"
            @mouseleave="scheduleClose()"
            class="hidden lg:block absolute top-full left-0 w-full bg-offwhite backdrop-blur-xl text-black border-b border-white/10 shadow-2xl z-50">
            <div class="w-full px-6 lg:px-30 py-8 lg:py-10">
                
                {{-- Slot: Tentang --}}
                <div x-show="activeMenu === 'tentang'" class="w-full grid grid-cols-6 gap-8 items-start">
                    {{-- Col 1: Identity & Stats (DB-driven) --}}
                    <div class="col-span-3 pr-2">
                        <span class="text-gold text-sm font-bold tracking-widest uppercase">
                            Tentang {{ $navProfile?->displayName() ?? 'SEMAR RIMBA' }}
                        </span>
                        @if (filled($navProfile?->deskripsi_singkat))
                            <p class="text-sm text-stone-800 leading-relaxed mt-2.5 line-clamp-3">
                                {{ $navProfile->deskripsi_singkat }}
                            </p>
                        @endif
                        <div class="border-t border-stone-200 mt-6 pt-4 grid grid-cols-2 gap-4">
                            <div>
                                <span class="block text-2xl font-black leading-none">{{ $navPengurusCount }}</span>
                                <span class="block text-[11px] font-bold text-stone-800 uppercase tracking-widest mt-1.5">pengurus</span>
                            </div>
                            <div>
                                <span class="block text-2xl font-black leading-none">{{ $navDivisis->count() }}</span>
                                <span class="block text-[11px] font-bold text-stone-800 uppercase tracking-widest mt-1.5">divisi</span>
                            </div>
                        </div>
                    </div>

                    {{-- Col 2: Organisasi (Matches /tentang sections & DB) --}}
                    <div class="col-span-3">
                        <span class="text-[11px] font-bold text-stone-800 uppercase tracking-widest mb-2 block">Halaman Tentang</span>
                        <a href="{{ route('tentang') }}#sejarah" @click="closeMenuImmediately()" class="block py-3 border-b border-stone-200/80 hover:pl-1 transition-all group">
                            <h4 class="text-sm font-bold group-hover:text-gold transition-colors">Sejarah &amp; Asal-Usul</h4>
                            @if (filled($navProfile?->sejarah))
                                <p class="text-sm text-stone-800 mt-0.5 leading-relaxed line-clamp-1">{{ \Illuminate\Support\Str::limit($navProfile->sejarah, 75) }}</p>
                            @endif
                        </a>
                        <a href="{{ route('tentang') }}#visi-misi" @click="closeMenuImmediately()" class="block py-3 border-b border-stone-200/80 hover:pl-1 transition-all group">
                            <h4 class="text-sm font-bold group-hover:text-gold transition-colors">Visi &amp; Misi Pengabdian</h4>
                            @if (filled($navProfile?->visi))
                                <p class="text-sm text-stone-800 mt-0.5 leading-relaxed line-clamp-1">{{ \Illuminate\Support\Str::limit($navProfile->visi, 75) }}</p>
                            @endif
                        </a>
                    </div>
                </div>

                {{-- Slot: Kegiatan --}}
                <div x-show="activeMenu === 'kegiatan'" class="w-full grid grid-cols-9 gap-8 items-start">
                    {{-- Col 1: Identity & Stats (DB-driven) --}}
                    <div class="col-span-3 pr-2">
                        <span class="text-gold text-sm font-bold tracking-widest uppercase">Kegiatan</span>
                        <p class="text-sm text-stone-800 leading-relaxed mt-2.5">
                            Aktivitas penjelajahan alam bebas, pembinaan ketahanan mental rimbawan, serta aksi kepedulian lingkungan hidup.
                        </p>
                        <div class="border-t border-stone-200 mt-6 pt-4 grid grid-cols-2 gap-4">
                            <div>
                                <span class="block text-2xl font-black leading-none">{{ $navActivitiesCount }}</span>
                                <span class="block text-[11px] font-bold text-stone-800 uppercase tracking-widest mt-1.5">kegiatan</span>
                            </div>
                            <div>
                                <span class="block text-2xl font-black leading-none">{{ $navActivityCategoryCount }}</span>
                                <span class="block text-[11px] font-bold text-stone-800 uppercase tracking-widest mt-1.5">kategori</span>
                            </div>
                        </div>
                    </div>

                    {{-- Col 2: Kegiatan Terbaru (DB-driven) --}}
                    <div class="col-span-3">
                        <span class="text-[11px] font-bold text-stone-800 uppercase tracking-widest mb-2 block">Kegiatan Terbaru</span>
                        @forelse ($navActivities as $activity)
                            <a href="{{ route('kegiatan.show', $activity->slug) }}" @click="closeMenuImmediately()" class="block py-3 border-b border-stone-200/80 hover:pl-1 transition-all group">
                                <h4 class="text-sm font-bold group-hover:text-gold transition-colors truncate">
                                    {{ $activity->title }}
                                </h4>
                                @if (filled($activity->description))
                                    <p class="text-sm text-stone-800 mt-0.5 leading-relaxed line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit(strip_tags((string) $activity->description), 90) }}
                                    </p>
                                @endif
                            </a>
                        @empty
                            <p class="py-3 text-sm text-stone-600">Belum ada kegiatan aktif.</p>
                        @endforelse
                        <a href="{{ route('kegiatan') }}" @click="closeMenuImmediately()" class="inline-flex items-center gap-1 pt-3 text-sm font-bold text-gold hover:underline">
                            <span>Lihat semua kegiatan</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                    {{-- Col 3: Featured Activity Card (DB-driven) --}}
                    <div class="col-span-3">
                        @if ($navFeaturedActivity)
                            <div class="relative aspect-[4/3] rounded-lg border border-stone-200 overflow-hidden flex flex-col justify-end p-5 text-white shadow-xs group bg-stone-900">
                                <img src="{{ filled($navFeaturedActivity->image_url) ? $navFeaturedActivity->image_url : asset('images/no-image.jpg') }}"
                                    alt="{{ $navFeaturedActivity->title }}"
                                    class="absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#080A08]/95 via-[#080A08]/45 to-transparent"></div>
                                @if (filled($navFeaturedActivity->category))
                                    <span class="relative z-10 text-[11px] text-gold font-bold uppercase tracking-wider">{{ $navFeaturedActivity->category }}</span>
                                @endif
                                <h4 class="relative z-10 text-sm font-black mt-1 leading-snug line-clamp-2">{{ $navFeaturedActivity->title }}</h4>
                                <a href="{{ route('kegiatan.show', $navFeaturedActivity->slug) }}" @click="closeMenuImmediately()" class="relative z-10 text-sm text-gold font-semibold mt-3 hover:underline flex items-center gap-1">
                                    <span>Lihat detail kegiatan</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        @else
                            <div class="relative aspect-[4/3] rounded-lg border border-stone-200 overflow-hidden flex flex-col justify-end p-5 text-white shadow-xs group bg-stone-900">
                                <img src="{{ asset('images/gambar1.webp') }}" alt="Kegiatan Semar Rimba" class="absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#080A08]/95 via-[#080A08]/45 to-transparent"></div>
                                <h4 class="relative z-10 text-sm font-black leading-snug">Kegiatan SEMAR RIMBA</h4>
                                <a href="{{ route('kegiatan') }}" @click="closeMenuImmediately()" class="relative z-10 text-sm text-gold font-semibold mt-3 hover:underline flex items-center gap-1">
                                    <span>Lihat kegiatan lainnya</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </header>

    {{-- Page Content Slot --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Section 5: Footer (Identitas Organisasi, Navigasi Penting, Divisi, Kontak & Media Sosial) --}}
    @php
        $footerDescription = filled($profile?->deskripsi_singkat)
            ? $profile->deskripsi_singkat
            : 'Unit Kegiatan Mahasiswa Pecinta Alam SEMAR RIMBA hadir sebagai wahana pembentukan karakter mandiri dan kepemimpinan rimbawan muda.';
        $contactAlamat = $profile?->alamat;
        $contactMaps = $profile?->google_maps_url;
        $contactEmail = $profile?->email;
        $contactTelepon = $profile?->telepon;
        $contactWhatsapp = $profile?->whatsapp;
        $contactInstagram = $profile?->instagram_url;
        $contactTiktok = $profile?->tiktok_url;
        $hasContactInfo = filled($contactAlamat) || filled($contactMaps) || filled($contactEmail) || filled($contactTelepon) || filled($contactWhatsapp) || filled($contactInstagram) || filled($contactTiktok);
    @endphp
    <footer id="kontak" class="bg-[#080A08] border-t border-stone-800 text-stone-300 py-16">
        <div class="w-full px-6 lg:px-35">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-stone-800">
                {{-- Column 1: Identity & Deskripsi Singkat --}}
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9">
                            <img src="{{ $profile?->logoUrl() ?? asset('images/logo.png') }}" alt="{{ $profile?->displayName() ?? 'Semar Rimba' }}" class="size-full object-contain">
                        </div>
                        <div class="flex flex-col">
                            <h3 class="text-base font-black tracking-wider text-white">{{ $profile?->displayName() ?? 'SEMAR RIMBA' }}</h3>
                            <p class="text-[10px] uppercase tracking-widest text-gold font-bold">POLITEKNIK STIA LAN BANDUNG</p>
                        </div>
                    </div>

                    <p class="text-sm text-stone-400 leading-relaxed text-pretty">
                        {{ $footerDescription }}
                    </p>
                </div>

                {{-- Column 2: Navigasi Penting --}}
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-sm font-bold uppercase tracking-widest text-white">NAVIGASI PENTING</h4>
                    <ul class="space-y-2 text-sm text-stone-400 font-medium">
                        <li><a href="{{ route('home') }}" class="hover:text-gold transition">Beranda</a></li>
                        <li><a href="{{ route('tentang') }}" class="hover:text-gold transition">Tentang Kami</a></li>
                        <li><a href="{{ route('kegiatan') }}" class="hover:text-gold transition">Kegiatan &amp; Pengabdian</a></li>
                        <li><a href="{{ route('berita.index') }}" class="hover:text-gold transition">Berita &amp; Kabar</a></li>
                        <li><a href="{{ route('home') }}#divisi" class="hover:text-gold transition">Divisi</a></li>
                        <li><a href="#kontak" class="hover:text-gold transition">Kontak Sekretariat</a></li>
                    </ul>
                </div>

                {{-- Column 3: Divisi (Dinamis dari database dengan fallback) --}}
                <div class="lg:col-span-2 space-y-3">
                    <h4 class="text-sm font-bold uppercase tracking-widest text-white">DIVISI</h4>
                    <ul class="space-y-2 text-sm text-stone-400 font-medium">
                        @foreach ($navDivisis as $divisi)
                            <li>
                                <a href="{{ route('home') }}{{ $divisi->url ?? '#divisi' }}" class="hover:text-gold transition">
                                    {{ $divisi->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Column 4: Kontak & Media Sosial (Hanya tampil jika data tersedia) --}}
                @if ($hasContactInfo)
                    <div class="lg:col-span-3 space-y-3.5">
                        <h4 class="text-sm font-bold uppercase tracking-widest text-white">KONTAK &amp; MEDIA</h4>

                        <ul class="space-y-2.5 text-sm text-stone-300">
                            @if (filled($contactAlamat))
                                <li class="flex items-start gap-2.5">
                                    <svg class="size-4 text-gold shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10Z" />
                                        <circle cx="12" cy="11" r="2.25" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-stone-400 leading-relaxed">{!! nl2br(e($contactAlamat)) !!}</p>
                                        @if (filled($contactMaps))
                                            <a href="{{ $contactMaps }}" target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 text-xs font-bold text-gold hover:underline">
                                                <span>Lihat di Google Maps</span>
                                                <span aria-hidden="true">&rarr;</span>
                                            </a>
                                        @endif
                                    </div>
                                </li>
                            @elseif (filled($contactMaps))
                                <li class="flex items-center gap-2.5">
                                    <svg class="size-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10Z" />
                                        <circle cx="12" cy="11" r="2.25" />
                                    </svg>
                                    <a href="{{ $contactMaps }}" target="_blank" rel="noopener noreferrer"
                                        class="text-gold font-semibold hover:underline">
                                        Lihat Lokasi di Google Maps
                                    </a>
                                </li>
                            @endif

                            @if (filled($contactEmail))
                                <li class="flex items-center gap-2.5">
                                    <svg class="size-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="2" y="4" width="20" height="16" rx="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                    </svg>
                                    <a href="mailto:{{ $contactEmail }}" class="text-stone-300 hover:text-gold transition break-all">
                                        {{ $contactEmail }}
                                    </a>
                                </li>
                            @endif

                            @if (filled($contactTelepon))
                                <li class="flex items-center gap-2.5">
                                    <svg class="size-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z" />
                                    </svg>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactTelepon) }}" class="text-stone-300 hover:text-gold transition">
                                        {{ $contactTelepon }}
                                    </a>
                                </li>
                            @endif

                            @if (filled($contactWhatsapp))
                                <li class="flex items-center gap-2.5">
                                    <svg class="size-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1Zm0 0a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
                                    </svg>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contactWhatsapp) }}"
                                        target="_blank" rel="noopener noreferrer"
                                        class="text-stone-300 hover:text-gold transition">
                                        {{ $contactWhatsapp }}
                                    </a>
                                </li>
                            @endif

                            @if (filled($contactInstagram))
                                <li class="flex items-center gap-2.5">
                                    <svg class="size-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                                    </svg>
                                    <a href="{{ $contactInstagram }}" target="_blank" rel="noopener noreferrer"
                                        class="text-stone-300 hover:text-gold transition">
                                        {{ '@'.ltrim(basename(rtrim($contactInstagram, '/')), '@') }}
                                    </a>
                                </li>
                            @endif

                            @if (filled($contactTiktok))
                                <li class="flex items-center gap-2.5">
                                    <svg class="size-4 text-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5" />
                                    </svg>
                                    <a href="{{ $contactTiktok }}" target="_blank" rel="noopener noreferrer"
                                        class="text-stone-300 hover:text-gold transition">
                                        {{ '@'.ltrim(basename(rtrim($contactTiktok, '/')), '@') }}
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Copyright & Tagline Bar --}}
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-stone-500">
                <p>&copy; {{ date('Y') }} UKM Mapala {{ $profile?->displayName() ?? 'Semar Rimba' }} Politeknik STIA LAN Bandung. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
