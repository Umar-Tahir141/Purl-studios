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

    /* ============ NAVBAR ============ */
    nav.nav-hidden {
        transform: translateX(-50%) translateY(-120%);
        opacity: 0;
        pointer-events: none;
    }

    nav.nav-visible {
        transform: translateX(-50%) translateY(0);
        opacity: 1;
        pointer-events: auto;
    }

    nav {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 300;
        width: calc(100% - 40px);
        max-width: 1180px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 36px;
        background: var(--purple);
        border-radius: 50px;
        border-bottom: 1px solid rgba(233, 226, 177, 0.12);
        transition: transform 0.45s cubic-bezier(0.4, 0, 0.2, 1),
            opacity 0.35s ease,
            box-shadow 0.3s ease,
            background 0.3s ease;
    }

    nav.scrolled {
        box-shadow: 0 4px 32px rgba(0, 0, 0, .35);
    }

    .nav-logo a {
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 19px;
        letter-spacing: -.01em;
        color: #fff;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .nav-links li a {
        position: relative;
        display: inline-block;
        font-size: 14px;
        font-weight: 400;
        letter-spacing: .25px;
        color: #fff;
        text-decoration: none;
        padding: 8px 16px;
        transition: color .22s;
        overflow: hidden;
    }

    .nav-links li a::after {
        content: '';
        position: absolute;
        bottom: 4px;
        left: 16px;
        right: 16px;
        height: 1.5px;
        background: var(--white);
        border-radius: 2px;
        transform: scaleX(0);
        transform-origin: left center;
        transition: transform .3s cubic-bezier(.4, 0, .2, 1);
    }

    .nav-links li a:hover {
        color: #faf9f6;
    }

    .nav-links li a:hover::after {
        transform: scaleX(1);
    }

    .nav-links li a.active {
        color: var(--white);
        font-weight: 500;
    }

    .nav-links li a.active::after {
        transform: scaleX(1);
    }

    .nav-right .button {
        color: #fff;
        background: transparent;
    }

    .mob-hamburger {
        display: none;
        cursor: pointer;
        width: 42px;
        height: 42px;
        border-radius: 9px;
        background: rgba(233, 226, 177, .08);
        border: 1px solid rgba(233, 226, 177, .18);
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .mob-hamburger .hb {
        display: block;
        height: 1.5px;
        background: var(--cream);
        border-radius: 2px;
        transition: .3s;
    }

    .mob-hamburger .hb:nth-child(1) {
        width: 18px;
    }

    .mob-hamburger .hb:nth-child(2) {
        width: 12px;
    }

    .mob-hamburger .hb:nth-child(3) {
        width: 18px;
    }

    .mob-backdrop {
        position: fixed;
        inset: 0;
        z-index: 490;
        background: rgba(0, 0, 0, .55);
        opacity: 0;
        pointer-events: none;
        transition: opacity .35s;
        display: none;
    }

    .mob-backdrop.open {
        opacity: 1;
        pointer-events: auto;
    }

    .mob-drawer {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        width: 78vw;
        max-width: 300px;
        z-index: 500;
        background: var(--charcoal);
        transform: translateX(100%);
        transition: transform .42s cubic-bezier(.4, 0, .2, 1);
        display: none;
        flex-direction: column;
        padding: 28px 0 40px;
        box-shadow: -8px 0 40px rgba(0, 0, 0, .45);
    }

    .mob-drawer.open {
        transform: translateX(0);
    }

    .mob-drawer-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 28px 28px;
        border-bottom: 1px solid rgba(233, 226, 177, .1);
        margin-bottom: 8px;
    }

    .mob-drawer-head a {
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 18px;
        color: var(--cream);
    }

    .mob-drawer-close {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: rgba(233, 226, 177, .08);
        border: 1px solid rgba(233, 226, 177, .15);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .mob-drawer-close svg {
        width: 16px;
        height: 16px;
        stroke: var(--cream);
        stroke-width: 2;
        fill: none;
    }

    .mob-drawer-links {
        padding: 0 20px;
        flex: 1;
    }

    .mob-drawer-links li {
        opacity: 0;
        transform: translateX(22px);
        transition: opacity .35s, transform .35s;
    }

    .mob-drawer.open .mob-drawer-links li:nth-child(1) {
        opacity: 1;
        transform: none;
        transition-delay: .12s;
    }

    .mob-drawer.open .mob-drawer-links li:nth-child(2) {
        opacity: 1;
        transform: none;
        transition-delay: .19s;
    }

    .mob-drawer.open .mob-drawer-links li:nth-child(3) {
        opacity: 1;
        transform: none;
        transition-delay: .26s;
    }

    .mob-drawer.open .mob-drawer-links li:nth-child(4) {
        opacity: 1;
        transform: none;
        transition-delay: .33s;
    }

    .mob-drawer-links a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 16px;
        color: #fff;
        text-decoration: none;
        padding: 16px 12px;
        border-bottom: 1px solid rgba(233, 226, 177, .07);
    }

    .mob-drawer-links a svg {
        width: 14px;
        height: 14px;
        stroke: rgba(233, 226, 177, .3);
        stroke-width: 2;
        fill: none;
    }

    .mob-drawer-cta {
        margin: 24px 20px 0;
        display: flex;
        background: #ffff;
        color: var(--purple);
        font-size: 13.5px;
        font-weight: 700;
        padding: 14px 24px;
        border-radius: 100px;
        text-decoration: none;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity .3s .38s;
    }

    .mob-drawer.open .mob-drawer-cta {
        opacity: 1;
    }

    /* ============ PAGE HEADER ============ */
    .hiw-header {
        padding: 170px 0 70px;
        text-align: center;
    }

    .hiw-header .ps-eyebrow {
        display: flex;
        justify-content: center;
    }

    .hiw-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: clamp(32px, 5vw, 54px);
        line-height: 1.16;
        letter-spacing: -0.01em;
        color: var(--ink);
        max-width: 760px;
        margin: 0 auto 20px;
    }

    .hiw-sub {
        max-width: 600px;
        margin: 0 auto;
    }

    /* ============ STEPS ============ */
    .hiw-steps {
        padding: 30px 0 40px;
    }

    .hiw-step {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 70px;
        align-items: center;
        padding: 70px 0;
        border-bottom: 1px solid var(--line);
    }

    .hiw-step:last-child {
        border-bottom: none;
    }

    .hiw-step.reverse .hiw-step-content {
        order: 2;
    }

    .hiw-step.reverse .hiw-step-visual {
        order: 1;
    }

    .hiw-step-num {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--purple);
        background: rgba(85, 2, 115, .07);
        border: 1px solid rgba(85, 2, 115, .15);
        padding: 7px 16px;
        border-radius: 100px;
        margin-bottom: 22px;
    }

    .hiw-step-content h3 {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: clamp(23px, 2.6vw, 30px);
        line-height: 1.28;
        color: var(--ink);
        margin-bottom: 16px;
        max-width: 440px;
    }

    .hiw-step-content p {
        font-size: 16px;
        line-height: 1.8;
        color: var(--text-mid);
        max-width: 440px;
    }

    .hiw-step-visual {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid var(--line);
        background: var(--off-white);
        box-shadow: 0 30px 60px -28px rgba(85, 2, 115, .28);
    }

    .hiw-step-visual img {
        width: 100%;
        aspect-ratio: 6 / 5;
        object-fit: cover;
    }

    .hiw-step {
        opacity: 0;
        transform: translateY(26px);
        transition: opacity .6s ease, transform .6s ease;
    }

    .hiw-step.in-view {
        opacity: 1;
        transform: none;
    }

    /* ============ VIDEO ============ */
    .hiw-video {
        padding: 90px 0;
        text-align: center;
        background: var(--off-white);
    }

    .hiw-video .ps-lead {
        max-width: 560px;
        margin: 14px auto 40px;
    }

    .hiw-video-frame {
        max-width: 800px;
        margin: 0 auto;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid var(--line);
        box-shadow: 0 30px 60px -28px rgba(85, 2, 115, .28);
    }

    .hiw-video-frame iframe {
        width: 100%;
        height: 450px;
        display: block;
        border: none;
    }

    /* ============ CTA ROW ============ */
    .hiw-ctas {
        padding: 100px 0 110px;
    }

    .hiw-cta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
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

    /* ============ FOOTER ============ */
    .site-footer {
        background: var(--purple);
        padding: 80px 0 0;
        color: #fff;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 1.3fr 1fr 1fr;
        gap: 50px;
        padding-bottom: 60px;
        border-bottom: 1px solid rgba(233, 226, 177, .15);
    }

    .footer-col h4 {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--white);
        margin-bottom: 20px;
    }

    .footer-col li {
        margin-bottom: 13px;
    }

    .footer-col a {
        font-size: 13.5px;
        color: rgba(255, 255, 255, .65);
        text-decoration: none;
    }

    .footer-col a:hover {
        color: var(--cream);
    }

    .footer-contact p {
        font-size: 13.5px;
        color: rgba(255, 255, 255, .65);
        line-height: 1.8;
    }

    .footer-social {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        padding: 40px 0;
    }

    .footer-social a {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .footer-social svg {
        width: 14px;
        height: 14px;
        stroke: var(--white);
        fill: none;
        stroke-width: 1.6;
    }

    .footer-bottom {
        text-align: center;
        padding-bottom: 40px;
    }

    .footer-bottom span {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 30px;
        letter-spacing: -.01em;
        color: rgba(255, 255, 255, .92);
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 900px) {
        .hiw-step,
        .hiw-step.reverse {
            grid-template-columns: 1fr;
            gap: 28px;
            padding: 50px 0;
        }

        .hiw-step .hiw-step-visual,
        .hiw-step.reverse .hiw-step-visual {
            order: 1;
        }

        .hiw-step .hiw-step-content,
        .hiw-step.reverse .hiw-step-content {
            order: 2;
        }

        .hiw-step-content h3,
        .hiw-step-content p {
            max-width: 100%;
        }

        .hiw-cta-grid {
            grid-template-columns: 1fr;
            gap: 44px;
        }

        .hiw-cta-card p {
            max-width: 100%;
        }
    }

    @media (max-width: 600px) {
        .ps-container {
            padding: 0 22px;
        }

        nav {
            padding: 10px 20px;
            justify-content: center;
            position: relative;
        }

        .nav-links {
            display: none;
        }

        .nav-right {
            display: none;
        }

        .mob-hamburger {
            display: flex;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }

        .mob-backdrop,
        .mob-drawer {
            display: flex;
        }

        .ps-h2 {
            font-size: 25px;
        }

        .ps-lead {
            font-size: 16px;
        }

        .hiw-header {
            padding: 130px 0 50px;
        }

        .hiw-title {
            font-size: 30px;
        }

        .hiw-steps {
            padding: 10px 0 10px;
        }

        .hiw-video {
            padding: 60px 0;
        }

        .hiw-video-frame iframe {
            height: 220px;
        }

        .hiw-ctas {
            padding: 70px 0 80px;
        }

        .footer-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .footer-bottom span {
            font-size: 24px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        *,
        *::before,
        *::after {
            animation: none !important;
            transition-duration: .01ms !important;
        }

        .hiw-step {
            opacity: 1;
            transform: none;
        }
    }
    </style>
</head>

<body>

     <!-- ============ NAVBAR ============ -->
     @include('partials.navbar')

    <!-- ============ PAGE HEADER ============ -->
    <header class="hiw-header">
        <div class="ps-container">
            <p class="ps-eyebrow">How It Works</p>
            <h1 class="hiw-title">From First Sketch to Finished Garment</h1>
            <p class="ps-lead hiw-sub">A behind-the-scenes look at how we take your idea through sourcing, sampling,
                and production — so you always know exactly where your order stands.</p>
        </div>
    </header>

    <!-- ============ STEPS ============ -->
    <section class="hiw-steps" id="steps">
        <h2 class="sr-only">Our six-step manufacturing process</h2>
        <div class="ps-container">

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <span class="hiw-step-num">Step 01</span>
                    <h3>Check Feasibility</h3>
                    <p>Tell us about your product and we'll talk through suitable fabrics, capabilities, minimum
                        order quantities, and realistic pricing — so you know what's achievable before you commit to
                        anything.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="images/dummy-image.png" alt="Feasibility consultation preview">
                </div>
            </div>

            <div class="hiw-step reverse">
                <div class="hiw-step-content">
                    <span class="hiw-step-num">Step 02</span>
                    <h3>Build Your Tech Pack</h3>
                    <p>From construction notes to trims and finishing details, we help turn a rough idea or
                        reference photo into a complete, production-ready specification sheet.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="images/dummy-image.png" alt="Tech pack builder preview">
                </div>
            </div>

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <span class="hiw-step-num">Step 03</span>
                    <h3>File Check</h3>
                    <p>Before a single pattern is cut, our team reviews your tech pack line by line. If anything's
                        unclear or missing, we reach out directly so nothing gets lost in translation.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="images/dummy-image.png" alt="Tech pack file review preview">
                </div>
            </div>

            <div class="hiw-step reverse">
                <div class="hiw-step-content">
                    <span class="hiw-step-num">Step 04</span>
                    <h3>Match With a Supplier</h3>
                    <p>Once your spec is locked, we match your order with the best-suited factory in our network of
                        30+ vetted partners — based on your fabric, technique, and volume.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="images/dummy-image.png" alt="Supplier matching network preview">
                </div>
            </div>

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <span class="hiw-step-num">Step 05</span>
                    <h3>Pre-Production Sampling</h3>
                    <p>Before bulk production begins, we send a sample for your approval. Review the fit, fabric,
                        and finish, and request changes until everything matches your vision.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="images/dummy-image.png" alt="Pre-production sample preview">
                </div>
            </div>

            <div class="hiw-step reverse">
                <div class="hiw-step-content">
                    <span class="hiw-step-num">Step 06</span>
                    <h3>Production &amp; Tracking</h3>
                    <p>Once you sign off, your order moves into full production with complete visibility — track
                        cutting, sewing, printing, and quality checks at every stage.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="images/dummy-image.png" alt="Production tracking dashboard preview">
                </div>
            </div>

        </div>
    </section>

    <!-- ============ VIDEO ============ -->
    <section class="hiw-video">
        <div class="ps-container">
            <p class="ps-eyebrow" style="display:flex;justify-content:center;">See It In Action</p>
            <h2 class="ps-h2">Watch How Purl Studios Works</h2>
            <p class="ps-lead">A quick walkthrough of the platform — from your first product idea to a finished,
                shipped garment.</p>
            <div class="hiw-video-frame">
                <iframe src="https://www.youtube.com/embed/VIDEO_ID" title="How Purl Studios Works"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
            </div>
        </div>
    </section>

    <!-- ============ CTA ROW ============ -->
     @include('partials.cta-row')
    
    <!-- ============ FOOTER ============ -->
    <!-- ========= Php partials footer =========== -->
     @include('partials.footer')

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