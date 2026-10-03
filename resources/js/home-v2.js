/*
 |--------------------------------------------------------------------------
 | Homepage V2 — scroll reveal, capability tabs, hero video
 |--------------------------------------------------------------------------
 | No dependencies. Everything degrades to "visible and usable" if JS never
 | runs, and every motion path is skipped when the visitor asks for reduced
 | motion.
 */

const reduceMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ── Scroll reveal ─────────────────────────────────────────────────────── */
function initReveal() {
    const items = document.querySelectorAll('[data-rise]');
    if (!items.length) return;

    // No IntersectionObserver, or motion is unwanted: show everything now.
    if (reduceMotion() || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-in'));
        return;
    }

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-in');
                io.unobserve(entry.target);   // reveal once, then stop watching
            });
        },
        { rootMargin: '0px 0px -12% 0px', threshold: 0.12 }
    );

    items.forEach((el) => io.observe(el));
}

/* ── Capability tabs ───────────────────────────────────────────────────── */
function initCapabilityTabs() {
    const tabs = Array.from(document.querySelectorAll('.hv-cap-tab'));
    if (!tabs.length) return;

    const select = (tab) => {
        tabs.forEach((t) => {
            const panel = document.getElementById(t.getAttribute('aria-controls'));
            const on = t === tab;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (panel) panel.hidden = !on;
        });
    };

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => select(tab));

        // Arrow keys move between tabs, as a tablist is expected to.
        tab.addEventListener('keydown', (e) => {
            const dir = e.key === 'ArrowDown' || e.key === 'ArrowRight' ? 1
                      : e.key === 'ArrowUp'   || e.key === 'ArrowLeft'  ? -1
                      : 0;
            if (!dir) return;
            e.preventDefault();
            const next = tabs[(i + dir + tabs.length) % tabs.length];
            select(next);
            next.focus();
        });
    });
}

/* ── Hero video ───────────────────────────────────────── */
/* The markup carries muted + loop + playsinline + preload="none" and deliberately
   no controls or autoplay. The video sits below the fold, so it is only started
   once it is about to scroll into view - loading it on page open made it compete
   with the above-the-fold images for bandwidth. Once started it autoplays and
   loops as before; the listeners only nudge playback back when a browser declines
   the first attempt or parks the video after the tab has been in the background. */
function initVideo() {
    const video = document.getElementById('hvVideo');
    if (!video) return;
    // Hero background: honour reduced-motion - the poster frame stays up.
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        // The markup autoplays; stop it for people who asked for less motion.
        video.removeAttribute('autoplay');
        video.pause();
        return;
    }

    const play = () => {
        if (!video.paused) return;
        // Autoplay is only permitted while muted; keep that true no matter what.
        video.muted = true;
        const attempt = video.play();
        // A rejection just means the poster stays up, which is a fine fallback.
        if (attempt && typeof attempt.catch === 'function') attempt.catch(() => {});
    };

    const start = () => {
        play();
        video.addEventListener('loadeddata', play);
        video.addEventListener('pause', play);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) play();
        });
    };

    // Very old browsers without IntersectionObserver just start straight away.
    if (!('IntersectionObserver' in window)) {
        start();
        return;
    }

    const io = new IntersectionObserver((entries) => {
        if (entries.some((e) => e.isIntersecting)) {
            io.disconnect();
            start();
        }
    }, { rootMargin: '400px 0px' });
    io.observe(video);
}

function initHome() {
    initReveal();
    initCapabilityTabs();
    initVideo();
}

document.addEventListener('DOMContentLoaded', initHome);
/* Turbo keeps the document alive between visits, so re-run on each render. */
document.addEventListener('turbo:load', initHome);
