/* ============ RELOAD STARTS AT TOP (not last-scrolled section) ============ */
if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}
window.addEventListener('load', function () {
    window.scrollTo(0, 0);
});

/* ============ SMART HIDE/SHOW NAVBAR ============ */
(function () {
    const nav = document.getElementById('psNavbar');
    if (!nav) return;

    let lastScrollY = window.scrollY;
    let ticking = false;
    const scrollThreshold = 80;

    function updateNav() {
        const currentScrollY = window.scrollY;

        if (currentScrollY > scrollThreshold) {
            if (currentScrollY > lastScrollY) {
                nav.classList.add('nav-hidden');
                nav.classList.remove('nav-visible');
            } else {
                nav.classList.remove('nav-hidden');
                nav.classList.add('nav-visible');
            }
        } else {
            nav.classList.remove('nav-hidden');
            nav.classList.add('nav-visible');
        }

        nav.classList.toggle('scrolled', currentScrollY > 30);

        lastScrollY = currentScrollY;
        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(updateNav);
            ticking = true;
        }
    }, {
        passive: true
    });

    nav.classList.add('nav-visible');
})();

/* ============ MOBILE MENU & FAQ ============ */
document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.getElementById('psHamburger');
    const drawer = document.getElementById('psDrawer');
    const backdrop = document.getElementById('psBackdrop');
    const closeBtn = document.getElementById('psClose');

    if (hamburger && drawer && backdrop) {
        hamburger.onclick = function () {
            drawer.classList.add('open');
            backdrop.classList.add('open');
        };
    }

    if (closeBtn && drawer && backdrop) {
        closeBtn.onclick = function () {
            drawer.classList.remove('open');
            backdrop.classList.remove('open');
        };
    }

    if (backdrop && drawer) {
        backdrop.onclick = function () {
            drawer.classList.remove('open');
            backdrop.classList.remove('open');
        };
    }

    document.querySelectorAll('.faq-q').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            if (!item) return;

            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
            if (!wasOpen) item.classList.add('open');
        });
    });
});

/* ============ GSAP BUTTON FLAIR ============ */
document.addEventListener('DOMContentLoaded', function () {
    if (typeof gsap === 'undefined') return;

    document.querySelectorAll(".button").forEach(button => {
        const flair = button.querySelector(".button__flair");
        if (!flair) return;

        button.addEventListener("mousemove", (e) => {
            const rect = button.getBoundingClientRect();
            gsap.set(flair, {
                x: e.clientX - rect.left,
                y: e.clientY - rect.top
            });
        });

        button.addEventListener("mouseenter", () => {
            gsap.to(flair, {
                scale: 1,
                duration: 0.4,
                ease: "power2.out"
            });
        });

        button.addEventListener("mouseleave", () => {
            gsap.to(flair, {
                scale: 0,
                duration: 0.4,
                ease: "power2.out"
            });
        });
    });
});

/* ============ SWATCH TRACK MARQUEE ============ */
(function () {
    const track = document.querySelector('.swatch-track');
    if (!track) return;

    const originalItems = Array.from(track.children);
    if (originalItems.length === 0) return;

    originalItems.forEach(item => {
        track.appendChild(item.cloneNode(true));
    });

    let position = 0;
    let animationId;
    const speed = 0.8;

    function getGap() {
        const trackStyle = getComputedStyle(track);
        return parseFloat(trackStyle.gap) || parseFloat(trackStyle.columnGap) || 0;
    }

    function getFirstSetWidth() {
        const gap = getGap();
        let width = 0;

        originalItems.forEach((item, index) => {
            const style = getComputedStyle(item);
            const itemWidth = item.getBoundingClientRect().width;
            const marginLeft = parseFloat(style.marginLeft) || 0;
            const marginRight = parseFloat(style.marginRight) || 0;

            width += itemWidth + marginLeft + marginRight;

            if (index < originalItems.length - 1) {
                width += gap;
            }
        });

        return width;
    }

    function animate() {
        position -= speed;
        const firstSetWidth = getFirstSetWidth();

        if (Math.abs(position) >= firstSetWidth) {
            position = 0;
        }

        track.style.transform = `translateX(${position}px)`;
        animationId = requestAnimationFrame(animate);
    }

    if (document.readyState === 'complete') {
        animate();
    } else {
        window.addEventListener('load', animate);
    }

    if (track.parentElement) {
        track.parentElement.addEventListener('mouseenter', () => cancelAnimationFrame(animationId));
        track.parentElement.addEventListener('mouseleave', animate);
    }
})();

