import Swiper from "swiper";
import { Autoplay, EffectFade, Navigation, Pagination } from "swiper/modules";
import "swiper/css";
import "swiper/css/effect-fade";
import { Editor } from "@tiptap/core";
import StarterKit from "@tiptap/starter-kit";

window.createTiptapAlpineData = function (initialContent = "") {
    let editor = null;

    return {
        content: initialContent,
        tick: 0,

        init() {
            editor = new Editor({
                element: this.$refs.editor,
                extensions: [StarterKit],
                content: this.content || "",
                editorProps: {
                    attributes: {
                        class: "tiptap-prose min-h-[180px] px-3.5 py-3 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none",
                    },
                },
                onUpdate: ({ editor: instance }) => {
                    this.content = instance.isEmpty ? "" : instance.getHTML();
                    this.tick++;
                },
                onSelectionUpdate: () => {
                    this.tick++;
                },
                onTransaction: () => {
                    this.tick++;
                },
            });
        },

        destroy() {
            if (editor) {
                editor.destroy();
                editor = null;
            }
        },

        isActive(name, attrs = {}) {
            void this.tick;
            return editor ? editor.isActive(name, attrs) : false;
        },

        toggleBold() {
            editor?.chain().focus().toggleBold().run();
        },
        toggleItalic() {
            editor?.chain().focus().toggleItalic().run();
        },
        toggleStrike() {
            editor?.chain().focus().toggleStrike().run();
        },
        toggleHeading(level) {
            editor?.chain().focus().toggleHeading({ level }).run();
        },
        toggleBulletList() {
            editor?.chain().focus().toggleBulletList().run();
        },
        toggleOrderedList() {
            editor?.chain().focus().toggleOrderedList().run();
        },
        toggleBlockquote() {
            editor?.chain().focus().toggleBlockquote().run();
        },
        undo() {
            editor?.chain().focus().undo().run();
        },
        redo() {
            editor?.chain().focus().redo().run();
        },
    };
};

function initHeroSwiper() {
    const heroSwiperEl = document.querySelector(".hero-swiper");
    if (!heroSwiperEl || heroSwiperEl.swiper) return;

    const slideCount = heroSwiperEl.querySelectorAll(".swiper-slide").length;
    const hasMultipleSlides = slideCount > 1;
    const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    new Swiper(heroSwiperEl, {
        modules: [Autoplay, EffectFade],
        effect: "fade",
        fadeEffect: {
            crossFade: true,
        },
        loop: hasMultipleSlides,
        speed: 1000,
        autoplay:
            hasMultipleSlides && !prefersReducedMotion
                ? {
                      delay: 5000,
                      disableOnInteraction: false,
                  }
                : false,
        allowTouchMove: false,
    });
}

let rangkaianSwiper = null;

function initRangkaianSwiper() {
    const el = document.querySelector(".rangkaian-swiper");
    if (!el) return;

    const isMobile = window.innerWidth < 1024;

    if (isMobile) {
        if (!rangkaianSwiper || rangkaianSwiper.destroyed) {
            rangkaianSwiper = new Swiper(el, {
                modules: [Navigation, Pagination],
                slidesPerView: 1.15,
                spaceBetween: 20,
                grabCursor: true,
                speed: 400,
                navigation: {
                    prevEl: ".rangkaian-prev",
                    nextEl: ".rangkaian-next",
                },
                pagination: {
                    el: ".rangkaian-pagination",
                    type: "fraction",
                    formatFractionCurrent: (number) =>
                        String(number).padStart(2, "0"),
                    formatFractionTotal: (number) =>
                        String(number).padStart(2, "0"),
                    renderFraction: function (currentClass, totalClass) {
                        return `<span class="${currentClass}"></span> / <span class="${totalClass}"></span>`;
                    },
                },
                breakpoints: {
                    640: {
                        slidesPerView: 1.6,
                        spaceBetween: 24,
                    },
                    768: {
                        slidesPerView: 2.2,
                        spaceBetween: 28,
                    },
                },
            });
        }
    } else {
        if (rangkaianSwiper && !rangkaianSwiper.destroyed) {
            rangkaianSwiper.destroy(true, true);
            rangkaianSwiper = null;
        }
    }
}

