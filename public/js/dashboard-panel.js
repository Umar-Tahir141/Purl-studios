/**
 * dashboard-panel.js
 * Place this file at: public/js/dashboard-panel.js
 * Included from userdash-partials/brand-dashboard.blade.php via:
 *   <script src="{{ asset('js/dashboard-panel.js') }}"></script>
 *
 * Category showcase sliders + active-card redirect.
 * Re-initializes on turbo-frame reload so it keeps working when the
 * user navigates back to the Dashboard tab without a full page load.
 */
(function () {
    'use strict';

    const SWIPE_THRESHOLD = 40; // px

    function initSlider(sliderEl) {
        const track = sliderEl.querySelector('[data-cs-track]');
        const slides = Array.from(track.children);
        const prevBtn = sliderEl.querySelector('[data-cs-prev]');
        const nextBtn = sliderEl.querySelector('[data-cs-next]');
        const dotsWrap = sliderEl.querySelector('[data-cs-dots]');
        const autoplayMs = parseInt(sliderEl.dataset.autoplay, 10) || 4500;

        if (slides.length <= 1) return;

        // Build infinite loop: clone first + last slide
        const firstClone = slides[0].cloneNode(true);
        const lastClone = slides[slides.length - 1].cloneNode(true);
        firstClone.setAttribute('aria-hidden', 'true');
        lastClone.setAttribute('aria-hidden', 'true');
        track.appendChild(firstClone);
        track.insertBefore(lastClone, slides[0]);

        let index = 1; // start at first real slide (offset by prepended clone)
        let timer = null;
        let isDragging = false;
        let dragStartX = 0;
        let dragDelta = 0;
        let suppressClick = false;

        const total = slides.length; // real slide count

        function setPosition(withTransition) {
            track.style.transition = withTransition ? '' : 'none';
            track.style.transform = `translateX(-${index * 100}%)`;
        }

        function updateDots() {
            if (!dotsWrap) return;
            const dots = dotsWrap.querySelectorAll('.cs-dot');
            const realIndex = (index - 1 + total) % total;
            dots.forEach((d, i) => d.classList.toggle('is-active', i === realIndex));
        }

        function goTo(newIndex) {
            index = newIndex;
            setPosition(true);
            updateDots();
        }

        function next() {
            goTo(index + 1);
        }

        function prev() {
            goTo(index - 1);
        }

        // Snap invisibly when we land on a clone
        track.addEventListener('transitionend', () => {
            if (index === total + 1) {
                index = 1;
                setPosition(false);
            } else if (index === 0) {
                index = total;
                setPosition(false);
            }
            updateDots();
        });

        // Dots
        if (dotsWrap) {
            dotsWrap.innerHTML = '';
            slides.forEach((_, i) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'cs-dot' + (i === 0 ? ' is-active' : '');
                dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                dot.addEventListener('click', (e) => {
                    e.stopPropagation();
                    goTo(i + 1);
                    restartAutoplay();
                });
                dotsWrap.appendChild(dot);
            });
        }

        // Prev / Next
        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                prev();
                restartAutoplay();
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                next();
                restartAutoplay();
            });
        }

        // Autoplay
        function startAutoplay() {
            stopAutoplay();
            timer = setInterval(next, autoplayMs);
        }
        function stopAutoplay() {
            if (timer) clearInterval(timer);
        }
        function restartAutoplay() {
            startAutoplay();
        }

        sliderEl.addEventListener('mouseenter', stopAutoplay);
        sliderEl.addEventListener('mouseleave', startAutoplay);

        // Touch swipe
        track.addEventListener('touchstart', (e) => {
            isDragging = true;
            dragStartX = e.touches[0].clientX;
            dragDelta = 0;
            stopAutoplay();
        }, { passive: true });

        track.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
            dragDelta = e.touches[0].clientX - dragStartX;
        }, { passive: true });

        track.addEventListener('touchend', () => {
            if (!isDragging) return;
            isDragging = false;
            if (Math.abs(dragDelta) > SWIPE_THRESHOLD) {
                suppressClick = true;
                dragDelta < 0 ? next() : prev();
                setTimeout(() => { suppressClick = false; }, 50);
            }
            startAutoplay();
        });

        setPosition(false);
        startAutoplay();

        return {
            wasDragging: () => suppressClick,
        };
    }

    function initActiveCardRedirect(card) {
        const href = card.dataset.href;
        if (!href) return;

        function go(e) {
            // Ignore clicks on slider controls/dots — they stop propagation themselves,
            // this is just a safety net.
            if (e.target.closest('.cs-nav') || e.target.closest('.cs-dot')) return;
            window.location.href = href;
        }

        card.addEventListener('click', go);
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                window.location.href = href;
            }
        });
    }

    function init() {
        document.querySelectorAll('.cat-card-slider[data-cs-slider]:not([data-cs-bound])').forEach((el) => {
            el.setAttribute('data-cs-bound', '1');
            initSlider(el);
        });
        document.querySelectorAll('.cat-card--active[data-active="true"]:not([data-cs-bound])').forEach((el) => {
            initActiveCardRedirect(el);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Re-run when the dashboard turbo-frame reloads (e.g. switching back to
    // the Dashboard tab), same pattern products-panel.js uses for its search box.
    document.addEventListener('turbo:frame-load', (e) => {
        if (e.target.id !== 'dashboard-panel') return;
        init();
    });
})();