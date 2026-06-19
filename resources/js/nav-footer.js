
/* ============ SMART HIDE/SHOW NAVBAR ============ */
(function() {
    const nav = document.getElementById('psNavbar');
    let lastScrollY = window.scrollY;
    let ticking = false;
    const scrollThreshold = 80; // px to scroll before hiding starts

    function updateNav() {
        const currentScrollY = window.scrollY;

        // Only hide after scrolling past threshold
        if (currentScrollY > scrollThreshold) {
            if (currentScrollY > lastScrollY) {
                // Scrolling DOWN → hide
                nav.classList.add('nav-hidden');
                nav.classList.remove('nav-visible');
            } else {
                // Scrolling UP → show
                nav.classList.remove('nav-hidden');
                nav.classList.add('nav-visible');
            }
        } else {
            // Near top — always show
            nav.classList.remove('nav-hidden');
            nav.classList.add('nav-visible');
        }

        // Update scrolled shadow state
        nav.classList.toggle('scrolled', currentScrollY > 30);

        lastScrollY = currentScrollY;
        ticking = false;
    }

    window.addEventListener('scroll', function() {
        if (!ticking) {
            window.requestAnimationFrame(updateNav);
            ticking = true;
        }
    }, {
        passive: true
    });

    // Initialize
    nav.classList.add('nav-visible');
})();

/* ============ MOBILE MENU & FAQ ============ */
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('psHamburger');
    const drawer = document.getElementById('psDrawer');
    const backdrop = document.getElementById('psBackdrop');
    const closeBtn = document.getElementById('psClose');

    hamburger.onclick = function() {
        drawer.classList.add('open');
        backdrop.classList.add('open');
    };
    closeBtn.onclick = function() {
        drawer.classList.remove('open');
        backdrop.classList.remove('open');
    };
    backdrop.onclick = function() {
        drawer.classList.remove('open');
        backdrop.classList.remove('open');
    };

    document.querySelectorAll('.faq-q').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove(
                'open'));
            if (!wasOpen) item.classList.add('open');
        });
    });
});

/* ============ GSAP BUTTON FLAIR ============ */
document.querySelectorAll(".button").forEach(button => {
    const flair = button.querySelector(".button__flair");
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