/* ============ BRANDS ROW MARQUEE ============ */
(function () {
    const track = document.querySelector('.brands-row');
    if (!track) return;

    const originalItems = Array.from(track.children);
    if (originalItems.length === 0) return;

    function getFirstSetWidth() {
        let width = 0;
        const gap = parseFloat(getComputedStyle(track).gap) || 0;

        originalItems.forEach((item, index) => {
            width += item.getBoundingClientRect().width;
            if (index < originalItems.length - 1) width += gap;
        });

        return width;
    }

    const firstSetWidth = getFirstSetWidth();
    const viewportWidth = window.innerWidth;
    const copiesNeeded = Math.ceil((viewportWidth * 2) / firstSetWidth);

    for (let i = 0; i < copiesNeeded; i++) {
        originalItems.forEach(item => {
            track.appendChild(item.cloneNode(true));
        });
    }

    let position = -firstSetWidth;
    let animationId;
    const speed = 0.8;

    function animate() {
        position += speed;

        if (position >= 0) {
            position = -firstSetWidth;
        }

        track.style.transform = `translateX(${position}px)`;
        animationId = requestAnimationFrame(animate);
    }

    if (document.readyState === 'complete') {
        animate();
    } else {
        window.addEventListener('load', animate);
    }

    if (track.parentElement) {
        track.parentElement.addEventListener('mouseenter', () => cancelAnimationFrame(animationId));
        track.parentElement.addEventListener('mouseleave', animate);
    }
})();

/* ============ FACTORY IMAGES MARQUEE ============ */
(function () {
    const track = document.querySelector('.factory-images');
    if (!track) return;

    const originalItems = Array.from(track.children);
    if (originalItems.length === 0) return;

    function getFirstSetWidth() {
        let width = 0;
        const gap = parseFloat(getComputedStyle(track).gap) || 14;

        originalItems.forEach((item, index) => {
            width += item.getBoundingClientRect().width;
            if (index < originalItems.length - 1) width += gap;
        });

        return width;
    }

    const firstSetWidth = getFirstSetWidth();
    const viewportWidth = window.innerWidth;
    const copiesNeeded = Math.max(2, Math.ceil((viewportWidth * 2.5) / firstSetWidth));

    for (let i = 0; i < copiesNeeded; i++) {
        originalItems.forEach(item => {
            track.appendChild(item.cloneNode(true));
        });
    }

    let position = -firstSetWidth;
    let animationId;
    const speed = 0.8;

    function animate() {
        position += speed;

        if (position >= 0) {
            position = -firstSetWidth;
        }

        track.style.transform = `translateX(${position}px)`;
        animationId = requestAnimationFrame(animate);
    }

    if (document.readyState === 'complete') {
        animate();
    } else {
        window.addEventListener('load', animate);
    }

    track.addEventListener('mouseenter', () => cancelAnimationFrame(animationId));
    track.addEventListener('mouseleave', animate);
})();

