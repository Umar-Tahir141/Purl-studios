<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>How It Works — Purl Studios</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
    *,
    *::before,
    *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --purple: #550273;
        --purple-deep: #3a0152;
        --purple-light: #844986;
        --cream: #E9E2B1;
        --cream-dark: #d4cc94;
        --charcoal: #1a0a22;
        --charcoal-mid: #2e1a3a;
        --white: #ffffff;
        --off-white: #faf9f6;
        --ink: #1d1320;
        --text-mid: #5a4a66;
        --text-soft: #7a6b85;
        --line: #ece6f2;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--white);
        color: var(--ink);
        overflow-x: hidden;
    }

    img {
        display: block;
        max-width: 100%;
    }

    ul {
        list-style: none;
    }

    a {
        color: inherit;
    }

    .ps-container {
        width: 100%;
        max-width: 90%;
        margin: 0 auto;
        padding: 0 40px;
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    .ps-eyebrow {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: var(--purple);
        margin-bottom: 14px;
    }

    .ps-h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 46px;
        line-height: 1.18;
        letter-spacing: -0.01em;
        color: var(--ink);
    }

    .ps-lead {
        font-size: 18.5px;
        line-height: 1.75;
        color: var(--text-mid);
    }

    /* ============ SHARED BUTTON (GSAP flair) ============ */
    .button {
        position: relative;
        overflow: hidden;
        padding: 16px 30px;
        border: 1.5px solid currentColor;
        border-radius: 100px;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .02em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        color: var(--purple);
        background: White;
    }

    .button.button-dark {
        color: var(--purple);
    }

    .button__label {
        position: relative;
        z-index: 2;
        transition: color .3s ease;
        white-space: nowrap;
    }

    .button__flair {
        position: absolute;
        width: 260px;
        height: 260px;
        background: var(--purple);
        border-radius: 50%;
        z-index: 1;
        left: 0;
        top: 0;
        transform: translate(-50%, -50%) scale(0);
        pointer-events: none;
    }

    .button:hover .button__label {
        color: White;
    }

    .button:hover {
        border-color: White;
    }

    .button:focus-visible {
        outline: 2px solid var(--purple);
        outline-offset: 3px;
    }

   
    /* ============ CTA ROW ============ */
    .hiw-ctas {
        padding: 100px 0 110px;
    }

    .hiw-cta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
    }

    .hiw-cta-card h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 30px;
        line-height: 1.25;
        color: var(--ink);
        margin-bottom: 14px;
    }

    .hiw-cta-card p {
        font-size: 15.5px;
        line-height: 1.75;
        color: var(--text-mid);
        margin-bottom: 28px;
        max-width: 400px;
    }


 

    @media (max-width: 900px) {
       

        .hiw-cta-grid {
            grid-template-columns: 1fr;
            gap: 44px;
        }

        .hiw-cta-card p {
            max-width: 100%;
        }
    }

    @media (max-width: 600px) {
        

        .ps-h2 {
            font-size: 25px;
        }

        .ps-lead {
            font-size: 16px;
        }


        .hiw-title {
            font-size: 30px;
        }

       

        .hiw-ctas {
            padding: 70px 0 80px;
        }

       
    }

    @media (prefers-reduced-motion: reduce) {

        *,
        *::before,
        *::after {
            animation: none !important;
            transition-duration: .01ms !important;
        }

    }
    </style>
</head>

<body>

   
    <!-- ============ CTA ROW ============ -->
    <section class="hiw-ctas">
        <div class="ps-container">
            <div class="hiw-cta-grid">
                <div class="hiw-cta-card">
                    <h2>Start Right Now</h2>
                    <p>Create your account and start exploring materials, pricing, and production options today.</p>
                    <a href="#" class="button button-dark">
                        <span class="button__flair"></span>
                        <span class="button__label">Start Your Project</span>
                    </a>
                </div>
                <div class="hiw-cta-card">
                    <h2>Ready to Build Without Manufacturing Complexity?</h2>
                    <p>Whether you're launching your first collection or scaling an established fashion brand, Purl Studios provides the manufacturing infrastructure behind your next stage of growth.</p>
                    <a href="index.html#capabilities" class="button">
                        <span class="button__flair"></span>
                        <span class="button__label">Talk to Our Team</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
    /* ============ SMART HIDE/SHOW NAVBAR ============ */
    (function() {
        const nav = document.getElementById('psNavbar');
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

        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(updateNav);
                ticking = true;
            }
        }, { passive: true });

        nav.classList.add('nav-visible');
    })();

    /* ============ MOBILE MENU ============ */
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

        /* Reveal each step on scroll */
        const steps = document.querySelectorAll('.hiw-step');
        if ('IntersectionObserver' in window && steps.length) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.18 });
            steps.forEach(step => io.observe(step));
        } else {
            steps.forEach(step => step.classList.add('in-view'));
        }
    });

    /* ============ GSAP BUTTON FLAIR ============ */
    document.querySelectorAll(".button").forEach(button => {
        const flair = button.querySelector(".button__flair");
        button.addEventListener("mousemove", (e) => {
            const rect = button.getBoundingClientRect();
            gsap.set(flair, { x: e.clientX - rect.left, y: e.clientY - rect.top });
        });
        button.addEventListener("mouseenter", () => {
            gsap.to(flair, { scale: 1, duration: 0.4, ease: "power2.out" });
        });
        button.addEventListener("mouseleave", () => {
            gsap.to(flair, { scale: 0, duration: 0.4, ease: "power2.out" });
        });
    });
    </script>

</body>

</html>