function initKegiatanSwiper() {
    const kegiatanSection = document.getElementById("kegiatan");
    const kegiatanSwiperEl = document.querySelector(".kegiatan-swiper");
    if (!kegiatanSection || !kegiatanSwiperEl || kegiatanSwiperEl.swiper) return;

    const totalSlides = kegiatanSwiperEl.querySelectorAll(".swiper-slide").length;
    const hasMultipleSlides = totalSlides > 1;
    const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    const counterEl = kegiatanSection.querySelector("[data-kegiatan-counter]");
    const remainingEl = kegiatanSection.querySelector("[data-kegiatan-remaining]");
    const prevBtn = kegiatanSection.querySelector("[data-kegiatan-prev]");
    const nextBtn = kegiatanSection.querySelector("[data-kegiatan-next]");

    const syncCounter = (index) => {
        const current = index + 1;
        const remaining = Math.max(0, totalSlides - current);

        if (counterEl) {
            counterEl.textContent = `${String(current).padStart(2, "0")} / ${String(totalSlides).padStart(2, "0")}`;
        }

        if (remainingEl) {
            remainingEl.textContent =
                remaining === 0 ? "Slide terakhir" : `Sisa ${remaining} slide`;
        }
    };

    const swiper = new Swiper(kegiatanSwiperEl, {
        modules: [Autoplay, EffectFade],
        effect: "fade",
        fadeEffect: {
            crossFade: true,
        },
        loop: hasMultipleSlides,
        speed: 900,
        autoplay:
            hasMultipleSlides && !prefersReducedMotion
                ? {
                      delay: 5000,
                      disableOnInteraction: false,
                  }
                : false,
        allowTouchMove: hasMultipleSlides,
        on: {
            realIndexChange(instance) {
                syncCounter(instance.realIndex);
            },
            slideChange(instance) {
                syncCounter(instance.realIndex);
            },
        },
    });

    if (hasMultipleSlides) {
        prevBtn?.addEventListener("click", () => swiper.slidePrev());
        nextBtn?.addEventListener("click", () => swiper.slideNext());
    }
}

function initAllSwipers() {
    initHeroSwiper();
    initKegiatanSwiper();
    initRangkaianSwiper();
}

let scrollRevealObserver = null;

function initScrollReveal() {
    if (scrollRevealObserver) {
        scrollRevealObserver.disconnect();
        scrollRevealObserver = null;
    }

    const elements = document.querySelectorAll("[data-reveal]");
    if (!elements.length) return;

    const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;
    if (prefersReducedMotion || typeof IntersectionObserver === "undefined") {
        elements.forEach((el) => {
            el.classList.remove("is-reveal-ready");
            el.classList.add("is-revealed");
        });
        return;
    }

    const viewportHeight =
        window.innerHeight || document.documentElement.clientHeight;
    const pendingElements = [];

    elements.forEach((el) => {
        if (el.classList.contains("is-revealed")) return;

        const rect = el.getBoundingClientRect();
        if (rect.top < viewportHeight * 0.94 && rect.bottom > 0) {
            el.classList.remove("is-reveal-ready");
            el.classList.add("is-revealed");
        } else {
            el.classList.add("is-reveal-ready");
            pendingElements.push(el);
        }
    });

    if (!pendingElements.length) return;

    scrollRevealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const target = entry.target;
                target.classList.remove("is-reveal-ready");
                target.classList.add("is-revealed");
                observer.unobserve(target);
            });
        },
        {
            threshold: 0.12,
            rootMargin: "0px 0px -48px 0px",
        },
    );

    pendingElements.forEach((el) => scrollRevealObserver.observe(el));
}

function initPageEnhancements() {
    initAllSwipers();
    initScrollReveal();
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initPageEnhancements);
} else {
    initPageEnhancements();
}

window.addEventListener("resize", initRangkaianSwiper);
document.addEventListener("livewire:navigated", initPageEnhancements);
