@php
    $ratios = ['aspect-[4/3]', 'aspect-[4/5]', 'aspect-[4/3]', 'aspect-[4/4.2]', 'aspect-[4/3]', 'aspect-[4/4.6]'];
@endphp

<x-layouts::public :title="'Galeri Dokumentasi — SEMAR RIMBA Politeknik STIA LAN Bandung'">
    {{-- Compact Dark Editorial Hero --}}
    <section id="hero-galeri" class="relative overflow-hidden text-white bg-[#0B1510] border-b border-white/10">
        <div class="hero-backdrop-enter absolute inset-0 pointer-events-none overflow-hidden select-none z-0">
            <img src="{{ asset('images/gambar1.webp') }}"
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
                        <span class="text-gold font-semibold" aria-current="page">Galeri</span>
                    </li>
                </ol>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl space-y-3">
                    <h1 class="hero-title-enter text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-[1.1] text-balance">
                        Galeri Dokumentasi
                    </h1>
                    <p class="hero-desc-enter text-sm sm:text-base text-stone-300 leading-relaxed text-pretty max-w-xl">
                        Rekam jejak visual penjelajahan, latihan teknis, dan aksi konservasi rimbawan SEMAR RIMBA.
                    </p>
                </div>

                <div class="hero-stat-enter shrink-0 border-t md:border-t-0 pt-4 md:pt-0 border-white/15">
                    <span class="block text-2xl font-black tabular-nums leading-none text-gold">{{ $galleries->total() }}</span>
                    <span class="block text-[11px] font-bold uppercase tracking-widest text-stone-400 mt-1.5">Dokumentasi</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Editorial Masonry with Infinite Scroll Pagination --}}
    <section id="katalog-galeri"
        class="py-14 lg:py-20 bg-offwhite text-stone-900 border-b border-stone-200 min-h-[50vh]"
        x-data="{
            nextUrl: {{ \Illuminate\Support\Js::from($galleries->nextPageUrl()) }},
            loading: false,
            observer: null,
            init() {
                if (!this.nextUrl || typeof IntersectionObserver === 'undefined') return;
                this.observer = new IntersectionObserver((entries) => {
                    if (entries.some((e) => e.isIntersecting)) {
                        this.loadMore();
                    }
                }, { rootMargin: '200px 0px' });
                if (this.$refs.sentinel) {
                    this.observer.observe(this.$refs.sentinel);
                }
            },
            async loadMore() {
                if (this.loading || !this.nextUrl) return;
                this.loading = true;
                try {
                    const url = new URL(this.nextUrl, window.location.origin);
                    url.searchParams.set('partial', '1');
                    const res = await fetch(url.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) throw new Error('Failed to load');
                    const data = await res.json();
                    const grid = this.$refs.masonry;
                    (data.items || []).forEach((item) => {
                        const card = document.createElement('div');
                        card.className = 'break-inside-avoid rounded-xl overflow-hidden bg-stone-900 border border-stone-200 group';
                        const wrap = document.createElement('div');
                        wrap.className = `${item.ratio || 'aspect-[4/3]'} w-full overflow-hidden`;
                        const img = document.createElement('img');
                        img.src = item.image_url;
                        img.alt = item.title || 'Dokumentasi SEMAR RIMBA';
                        img.loading = 'lazy';
                        img.className = 'size-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]';
                        wrap.appendChild(img);
                        card.appendChild(wrap);
                        grid.appendChild(card);
                    });
                    this.nextUrl = data.next_page_url || null;
                    if (!this.nextUrl && this.observer) {
                        this.observer.disconnect();
                    }
                } catch {
                    // Leave nextUrl intact so user or retry can continue
                } finally {
                    this.loading = false;
                }
            }
        }">
        <div class="w-full px-6 lg:px-35 space-y-10">
            @if ($galleries->isEmpty())
                <div class="py-16 text-center border-t border-b border-stone-300/80">
                    <p class="text-base sm:text-lg font-semibold text-stone-600">
                        Belum ada dokumentasi galeri.
                    </p>
                </div>
            @else
                <div x-ref="masonry" class="columns-1 sm:columns-2 lg:columns-3 gap-5 space-y-5">
                    @foreach ($galleries as $index => $gallery)
                        @php
                            $photoUrl = filled($gallery->image_url) ? $gallery->image_url : asset('images/no-image.jpg');
                            $ratio = $ratios[$index % count($ratios)];
                        @endphp
                        <div data-reveal="card" style="--reveal-delay: {{ min(($index % 6) * 55, 275) }}ms" class="break-inside-avoid rounded-xl overflow-hidden bg-stone-900 border border-stone-200 group">
                            <div class="{{ $ratio }} w-full overflow-hidden">
                                <img src="{{ $photoUrl }}"
                                    alt="{{ $gallery->title }}"
                                    class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                                    loading="lazy" />
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Infinite Scroll Sentinel & Status --}}
                <div x-ref="sentinel" class="pt-4 flex flex-col items-center justify-center gap-3">
                    <template x-if="loading">
                        <p class="text-xs font-semibold tracking-wide text-stone-500">
                            Memuat dokumentasi berikutnya...
                        </p>
                    </template>
                    <noscript>
                        @if ($galleries->hasPages())
                            <div>{{ $galleries->links() }}</div>
                        @endif
                    </noscript>
                </div>
            @endif
        </div>
    </section>

    @include('partials.homepage.medsos')
</x-layouts::public>