/* ============ SCROLL REVEAL ANIMATIONS ============ */
document.addEventListener('DOMContentLoaded', function () {
    if (typeof gsap === 'undefined') return;

    // Register ScrollTrigger plugin (load it in HTML head first)
    if (typeof ScrollTrigger === 'undefined') {
        console.warn('ScrollTrigger not loaded. Add: <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>');
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    // Default reveal settings
    const defaults = {
        y: 60,
        opacity: 0,
        duration: 0.9,
        ease: 'power3.out',
        stagger: 0.12
    };

    // --- CAPABILITY CARDS ---
    gsap.from('.capability-card', {
        ...defaults,
        scrollTrigger: {
            trigger: '.capabilities-grid',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- SWATCH ITEMS ---
    gsap.from('.swatch-item', {
        ...defaults,
        y: 40,
        duration: 0.7,
        stagger: 0.08,
        scrollTrigger: {
            trigger: '.swatch-strip',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- BRAND LOGOS ---
    gsap.from('.brands-row img', {
        ...defaults,
        y: 30,
        scale: 0.9,
        duration: 0.6,
        stagger: 0.06,
        scrollTrigger: {
            trigger: '.brands',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- SOURCING CARDS ---
    gsap.from('.sourcing-card', {
        ...defaults,
        scrollTrigger: {
            trigger: '.sourcing-grid',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- PLATFORM FEATURES (left column) ---
    gsap.from('.platform-col:first-child .platform-feature', {
        ...defaults,
        x: -50,
        scrollTrigger: {
            trigger: '.platform-grid',
            start: 'top 80%',
            toggleActions: 'play none none none'
        }
    });

    // --- PLATFORM FEATURES (right column) ---
    gsap.from('.platform-col:last-child .platform-feature', {
        ...defaults,
        x: 50,
        scrollTrigger: {
            trigger: '.platform-grid',
            start: 'top 80%',
            toggleActions: 'play none none none'
        }
    });

    // --- PLATFORM MOCKUP IMAGE ---
    gsap.from('.platform-mockup', {
        scale: 0.85,
        opacity: 0,
        duration: 1.1,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: '.platform-grid',
            start: 'top 80%',
            toggleActions: 'play none none none'
        }
    });

    // --- STEP CARDS ---
    gsap.from('.step-card', {
        ...defaults,
        y: 80,
        duration: 1,
        stagger: 0.15,
        scrollTrigger: {
            trigger: '.steps-grid',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- SAMPLING IMAGES ---
    gsap.from('.sampling-images img', {
        ...defaults,
        y: 50,
        scale: 0.95,
        duration: 0.8,
        stagger: 0.1,
        scrollTrigger: {
            trigger: '.sampling-images',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- FACTORY ILLUSTRATION ---
    gsap.from('.factory-illustration', {
        x: 80,
        opacity: 0,
        duration: 1,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: '.factory-grid',
            start: 'top 80%',
            toggleActions: 'play none none none'
        }
    });

    // --- FACTORY CONTENT (text) ---
    gsap.from('.factory-content > *', {
        y: 40,
        opacity: 0,
        duration: 0.8,
        stagger: 0.1,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: '.factory-grid',
            start: 'top 80%',
            toggleActions: 'play none none none'
        }
    });

    // --- PRESS LOGOS ---
    gsap.from('.press-logos img', {
        ...defaults,
        y: 30,
        scale: 0.8,
        duration: 0.6,
        stagger: 0.08,
        scrollTrigger: {
            trigger: '.press',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- TESTIMONIAL CARDS ---
    gsap.from('.testimonial-card', {
        ...defaults,
        y: 70,
        scale: 0.95,
        duration: 0.9,
        stagger: 0.15,
        scrollTrigger: {
            trigger: '.testimonials-grid',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- FAQ ITEMS ---
    gsap.from('.faq-item', {
        ...defaults,
        y: 40,
        duration: 0.7,
        stagger: 0.08,
        scrollTrigger: {
            trigger: '.faq-list',
            start: 'top 85%',
            toggleActions: 'play none none none'
        }
    });

    // --- SECTION HEADINGS (fade in from bottom) ---
    gsap.utils.toArray('.ps-h2, .ps-lead').forEach(el => {
        gsap.from(el, {
            y: 50,
            opacity: 0,
            duration: 0.9,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 90%',
                toggleActions: 'play none none none'
            }
        });
    });

    // --- HERO STATS (staggered entrance on page load) ---
    gsap.from('.hero-stat', {
        y: 40,
        opacity: 0,
        duration: 0.8,
        stagger: 0.15,
        delay: 0.5,
        ease: 'power3.out'
    });
});


/* ============ FAQ ACCORDION (STANDALONE) ============ */
(function () {
    function initFAQ() {
        const faqItems = document.querySelectorAll('.faq-item');
        if (!faqItems.length) return;

        faqItems.forEach(item => {
            const question = item.querySelector('.faq-q');
            const answer = item.querySelector('.faq-a');

            if (!question || !answer) return;

            // Set initial height based on whether 'open' class exists
            if (item.classList.contains('open')) {
                answer.style.maxHeight = answer.scrollHeight + 'px';
                answer.style.opacity = '1';
                answer.style.overflow = 'hidden';
                answer.style.transition = 'max-height 0.4s ease, opacity 0.4s ease';
            } else {
                answer.style.maxHeight = '0px';
                answer.style.opacity = '0';
                answer.style.overflow = 'hidden';
                answer.style.transition = 'max-height 0.4s ease, opacity 0.4s ease';
            }

            question.addEventListener('click', function () {
                const isCurrentlyOpen = item.classList.contains('open');

                // Close all other items first (accordion style)
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('open');
                        const otherAnswer = otherItem.querySelector('.faq-a');
                        if (otherAnswer) {
                            otherAnswer.style.maxHeight = '0px';
                            otherAnswer.style.opacity = '0';
                        }
                    }
                });

                // Toggle current item
                if (isCurrentlyOpen) {
                    item.classList.remove('open');
                    answer.style.maxHeight = '0px';
                    answer.style.opacity = '0';
                } else {
                    item.classList.add('open');
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                    answer.style.opacity = '1';
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFAQ);
    } else {
        initFAQ();
    }
})();



// paralex pakistan

        const container = document.querySelector('.image-col');
        const card = document.getElementById('parallax-map');
        const img = card.querySelector('img');

        if (container && card) {
            container.addEventListener('mousemove', (e) => {
                const rect = container.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = 'rotateY(' + (x * 10) + 'deg) rotateX(' + (-y * 10) + 'deg)';
                if (img) {
                    img.style.transform = 'translate(' + (x * 30) + 'px, ' + (y * 30) + 'px) scale(1.05)';
                }
            });
            container.addEventListener('mouseleave', () => {
                card.style.transform = 'rotateY(0deg) rotateX(0deg)';
                if (img) {
                    img.style.transform = 'translate(0px, 0px) scale(1)';
                }
            });
        }


        gsap.registerPlugin(ScrollTrigger);

// Set initial states
gsap.set([
  ".ps-eyebrow",
  ".ps-tl-heading",
  ".ps-tl-sub",
  ".ps-tl-arrow-row",
  ".ps-tl-cta"
], {
  opacity: 0,
  y: 40
});

gsap.set(".ps-tl-card", {
  opacity: 0,
  y: 70,
  scale: 0.96
});

gsap.set(".ps-tl-icon", {
  scale: 0,
  rotation: -90
});

// Master Timeline
const tl = gsap.timeline({
  scrollTrigger: {
    trigger: ".ps-timeline",
    start: "top 75%",
    toggleActions: "play none none reverse"
  }
});

// Heading
tl.to(".ps-eyebrow", {
  opacity: 1,
  y: 0,
  duration: 0.6,
  ease: "power2.out"
})

.to(".ps-tl-heading", {
  opacity: 1,
  y: 0,
  duration: 0.8,
  ease: "power3.out"
}, "-=0.3")

.to(".ps-tl-sub", {
  opacity: 1,
  y: 0,
  duration: 0.8,
  ease: "power2.out"
}, "-=0.45")

// First Row
.to(".ps-tl-row:first-child .ps-tl-card", {
  opacity: 1,
  y: 0,
  scale: 1,
  duration: 0.75,
  stagger: 0.18,
  ease: "back.out(1.4)"
})

// Icons
.to(".ps-tl-row:first-child .ps-tl-icon", {
  scale: 1,
  rotation: 0,
  duration: 0.5,
  stagger: 0.18,
  ease: "back.out(2)"
}, "-=0.9")

// Arrow
.to(".ps-tl-arrow-row", {
  opacity: 1,
  y: 0,
  duration: 0.7,
  ease: "power2.out"
}, "-=0.2")

.from(".ps-tl-arrow", {
  x: -40,
  opacity: 0,
  duration: 0.8,
  ease: "power2.out"
}, "-=0.4")

// Second Row
.to(".ps-tl-row:last-child .ps-tl-card", {
  opacity: 1,
  y: 0,
  scale: 1,
  duration: 0.75,
  stagger: 0.18,
  ease: "back.out(1.4)"
})

.to(".ps-tl-row:last-child .ps-tl-icon", {
  scale: 1,
  rotation: 0,
  duration: 0.5,
  stagger: 0.18,
  ease: "back.out(2)"
}, "-=0.9")

// CTA
.to(".ps-tl-cta", {
  opacity: 1,
  y: 0,
  duration: 0.8,
  ease: "power3.out"
}, "-=0.2");


// -------------------------
// Premium Hover Effects
// -------------------------

gsap.utils.toArray(".ps-tl-card").forEach((card) => {

  const icon = card.querySelector(".ps-tl-icon");

  card.addEventListener("mouseenter", () => {
    gsap.to(card, {
      y: -10,
      scale: 1.03,
      duration: 0.35,
      ease: "power2.out"
    });

    gsap.to(icon, {
      rotation: 10,
      scale: 1.12,
      duration: 0.35,
      ease: "power2.out"
    });
  });

  card.addEventListener("mouseleave", () => {
    gsap.to(card, {
      y: 0,
      scale: 1,
      duration: 0.35,
      ease: "power2.out"
    });

    gsap.to(icon, {
      rotation: 0,
      scale: 1,
      duration: 0.35,
      ease: "power2.out"
    });
  });

});
