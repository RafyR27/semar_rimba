@php($hasInstagram = filled($profile?->instagram_url))
@php($hasTiktok = filled($profile?->tiktok_url))
@if ($hasInstagram || $hasTiktok)
<section id="medsos" class="py-15 bg-offwhite text-stone-900 border-t border-stone-300 overflow-hidden">
    <div class="w-full px-6 lg:px-35 flex md:flex-row flex-col justify-between items-center gap-5">
        <h2 data-reveal="up" class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-stone-900 leading-tight text-balance">
            Lebih dekat dengan kami
        </h2>

        <div data-reveal="side" style="--reveal-delay: 100ms" class="gap-5 flex">
            @if ($hasInstagram)
            <a href="{{ $profile->instagram_url }}" aria-label="Instagram" class="group bg-white hover:bg-gold text-stone-900 hover:text-white rounded-full p-3 transition-colors duration-300 inline-flex items-center justify-center shadow-xs">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="transition-colors duration-300">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                </svg>
            </a>
            @endif

            @if ($hasTiktok)
            <a href="{{ $profile->tiktok_url }}" aria-label="TikTok" class="group bg-white hover:bg-gold text-stone-900 hover:text-white rounded-full p-3 transition-colors duration-300 inline-flex items-center justify-center shadow-xs">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                    class="transition-colors duration-300"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
            </a>
            @endif
        </div>
    </div>
</section>
@endif
