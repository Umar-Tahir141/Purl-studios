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

/* ── Hero video ────────────────────────────────────────────────────────── */
function initVideo() {
    const section = document.querySelector('.hv-video');
    const video = document.getElementById('hvVideo');
    const button = document.getElementById('hvVideoPlay');
    if (!section || !video || !button) return;

    button.addEventListener('click', () => {
        const playing = !video.paused && !video.ended;
        if (playing) {
            video.pause();
            section.classList.remove('is-playing');
            return;
        }
        // play() rejects on some browsers if the gesture isn't trusted; a
        // rejection just means the poster stays up, which is a fine fallback.
        const attempt = video.play();
        if (attempt && typeof attempt.catch === 'function') attempt.catch(() => {});
        section.classList.add('is-playing');
    });

    // Clicking the frame while it plays pauses it and brings the button back.
    video.addEventListener('click', () => {
        if (video.paused) return;
        video.pause();
        section.classList.remove('is-playing');
    });

    video.addEventListener('pause', () => section.classList.remove('is-playing'));
}

function initHome() {
    initReveal();
    initCapabilityTabs();
    initVideo();
}

document.addEventListener('DOMContentLoaded', initHome);
/* Turbo keeps the document alive between visits, so re-run on each render. */
document.addEventListener('turbo:load', initHome);
