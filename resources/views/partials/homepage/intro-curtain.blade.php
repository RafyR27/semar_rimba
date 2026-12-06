<div id="semar-intro-curtain"
    class="semar-intro-curtain fixed inset-0 z-[100] flex flex-col items-center justify-center bg-[#faf8f3] overflow-hidden select-none"
    aria-hidden="true">
    {{-- Warm Gold Atmospheric Glow --}}
    <div
        class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_center,_rgba(231,185,31,0.18)_0%,_rgba(231,185,31,0.05)_42%,_transparent_72%)]">
    </div>

    {{-- Wayang Semar Silhouette (Large, Bottom-Left Corner) --}}
    <div class="pointer-events-none absolute -bottom-4 -left-8 sm:-left-6 md:-left-4 z-0 overflow-hidden">
        <div class="intro-wayang-enter">
            <img src="{{ asset('images/wayang-semar.png') }}" alt=""
                class="intro-wayang-sway w-64 sm:w-80 md:w-[26rem] lg:w-[30rem] h-auto object-contain brightness-0 opacity-[0.09]"
                loading="eager" decoding="sync" />
        </div>
    </div>

    {{-- Centerpiece: Logo Above + SEMAR RIMBA Title --}}
    <div class="relative z-10 flex flex-col items-center px-6 text-center">
        <div class="intro-wayang-enter mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SEMAR RIMBA"
                class="size-20 sm:size-24 md:size-28 object-contain drop-shadow-[0_12px_28px_rgba(74,47,26,0.16)]"
                loading="eager" decoding="sync" />
        </div>

        <div class="intro-label-enter flex flex-col items-center gap-2.5">
            <span class="h-px w-14 bg-[#b98916]/60"></span>
            <p class="font-yellow text-2xl sm:text-3xl md:text-4xl font-black tracking-[0.22em] text-[#2a1d12] uppercase">
                SEMAR RIMBA
            </p>
        </div>
    </div>

    {{-- Bottom Gold Accent Line --}}
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-0.5 bg-linear-to-r from-transparent via-[#b98916]/60 to-transparent">
    </div>
</div>

<script>
    (() => {
        const curtain = document.getElementById('semar-intro-curtain');
        if (!curtain) {
            return;
        }

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) {
            curtain.remove();
            return;
        }

        const root = document.documentElement;
        const previousOverflow = root.style.overflow;
        root.style.overflow = 'hidden';

        let opened = false;
        const openCurtain = () => {
            if (opened) {
                return;
            }
            opened = true;
            curtain.classList.add('is-opening');
            root.style.overflow = previousOverflow;

            const cleanup = () => curtain.remove();
            curtain.addEventListener('transitionend', cleanup, { once: true });
            window.setTimeout(cleanup, 1000);
        };

        const timer = window.setTimeout(openCurtain, 1150);

        curtain.addEventListener('click', () => {
            window.clearTimeout(timer);
            openCurtain();
        }, { once: true });
    })();
</script>
