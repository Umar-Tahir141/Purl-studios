<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Purl Studios — Custom Garment Manufacturing</title>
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

    .d-none {
        display: none !important;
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

    /* ============ NAVBAR (reused) ============ */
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
        transition: all .3s ease;
    }

    nav.scrolled {
        box-shadow: 0 4px 32px rgba(0, 0, 0, .35);
    }

    .nav-logo {
        display: flex;
        align-items: center;
    }

    .nav-logo img {
        max-width: 84px;
        width: 100%;
        height: auto;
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

    /* mobile hamburger */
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

    .mob-drawer-head img {
        max-width: 80px;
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

    /* ============ HERO ============ */
    .hero {
        position: relative;
        min-height: 100vh;
        min-height: 100dvh;
        display: flex;
        align-items: end;
        justify-content: center;
        padding: 0;
        overflow: hidden;
    }

    .hero-video-wrap {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .hero-video-wrap video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        /* Darker, more visible overlay like the reference image */

    }

    .hero-inner {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 980px;
        /* Slightly wider */
        margin: 20px 0px 0px 0px;
        padding: 60px 0px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        background: linear-gradient(135deg,
                rgba(30, 15, 50, 0.75) 0%,
                rgba(50, 25, 80, 0.65) 40%,
                rgba(25, 10, 45, 0.70) 70%,
                rgba(15, 5, 35, 0.80) 100%);
        border-radius: 12px 12px 0px 0px;
    }

    .hero-inner h1 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 60px;
        line-height: 1.08;
        letter-spacing: -0.02em;
        color: #fff;
        margin-bottom: 24px;
        text-wrap: balance;
    }

    .hero-inner p {
        font-size: clamp(15px, 2vw, 20px);
        /* Larger, responsive */
        font-weight: 300;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        max-width: 640px;
        margin-bottom: 56px;
    }

    .hero-stats {
        display: flex;
        align-items: end;
        justify-content: center;
        gap: 0;
        width: 100%;
        max-width: 700px;
    }

    .hero-stat {
        padding: 0 32px;
        text-align: center;
        flex: 1;
    }

    .hero-stat-val {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(22px, 3vw, 32px);
        /* Larger numbers */
        font-weight: 600;
        color: #fff;
        line-height: 1.2;
    }

    .hero-stat-label {
        font-size: 11px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 8px;
        font-weight: 400;
    }

    .hero-stat-divider {
        width: 1px;
        height: 48px;
        /* Taller dividers */
        background: rgba(255, 255, 255, 0.2);
        flex-shrink: 0;
    }

    .hero-expand {
        position: absolute;
        right: 28px;
        bottom: 28px;
        z-index: 2;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(8px);
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .hero-expand:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .hero-expand svg {
        width: 16px;
        height: 16px;
        stroke: #fff;
        stroke-width: 2;
        fill: none;
    }

    /* ============ TICKER (kept) ============ */
    .ticker-wrap {
        height: 38px;
        overflow: hidden;
        border-top: 1px solid rgba(85, 2, 115, .1);
        background: var(--white);
        display: flex;
        align-items: center;
    }

    .ticker-track {
        display: flex;
        align-items: center;
        white-space: nowrap;
        animation: tick 30s linear infinite;
    }

    @keyframes tick {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-50%);
        }
    }

    .ti {
        font-size: 10px;
        font-weight: 500;
        letter-spacing: 2.2px;
        text-transform: uppercase;
        color: var(--text-mid);
        opacity: .5;
        padding: 0 24px;
        display: inline-flex;
        align-items: center;
        gap: 24px;
    }

    .ti::after {
        content: '✦';
        font-size: 7px;
        color: var(--purple);
        opacity: .6;
    }


    /* ============ CAPABILITIES ============ */
    .capabilities {
        padding: 110px 0 70px;
    }

    .capabilities-head {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: start;
        margin-bottom: 56px;
    }

    .capabilities-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 18px;
    }

    .capability-card {
        border-radius: 6px;
        overflow: hidden;
        background: var(--off-white);
        border: 1px solid var(--line);
    }

    .capability-card img {
        width: 100%;
        aspect-ratio: 1/1;
        object-fit: cover;
    }

    .capability-card-body {
        padding: 16px 14px 20px;
    }

    .capability-card-body h3 {
        font-family: 'Poppins', sans-serif;
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .capability-card-body p {
        font-size: 12.5px;
        line-height: 1.6;
        color: var(--text-mid);
    }

    .capabilities-cta {
        display: flex;
        justify-content: center;
        margin-top: 48px;
    }

    /* ============ SWATCH STRIP ============ */
    .swatch-strip {
        padding: 50px 0;
        overflow: hidden;
    }

    .swatch-track {
        display: flex;
        gap: 14px;
        padding: 0 40px;
        scrollbar-width: none;
    }

    .swatch-track::-webkit-scrollbar {
        display: none;
    }

    .swatch-item {
        flex: 0 0 auto;
        width: 180px;
        height: 180px;
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid var(--line);
    }

    .swatch-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* ============ BRANDS ============ */
    .brands {
        padding: 30px 0 90px;
        text-align: center;
        overflow-x: hidden;
    }

    .brands-row {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-bottom: 26px;
        scrollbar-width: none;
    }

    .brands-row img {
        height: 65px;
        width: auto;
        object-fit: contain;
    }

    .brands-caption {
        font-size: 12px;
        color: var(--text-soft);
        letter-spacing: .04em;
    }

    .brands-caption strong {
        color: var(--ink);
        font-weight: 600;
    }

    /* ============ PURPLE BAND: SOURCING ============ */
    .sourcing-band {
        background: var(--purple);
        padding: 100px 0;
        text-align: center;
    }

    .sourcing-band h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 55px;
        line-height: 1.25;
        color: #fff;
        margin-bottom: 14px;
    }

    .sourcing-band>.ps-container>p {
        color: rgba(233, 226, 177, .65);
        font-size: 13px;
        letter-spacing: .05em;
        margin-bottom: 34px;
    }

    .sourcing-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-top: 56px;
        text-align: left;
    }

    .sourcing-card {
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(233, 226, 177, .18);
        border-radius: 8px;
        padding: 30px 26px;
        text-align: center;
    }

    .sourcing-card svg {
        width: 32px;
        height: 32px;
        margin-bottom: 20px;
    }

    .sourcing-card h3 {
        font-family: 'Poppins', sans-serif;
        font-size: 22px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 20px;
    }

    .sourcing-card p {
        font-size: 16px;
        line-height: 1.7;
        color: rgba(255, 255, 255, .6);
    }

    /* ============ PLATFORM ============ */
    .platform {
        padding: 110px 0;
        text-align: center;
    }

    .platform>.ps-container>p {
        max-width: 680px;
        margin: 18px auto 36px;
    }

    .platform-grid {
        display: grid;
        grid-template-columns: 1fr 1.1fr 1fr;
        gap: 50px;
        align-items: center;
        margin-top: 64px;
        text-align: left;
    }

    .platform-col {
        display: flex;
        flex-direction: column;
        gap: 50px;
    }

    .platform-feature h4 {
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--ink);
    }

    .platform-feature p {
        font-size: 16px;
        line-height: 1.7;
        color: var(--text-mid);
    }

    .platform-mockup {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--line);
        box-shadow: 0 30px 60px -20px rgba(85, 2, 115, .25);
    }

    .platform-mockup img {
        width: 100%;
    }

    /* ============ STEPS ============ */
    .steps {
        padding: 100px 0;
        text-align: center;
        background: var(--off-white);
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin: 56px 0 44px;
    }

    .step-card {
        background: var(--purple);
        border-radius: 8px;
        padding: 34px 26px;
        text-align: left;
        color: #fff;
    }

    .step-num {
        font-family: 'Poppins', sans-serif;
        font-size: 50px;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 18px;
    }

    .step-card h3 {
        font-family: 'Poppins', sans-serif;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: .04em;
        margin-bottom: 10px;
    }

    .step-card p {
        font-size: 14.5px;
        line-height: 1.7;
        color: rgba(255, 255, 255, .65);
    }

    /* ============ SAMPLING ============ */
    .sampling {
        padding: 110px 0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 70px;
        align-items: center;
    }

    .sampling-text h2 {
        margin-bottom: 18px;
    }

    .sampling-text p {
        margin-bottom: 22px;
    }

    .sampling-list li {
        position: relative;
        padding-left: 22px;
        font-size: 15.5px;
        color: var(--text-mid);
        line-height: 1.5;
    }

    .sampling-list li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 10px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--purple);
    }

    .sampling-images {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .sampling-images img {
        width: 100%;
        aspect-ratio: 1/1;
        object-fit: cover;
        border-radius: 8px;
    }

    /* ============ YOUTUBE VIDEO ============ */
    .youtube-video {
        padding: 60px 0;
        text-align: center;
    }

    .video-wrapper {
        max-width: 800px;
        margin: 0 auto;
    }

    .video-wrapper iframe {
        width: 100%;
        height: 450px;
    }

    /* ============ FACTORY NETWORK BAND ============ */
    .factory-band {
        background: var(--purple);
        /* Bright blue like reference — adjust to your var(--purple) if different */
        padding: 80px 0 0;
        position: relative;
        overflow: hidden;
    }

    .factory-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
        margin: 0 auto;
    }

    /* Left Content */
    .factory-content {
        text-align: left;
    }

    .factory-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 5vw, 56px);
        line-height: 1.15;
        color: #fff;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
    }

    .factory-band .factory-sub {
        color: rgba(255, 255, 255, 0.75);
        font-size: 15px;
        line-height: 1.7;
        max-width: 480px;
        margin-bottom: 32px;
    }

    /* Right Illustration */
    .factory-illustration {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .factory-illustration img {
        width: 100%;
        max-width: 480px;
        height: auto;
        border-radius: 20px;
        object-fit: cover;
    }

    /* Bottom Image Carousel */
    .factory-images-wrap {
        overflow: hidden;
        margin-top: 60px;
        padding-bottom: 40px;
    }

    .factory-images {
        display: flex;
        gap: 14px;
        width: max-content;
        will-change: transform;
    }

    .factory-images img {
        flex-shrink: 0;
        width: 280px;
        height: 370px;
        object-fit: cover;
        border-radius: 16px;
        display: block;
    }

    /* ============ PRESS ============ */
    .press {
        padding: 90px 0;
        text-align: center;
    }

    .press h3 {
        font-family: 'Poppins', sans-serif;
        font-size: 24px;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--text-soft);
        margin-bottom: 36px;
    }

    .press-logos {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 60px;
    }

    .press-logos img {
        height: 130px;
        width: auto;
        object-fit: contain;
        opacity: .75;
    }

    /* ============ TESTIMONIALS ============ */
    .testimonials {
        padding: 30px 0 100px;
    }

    .testimonials h2 {
        text-align: center;
        margin-bottom: 44px;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .testimonial-card {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        aspect-ratio: 4/5;
    }

    .testimonial-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .testimonial-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(0deg, rgba(26, 10, 34, .78) 0%, rgba(26, 10, 34, 0) 45%);
        display: flex;
        align-items: flex-end;
        padding: 22px;
    }

    .testimonial-overlay span {
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        font-weight: 600;
        color: #fff;
    }

    .testimonial-play {
        display: none !important;
        position: absolute;
        top: 18px;
        right: 18px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .85);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .testimonial-play svg {
        width: 11px;
        height: 11px;
        fill: var(--purple);
    }

    /* ============ FAQ ============ */
    .faq {
        padding: 40px 0 110px;
    }

    .faq-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 36px;
        gap: 30px;
        flex-wrap: wrap;
    }

    .faq-search {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid var(--line);
        border-radius: 100px;
        padding: 10px 18px;
        min-width: 240px;
    }

    .faq-search input {
        border: none;
        outline: none;
        font-size: 13px;
        flex: 1;
        font-family: 'Inter', sans-serif;
    }

    .faq-search svg {
        width: 14px;
        height: 14px;
        stroke: var(--text-soft);
        fill: none;
        stroke-width: 2;
    }

    .faq-item {
        border-bottom: 1px solid var(--line);
    }

    .faq-q {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: none;
        border: none;
        padding: 22px 4px;
        text-align: left;
        font-family: 'Poppins', sans-serif;
        font-size: 15.5px;
        font-weight: 500;
        color: var(--ink);
        cursor: pointer;
    }

    .faq-q svg {
        width: 13px;
        height: 13px;
        stroke: var(--purple);
        stroke-width: 2;
        fill: none;
        transition: transform .25s;
        flex-shrink: 0;
    }

    .faq-item.open .faq-q svg {
        transform: rotate(180deg);
    }

    .faq-a {
        max-height: 0;
        overflow: hidden;
        transition: max-height .3s ease;
    }

    .faq-item.open .faq-a {
        max-height: 200px;
    }

    .faq-a p {
        padding: 0 4px 24px;
        font-size: 13.5px;
        line-height: 1.8;
        color: var(--text-mid);
        max-width: 760px;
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
        border: 1px solid rgba(233, 226, 177, .25);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .footer-social svg {
        width: 14px;
        height: 14px;
        stroke: var(--cream);
        fill: none;
        stroke-width: 1.6;
    }

    .footer-bottom {
        text-align: center;
        padding-bottom: 40px;
    }

    .footer-bottom img {
        width: 150px;
        height: auto;
        margin: auto;
    }

    .footer-bottom span {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 30px;
        letter-spacing: -.01em;
        color: rgba(255, 255, 255, .92);
    }

    /* ============ RESPONSIVE ============ */

    /* Mobile adjustments */
    @media (max-width: 768px) {
        .hero {
            /* Remove any potential gap from fixed header */
            margin-top: -70px;
            padding-top: env(safe-area-inset-top, 0);
        }

        .hero-inner {
            padding: 30px;
            /* Ensure content is centered even on short screens */
            justify-content: center;
            border-radius: 20px 20px 0px 0px;
        }

        .hero-inner h1 {
            font-size: clamp(32px, 10vw, 48px);
            line-height: 1.1;
            margin-bottom: 16px;
        }

        .hero-inner p {
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 40px;
            max-width: 100%;
        }

        .swatch-item {
            width: 96px;
            height: 96px;
        }


        .hero-stat {
            padding: 0;
        }

        .hero-stat-divider {
            width: 48px;
            height: 1px;
        }

        .hero-stat-val {
            font-size: 24px;
        }

        .hero-stat-label {
            font-size: 10px;
            margin-top: 6px;
        }

        .hero-expand {
            right: 16px;
            bottom: 16px;
            width: 36px;
            height: 36px;
        }

        .step-card h3 {
            font-size: 22px;
        }
    }

    /* Very small screens */
    @media (max-width: 380px) {
        .hero-inner h1 {
            font-size: 28px;
        }

        .hero-inner p {
            font-size: 14px;
        }
    }

    @media (max-width: 900px) {
        .factory-grid {
            grid-template-columns: 1fr;
            gap: 40px;
            text-align: center;
        }

        .factory-content {
            order: 2;
            /* Text moves below */
        }

        .factory-illustration {
            order: 1;
            /* Image moves above */
        }

        .factory-band .factory-sub {
            margin-left: auto;
            margin-right: auto;
        }

        .factory-illustration img {
            max-width: 320px;
        }

        .factory-images img {
            width: 220px;
            height: 160px;
        }
    }

    @media(max-width:1024px) {
        .capabilities-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .capabilities-head {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .sourcing-grid {
            grid-template-columns: 1fr;
        }

        .platform-grid {
            grid-template-columns: 1fr;
        }

        .platform-col {
            flex-direction: row;
            flex-wrap: wrap;
            gap: 24px;
        }

        .steps-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .sampling {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .testimonials-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .footer-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width:600px) {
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

        .hero {
            min-height: auto;
            padding-top: 120px;
            padding-bottom: 0px;
        }

        .hero-inner h1 {
            font-size: 30px;
        }

        .hero-inner p {
            font-size: 14px;
            margin-bottom: 34px;
        }

        .hero-stats {
            flex-wrap: wrap;
            gap: 18px 0;
        }

        .hero-stat {
            padding: 0 16px;
        }

        .hero-stat-divider {
            display: none;
        }

        .hero-expand {
            display: none;
        }

        .capabilities {
            padding: 70px 0 50px;
        }

        .ps-h2 {
            font-size: 25px;
        }

        .ps-lead {
            font-size: 16px;
        }

        .capabilities-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .sourcing-band {
            padding: 70px 0;
        }

        .sourcing-band h2 {
            font-size: 24px;
            line-height: 1.8;
        }

        .sourcing-grid {
            margin-top: 36px;
        }

        .platform {
            padding: 70px 0;
        }

        .platform-col {
            flex-direction: column;
        }

        .steps {
            padding: 70px 0;
        }

        .steps-grid {
            grid-template-columns: 1fr;
            margin: 36px 0;
        }

        .sampling {
            padding: 70px 0;
            grid-template-columns: 1fr;
        }

        .factory-band {
            padding: 70px 0 50px;
        }

        .factory-ghost {
            font-size: 46px;
            margin-bottom: -10px;
        }

        .press {
            padding: 60px 0;
        }

        .press-logos {
            gap: 30px;
        }

        .testimonials {
            padding: 20px 0 70px;
        }

        .testimonials-grid {
            grid-template-columns: 1fr;
        }

        .faq {
            padding: 30px 0 70px;
        }

        .faq-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .footer-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .footer-bottom span {
            font-size: 24px;
        }
    }

    @media(prefers-reduced-motion:reduce) {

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

    <!-- ============ NAVBAR ============ -->
    <nav id="psNavbar">
        <a href="#" class="nav-logo">
            <img src={{ asset('images/purl-studios-final.png') }} alt="Purl Studios">
        </a>

        <ul class="nav-links">
            <li><a href="#" class="">How It Works</a></li>
            <li><a href="#capabilities">Capabilities</a></li>
            <li><a href="#faq">Pricing</a></li>
            <li><a href="#">For Factories</a></li>
        </ul>

        <div class="nav-right">
            <a href="#" class="button">
                <span class="button__flair"></span>
                <span class="button__label">Purl Studios</span>
            </a>
        </div>

        <div class="mob-hamburger" id="psHamburger" role="button" aria-label="Open menu">
            <span class="hb"></span><span class="hb"></span><span class="hb"></span>
        </div>
    </nav>

    <div class="mob-backdrop" id="psBackdrop"></div>
    <div class="mob-drawer" id="psDrawer">
        <div class="mob-drawer-head">
            <img src={{ asset('images/purl-studios-final.png') }} alt="Purl Studios">
            <div class="mob-drawer-close" id="psClose">
                <svg viewBox="0 0 16 16">
                    <path d="M3 3l10 10M13 3L3 13" stroke-linecap="round" />
                </svg>
            </div>
        </div>
        <ul class="mob-drawer-links">
            <li><a href="#">How It Works<svg viewBox="0 0 14 14">
                        <path d="M3 7h8M8 4l3 3-3 3" />
                    </svg></a></li>
            <li><a href="#capabilities">Capabilities<svg viewBox="0 0 14 14">
                        <path d="M3 7h8M8 4l3 3-3 3" />
                    </svg></a></li>
            <li><a href="#faq">Pricing<svg viewBox="0 0 14 14">
                        <path d="M3 7h8M8 4l3 3-3 3" />
                    </svg></a></li>
            <li><a href="#">For Factories<svg viewBox="0 0 14 14">
                        <path d="M3 7h8M8 4l3 3-3 3" />
                    </svg></a></li>
        </ul>
        <a href="#" class="mob-drawer-cta">Purl Studios</a>
    </div>

    <!-- ============ HERO ============ -->
    <section class="hero" id="hero">
        <div class="hero-video-wrap">
            <video autoplay muted loop playsinline poster="{{ asset('images/vid-poster.jpg') }}">
                <source src="{{ asset('images/hero-video-main.mp4') }}" type="video/mp4">
            </video>
        </div>
        <div class="hero-overlay"></div>

        <div class="hero-inner">
            <h1>Focus on Building the Fashion <br>Brand You Believe In.</h1>
            <p>Behind every successful brand is a reliable production process. We'll handle the suppliers, sampling,
                production coordination, and manufacturing complexity. You stay focused on creating products, growing
                your community, and building a brand that lasts.</p>

            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-val">50-100</div>
                    <div class="hero-stat-label">MOQ's</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-val">5-8 Weeks</div>
                    <div class="hero-stat-label">Lead Time</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-val">30+</div>
                    <div class="hero-stat-label">Vetted Factories</div>
                </div>
            </div>
        </div>

        <div class="hero-expand d-none">
            <svg viewBox="0 0 24 24">
                <path d="M9 3H3v6M15 3h6v6M9 21H3v-6M15 21h6v-6" />
            </svg>
        </div>
    </section>

    <div class="ticker-wrap">
        <div class="ticker-track">
            <span class="ti">Cut &amp; Sew</span><span class="ti">Woven Fabrics</span>
            <span class="ti">Jersey &amp; Fleece</span><span class="ti">Activewear</span>
            <span class="ti">Outerwear</span><span class="ti">Custom Embroidery</span>
            <span class="ti">Low MOQ</span><span class="ti">Screen Printing</span>
            <span class="ti">Tech Pack Support</span><span class="ti">Cut &amp; Sew</span>
            <span class="ti">Woven Fabrics</span><span class="ti">Jersey &amp; Fleece</span>
            <span class="ti">Activewear</span><span class="ti">Outerwear</span>
            <span class="ti">Custom Embroidery</span><span class="ti">Low MOQ</span>
            <span class="ti">Screen Printing</span><span class="ti">Tech Pack Support</span>
        </div>
    </div>

    <!-- ============ CAPABILITIES ============ -->
    <section class="capabilities" id="capabilities">
        <div class="ps-container">
            <div class="capabilities-head">
                <h2 class="ps-h2">More Than Manufacturing—A Full Customization Experience</h2>
                <p class="ps-lead">Whether you need a limited batch or bulk production, Purl Studios provides flexible
                    manufacturing solutions with complete design customization, ensuring every garment is crafted to
                    match your vision.</p>
            </div>

            <div class="capabilities-grid">
                <div class="capability-card">
                    <img src={{ asset('images/cutandsewing.webp') }} alt="Cut & Sew">
                    <div class="capability-card-body">
                        <h3>Precision Cut & Sew Production</h3>
                        <p>Our cut-and-sew process allows complete design flexibility, enabling you to create unique
                            apparel with custom fits, fabrics, colors, and finishing details that reflect your brand
                            identity.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/durableoutwear.webp') }} alt="Outerwear">
                    <div class="capability-card-body">
                        <h3>Durable Outerwear Solutions</h3>
                        <p>Designed to withstand daily wear while maintaining a premium look, our outerwear collection
                            offers versatile customization options for brands seeking quality and distinction.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/highperformance.jpg') }} alt="Activewear">
                    <div class="capability-card-body">
                        <h3>High-Performance Apparel</h3>
                        <p>Manufactured using advanced performance fabrics, our activewear delivers the perfect balance
                            of mobility, durability, and style for athletes and fitness enthusiasts alike.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/customcaps.avif') }} alt="Caps">
                    <div class="capability-card-body">
                        <h3>Custom Caps Manufacturing</h3>
                        <p>Create unique headwear tailored to your brand with a variety of styles, fabrics, colors,
                            embroidery, and branding options designed to make a lasting impression.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/premiumdenim.jpg') }} alt="Denim">
                    <div class="capability-card-body">
                        <h3>Premium Denim Solutions</h3>
                        <p>From raw and rigid denim to vintage-inspired faded and distressed finishes, we offer complete
                            customization for every aspect of your denim collection.</p>
                    </div>
                </div>
            </div>

            <div class="capabilities-cta">
                <a href="#" class="button button-dark">
                    <span class="button__flair"></span>
                    <span class="button__label">Explore Everything We Can Do</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============ SWATCH STRIP ============ -->
    <section class="swatch-strip">
        <div class="swatch-track">
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
        </div>
    </section>

    <!-- ============ BRANDS ============ -->
    <section class="brands">
        <div class="brands-row">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
        </div>
        <p class="brands-caption">Trusted by <strong>400+ Brands</strong></p>
    </section>

    <!-- ============ SOURCING BAND ============ -->
    <section class="sourcing-band" id="sourcing">
        <div class="ps-container">
            <h2>Bring Your Garment Ideas <br>to Life with Purl Studios</h2>
            <a href="#" class="button">
                <span class="button__flair"></span>
                <span class="button__label">Purl Studios</span>
            </a>

            <div class="sourcing-grid">
                <div class="sourcing-card">
                    <svg preserveAspectRatio="xMidYMid meet" data-bbox="-0.014 -0.003 438.67 256.457"
                        viewBox="-0.014 -0.003 438.67 256.457" xmlns="http://www.w3.org/2000/svg" data-type="color"
                        role="presentation" aria-hidden="true" aria-label="">
                        <g>
                            <path
                                d="M203.78.49C265.81-3.8 334.62 20 375.19 67.74L338.66 96.4c-29.79-22.91-63.27-43.48-101.9-46.33-97.36-7.18-173.18 56.05-186.87 151.61-2.38 16.58 2.61 40.46-23.22 41.93-31.57 1.79-27.6-31.56-24.91-52.87C14.68 88.4 100.82 7.61 203.78.49"
                                fill="#ffffff" data-color="1"></path>
                            <path
                                d="M378.94 72.45c3.66-.62 5.26 2.44 7.34 4.69 19.92 21.67 38.47 60.07 45.28 88.57 3.37 14.13 8.65 42.42 6.66 56.22-4.22 29.24-45.63 29.74-49.86-1.87-.81-6.05.64-12.59-.19-18.4-4.82-33.69-16.13-62.52-36.77-89.59l27.54-39.63Z"
                                fill="#ffffff" data-color="1"></path>
                            <path
                                d="M369.59 78.02 238.61 247.25c-26.24 25.7-62.54-7.62-40.05-36.34zM216.66 219.57c-10.91 2.96-7.96 20.78 3.01 19.79 13.87-1.25 9.38-23.15-3.01-19.79"
                                fill="#ffffff" data-color="1"></path>
                        </g>
                    </svg>
                    <h3>Faster Production</h3>
                    <p>We instantly direct open factory capacity to our network, so you get more production faster and
                        avoid long wait times.</p>
                </div>
                <div class="sourcing-card">
                    <svg preserveAspectRatio="xMidYMid meet" data-bbox="-0.001 -0.002 485.918 388.759"
                        viewBox="-0.001 -0.002 485.918 388.759" xmlns="http://www.w3.org/2000/svg" data-type="color"
                        role="presentation" aria-hidden="true" aria-label="">
                        <g>
                            <path
                                d="M192.62 108.43V48.82c0-12.74 20.73-25.23 30.83-29.75 56.52-25.32 172.81-25.32 229.54-.65 12.82 5.57 28.58 14.64 31.94 29.3 1.99 95.76.25 191.88.87 287.78-1.91 27.38-39.57 38.91-61.91 44.28-35.4 8.5-72.24 9.9-108.48 8.14-32.82-1.59-66.23-6.46-96.31-20.07-67.59 40.94-155.34 19.86-197.18-46.7-31.61-50.29-28.72-115.27 6.64-162.77 37.76-50.73 103.97-70.32 164.06-49.94Zm122.99-89.05c-26.66 1.24-73.17 7.57-95.32 22.59-9.27 6.29-13 11.64-2.86 19.83 22 17.76 78.52 24.11 106.46 25.13 34.36 1.25 107.6-3.15 135.38-24.21 10.36-7.85 9.46-13.15-.92-20.35-31.92-22.12-104.64-24.77-142.74-22.99m151.27 61.04c-4.44 2.16-8.7 4.64-13.24 6.63-56.8 24.96-172.75 25.09-229.54 0-4.22-1.86-8.38-4.12-12.27-6.61-.6.4-.67.63-.8 1.29-2.96 14.87 8.71 21 20.24 26.17 51.26 22.99 156.92 22.39 209.24 2.5 7.06-2.68 19.95-8.65 24.42-14.67.36-.49 1.95-3.07 1.95-3.26zM132.56 119.7c-74.7 5.46-126.81 79.58-110.82 152.13 19.93 90.45 129.83 129.16 201.81 69.81 95.15-78.46 32.96-230.99-90.99-221.94m334.32 1.76c-6.54 3.22-13 6.56-19.86 9.13-45.53 17.08-111.52 18.85-159.53 12.93-18.02-2.22-35.91-6.16-53.18-11.64 9.39 7.66 17.57 16.53 25.23 25.9 43.32 9.08 90.1 10.81 133.95 4.62 18.5-2.61 55.18-10.14 68.83-23.03 1.1-1.04 4.55-5.35 4.55-6.52v-11.4Zm0 41.04c-4.17 1.17-8.08 3.98-12.14 5.77-44.65 19.67-111.36 21.66-159.51 17.03-1.65-.16-20.54-3.31-20.53-2.27l7.26 19.77c36.17 4.98 73.36 5.51 109.59.65 18.63-2.5 61.89-10.84 73.38-26.29.36-.49 1.95-3.07 1.95-3.26zm0 40.39c-3.11 1.06-5.74 3.27-8.67 4.68-38.99 18.73-101.26 22.55-144.09 20.07-9.01-.52-18.07-1.81-27.04-2.6l1.3 19.54c42.53 4.49 86.44 4.67 128.35-4.88 13.07-2.98 38.05-10 46.91-20.19.83-.95 3.24-4.22 3.24-5.22zm0 41.05c-44.81 23.33-97.19 25.4-146.93 24.79l-33.52-2.64-2.98 18.28c37.14 5.36 76.72 5.55 113.95-.15 18.03-2.76 44.46-8.42 59.66-18.52 2.36-1.56 9.83-7.66 9.83-10.37v-11.4Zm0 41.04c-4.35 1.26-8.35 4.14-12.59 5.98-39.55 17.18-91.05 19.93-133.67 18.13-5.86-.25-11.73-.12-17.58-.66l-27.91-3.28c-.98 4.09-8.5 13.47-8.92 16.64-.19 1.46.22.77.98.97 7.01 1.78 16.88 2.97 24.19 3.84 44.31 5.26 122.25 4.07 161.81-17.82 3.05-1.69 13.67-8.92 13.67-12.39v-11.4h.02Zm0 40.39-16.95 8.13c-46.14 18.57-114.75 20.09-163.75 13.93-11.44-1.44-22.8-3.76-34-6.39l-14.62 13.95c17.93 6.84 37.26 10.54 56.36 12.7 42.88 4.87 123.06 3.36 160.78-19.01 2.6-1.54 12.18-8.37 12.18-11.27v-12.05Z"
                                fill="#ffffff" data-color="1"></path>
                            <path
                                d="m68.85 237.42 2.58-12.77.98-.65c2.17.32 9.14 1.1 10.47-.24.61-.62 3.45-12.14 4.37-14.52 14.57-37.62 61.25-52.29 96.29-34.02l.51 1.15-3.8 17.41c-7.27-3.82-12.84-7.68-21.26-9.03-26.82-4.3-51.26 12.76-54.95 39.65h69.05l-2.61 13.03h-68.4v13.68h65.8l-3.58 13.68h-59.61c2.66 35.74 47.1 52.32 74.27 30.94l1.3.66v18.89c-3.07 2.3-7.46 3.55-11.19 4.45-16.4 3.96-37.68 2.26-52.67-5.73-18.3-9.76-28.92-29.13-31.91-49.2H68.86l2.61-13.68h10.42v-13.68H68.86v-.02Z"
                                fill="#ffffff" data-color="1"></path>
                        </g>
                    </svg>
                    <h3>Better Pricing</h3>
                    <p>Quotes are benchmarked against 1,000+ similar orders and multiple supplier bids, so you know
                        you're getting fair market pricing.</p>
                </div>
                <div class="sourcing-card">
                    <svg preserveAspectRatio="xMidYMid meet" data-bbox="6.812 7.5 269.727 268.668"
                        viewBox="6.812 7.5 269.727 268.668" xmlns="http://www.w3.org/2000/svg" data-type="color"
                        role="presentation" aria-hidden="true" aria-label="">
                        <g>
                            <path
                                d="m177.8 203.9-2.4 31.3h20.4c.5 0 4.2 2.5 4.8 3.2 1.1 1.5 1.1 2.6 1.3 4.4.5 5.3.8 25.1-.2 29.5s-3.1 3.9-5.8 3.8l-111.1-.4c-1.9-.7-2.8-2.1-3.1-4.1-.9-5.4-.7-24 0-29.6s3.5-6.8 6-6.8h19.6c-.1-6.5-7.6-27.2 5.9-23.1 4.9 1.5 2.7 17.8 5.8 21.5h45.3l2.4-29.7H37.9C21 203.9 9 186 7.8 170.6c-3.1-41.9 2.3-87.6 0-129.8C8.3 23.9 20 9.7 37 7.5h207.7c19.7 1.9 29.7 15.9 30.9 34.9 2.7 43.7-1.3 91.4-1.1 135.3-1.6 12.4-16.6 26.3-29 26.3h-67.7ZM19.1 37.5v115.4l1.2 1.2h242.9l1.2-1.2V37.5c0-9.8-13.1-20.2-22.9-19.6h-198c-11.6-.4-22.8 7.9-24.4 19.6m1.3 127.2c-3.1 1-.6 12 .5 14.5 2.9 7.2 10.9 12.8 18.6 13.4h205.2c13.1-2 21.3-13.7 19.5-26.8l-.6-1-243.2-.2Zm72.8 81.6-1.2 1.2v16.8l1.2 1.2h97l1.2-1.2v-16.8l-1.2-1.2z"
                                fill="#ffffff" data-color="1"></path>
                            <path d="M124.5 174.2H159c2.7 2.5 2.7 6.3 0 8.8h-34.5c-2.7-2.5-2.7-6.3 0-8.8" fill="#ffffff"
                                data-color="1"></path>
                        </g>
                    </svg>
                    <h3>Everything In One Place</h3>
                    <p>Access a huge range of manufacturing capabilities through one platform, from cut &amp; sew basics
                        to denim, outerwear, caps, and more.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ PLATFORM ============ -->
    <section class="platform" id="platform">
        <div class="ps-container">
            <h2 class="ps-h2">From Design to Delivery — <br> Managed in One Place</h2>
            <p class="ps-lead">Experience a smarter way to manufacture apparel. From custom designs to large-scale
                production, Purl Studios provides the expertise, resources, and flexibility needed to turn concepts into
                high-quality garments.</p>
            <a href="#" class="button button-dark">
                <span class="button__flair"></span>
                <span class="button__label">Purl Studios</span>
            </a>

            <div class="platform-grid">
                <div class="platform-col">
                    <div class="platform-feature">
                        <h4>Unlimited Customization, Endless Possibilities</h4>
                        <p>From unique concepts to ready-to-customize options, Purl Studios gives you complete creative
                            control over every detail of your garment.</p>
                    </div>
                    <div class="platform-feature">
                        <h4>Stay Connected Throughout Production</h4>
                        <p>From initial concepts to final approvals, Purl Studios keeps every conversation, update, and
                            design change connected to your custom garments.</p>
                    </div>
                </div>

                <div class="platform-mockup">
                    <img src={{ asset('images/dummy-image.png') }} alt="Purl Studios platform preview">
                </div>

                <div class="platform-col">
                    <div class="platform-feature">
                        <h4>Smart Pricing at Your Fingertips</h4>
                        <p>Generate instant garment quotes with pricing comparisons based on designs, quantities,
                            materials, and production options—all in one seamless experience.</p>
                    </div>
                    <div class="platform-feature">
                        <h4>Real-Time Production Estimates</h4>
                        <p>Plan your garment production with confidence using instant pricing insights that help you
                            understand costs before placing your order.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ STEPS ============ -->
    <section class="steps" id="how-it-works">
        <div class="ps-container">
            <h2 class="ps-h2">From Idea to Finished Garment in 4 Easy Steps</h2>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-num">1.</div>
                    <h3>PROJECT ASSESSMENT</h3>
                    <p>Review your garment requirements with our team and get insights into production options, costs,
                        and expected timelines.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">2.</div>
                    <h3>CUSTOM TECH PACK CREATION</h3>
                    <p>Develop complete garment specifications with flexibility to customize every detail according to
                        your brand’s requirements.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">3.</div>
                    <h3>PRICING & ORDER CONFIRMATION</h3>
                    <p>Review your garment costs, finalize production details, and prepare your order for manufacturing.
                    </p>
                </div>
                <div class="step-card">
                    <div class="step-num">4.</div>
                    <h3>CREATE & DELIVER</h3>
                    <p>Follow your garment's journey from production to final delivery while ensuring every detail meets
                        your expectations.</p>
                </div>
            </div>

            <a href="#" class="button button-dark">
                <span class="button__flair"></span>
                <span class="button__label">How It Works</span>
            </a>
        </div>
    </section>

    <!-- ============ SAMPLING ============ -->
    <section class="sampling">
        <div class="ps-container sampling-text">
            <h2 class="ps-h2">Precision From First Sample to Final Product.</h2>
            <p class="ps-lead">Our quality management process ensures every garment meets your specifications and
                quality expectations. Review production updates, inspection details, and final checks before your order
                is shipped.</p>
            <ul class="sampling-list">
                <li>Complete quality tracking with documented checks, approvals, and production records</li>
                <li>Standardized manufacturing processes across our trusted production partners</li>
                <li>Reliable supplier network with ongoing quality and performance evaluation</li>
            </ul>
        </div>
        <div class="ps-container sampling-images">
            <img src={{ asset('images/dummy-image.png') }} alt="Sampling review">
            <img src={{ asset('images/dummy-image.png') }} alt="Sampling review">
            <img src={{ asset('images/dummy-image.png') }} alt="Sampling review">
            <img src={{ asset('images/dummy-image.png') }} alt="Sampling review">
        </div>
    </section>

    <!-- ============= Youtube video ============== -->
    <section class="youtube-video">
        <div class="ps-container">
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/VIDEO_ID" title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </section>

    <!-- ============ FACTORY NETWORK BAND ============ -->
    <section class="factory-band" id="factories">
        <div class="ps-container">
            <div class="factory-grid">
                <!-- Left: Text Content -->
                <div class="factory-content">
                    <h2 class="factory-title">Purl Studios<br>Network</h2>
                    <p class="factory-sub">With Purl Studios, you gain access to a network of skilled garment
                        manufacturers specializing in custom apparel production. Our production capabilities support a
                        wide range of designs, fabrics, and order requirements, giving you complete creative freedom and
                        a reliable manufacturing experience.</p>
                    <a href="#" class="button factory-btn">
                        <span class="button__flair"></span>
                        <span class="button__label">Discover Our Factory Network</span>
                    </a>
                </div>

                <!-- Right: Illustration -->
                <div class="factory-illustration">
                    <img src="{{ asset('images/dummy-image.png') }}" alt="Factory Network Illustration">
                </div>
            </div>
        </div>

        <!-- Bottom: Image Carousel -->
        <div class="factory-images-wrap">
            <div class="factory-images">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
            </div>
        </div>
    </section>

    <!-- ============ PRESS ============ -->
    <section class="press">
        <div class="ps-container">
            <h3>As Mentioned In</h3>
            <div class="press-logos">
                <img src={{ asset('images/dummy-image.png') }} alt="Forbes">
                <img src={{ asset('images/dummy-image.png') }} alt="Vogue">
                <img src={{ asset('images/dummy-image.png') }} alt="Faces">
                <img src={{ asset('images/dummy-image.png') }} alt="Press logo">
            </div>
        </div>
    </section>

    <!-- ============ TESTIMONIALS ============ -->
    <section class="testimonials" id="testimonials">
        <div class="ps-container">
            <h2 class="ps-h2">Testimonials</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <img src={{ asset('images/dummy-image.png') }} alt="Basketcase Gallery">
                    <div class="testimonial-play"><svg viewBox="0 0 12 12">
                            <path d="M2 1l9 5-9 5z" />
                        </svg></div>
                    <div class="testimonial-overlay"><span>Basketcase Gallery</span></div>
                </div>
                <div class="testimonial-card">
                    <img src={{ asset('images/dummy-image.png') }} alt="Jet Set">
                    <div class="testimonial-play"><svg viewBox="0 0 12 12">
                            <path d="M2 1l9 5-9 5z" />
                        </svg></div>
                    <div class="testimonial-overlay"><span>Jet Set</span></div>
                </div>
                <div class="testimonial-card">
                    <img src={{ asset('images/dummy-image.png') }} alt="Araris">
                    <div class="testimonial-play"><svg viewBox="0 0 12 12">
                            <path d="M2 1l9 5-9 5z" />
                        </svg></div>
                    <div class="testimonial-overlay"><span>Araris</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FAQ ============ -->
    <section class="faq" id="faq">
        <div class="ps-container">
            <div class="faq-head">
                <h2 class="ps-h2">Frequently Asked Questions</h2>
                <div class="faq-search">
                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M21 21l-4-4" />
                    </svg>
                    <!-- <input type="text" placeholder="Search our Best Practices"> -->
                </div>
            </div>

            <div class="faq-list">
                <div class="faq-item open">
                    <button class="faq-q">What is your Minimum Order Quantity (MOQ)?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>Purl Studios accepts orders starting from 50 units per style, with variations depending on
                            fabric type and complexity.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">Can I create my own clothes from scratch?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>Yes — Purl Studios lets you design garments from a blank canvas, choosing your own
                            fabrics, trims, and constructions, or start from a template and customize from there.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">What do I need to get started?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>A rough idea of your product is enough. Our team will help translate sketches, references, or
                            existing samples into a production-ready tech pack.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">How much does it cost?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>Creating an account and receiving quotes is free. You only pay once you confirm and enter
                            production with a supplier.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">What is the timeline for sampling and production?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>Sampling typically takes 1-2 weeks and full production runs between 5-8 weeks depending on
                            order size and complexity.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FOOTER ============ -->
    <footer class="site-footer">
        <div class="ps-container">
            <div class="footer-grid">
                <div class="footer-col footer-contact">
                    <h4>Contact</h4>
                    <p>Our team is available Mon - Fri 9am - 7pm<br>info@purlstudios.com</p>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#">About</a></li>
                        <li><a href="#">Lab Report</a></li>
                        <li><a href="#">Sustainability Report</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#">Legal Notice</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="#">Custom Clothes Gallery</a></li>
                        <li><a href="#">Merch for your Business</a></li>
                        <li><a href="#">Cut &amp; Sew Program</a></li>
                        <li><a href="#">Activewear Program</a></li>
                        <li><a href="#">Knitwear Program</a></li>
                        <li><a href="#">Manufacture T-shirts</a></li>
                        <li><a href="#">Manufacture Hoodies</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-social">
                <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="1" />
                    </svg></a>
                <a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24">
                        <rect x="3" y="9" width="4" height="12" />
                        <circle cx="5" cy="5" r="1.6" />
                        <path d="M11 9v12M11 13c0-2.5 2-4 4.5-4S20 10.5 20 13v8" />
                    </svg></a>
                <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24">
                        <path d="M16 4h-3a4 4 0 0 0-4 4v3H6v4h3v9h4v-9h3l1-4h-4V8a1 1 0 0 1 1-1h3z" />
                    </svg></a>
                <a href="#" aria-label="Pinterest"><svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M9.5 19c1-3 2-7 2-7m0 0c.5-2 4-2.5 5-.5s-.5 5.5-3 5.5-2.5-2-2.5-2" />
                    </svg></a>
            </div>

            <div class="footer-bottom">
                <img src="{{ asset('images/purl-studios-final.png') }}" alt="Purl Studios">
                <!-- <span>Purl Studios</span> -->
            </div>
        </div>
    </footer>

    <script>
    const psNav = document.getElementById('psNavbar');
    window.addEventListener('scroll', () => psNav.classList.toggle('scrolled', scrollY > 30), {
        passive: true
    });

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
    </script>

    <script>
    (function() {
        const track = document.querySelector('.swatch-track');
        if (!track) return;

        const originalItems = Array.from(track.children);
        if (originalItems.length === 0) return;

        // Clone items for seamless loop
        originalItems.forEach(item => {
            track.appendChild(item.cloneNode(true));
        });

        let position = 0;
        let animationId;
        const speed = 0.8;

        function getGap() {
            // Get gap from CSS or computed style
            const trackStyle = getComputedStyle(track);
            return parseFloat(trackStyle.gap) || parseFloat(trackStyle.columnGap) || 0;
        }

        function getFirstSetWidth() {
            const gap = getGap();
            let width = 0;

            originalItems.forEach((item, index) => {
                const style = getComputedStyle(item);
                const itemWidth = item.getBoundingClientRect().width; // More accurate than offsetWidth
                const marginLeft = parseFloat(style.marginLeft) || 0;
                const marginRight = parseFloat(style.marginRight) || 0;

                width += itemWidth + marginLeft + marginRight;

                // Add gap between items (but not after the last one)
                if (index < originalItems.length - 1) {
                    width += gap;
                }
            });

            return width;
        }

        function animate() {
            position -= speed;
            const firstSetWidth = getFirstSetWidth();

            // Reset when first full set is scrolled
            if (Math.abs(position) >= firstSetWidth) {
                position = 0;
            }

            track.style.transform = `translateX(${position}px)`;
            animationId = requestAnimationFrame(animate);
        }

        // Start after images load
        if (document.readyState === 'complete') {
            animate();
        } else {
            window.addEventListener('load', animate);
        }

        // Pause on hover
        track.parentElement.addEventListener('mouseenter', () => cancelAnimationFrame(animationId));
        track.parentElement.addEventListener('mouseleave', animate);

    })();
    </script>
    <script>
    (function() {
        const track = document.querySelector('.brands-row');
        if (!track) return;

        const originalItems = Array.from(track.children);
        if (originalItems.length === 0) return;

        // Calculate how many copies we need to fill 2x viewport
        function getFirstSetWidth() {
            let width = 0;
            const gap = parseFloat(getComputedStyle(track).gap) || 0;

            originalItems.forEach((item, index) => {
                width += item.getBoundingClientRect().width;
                if (index < originalItems.length - 1) width += gap;
            });

            return width;
        }

        // Clone enough copies to cover 2x viewport width
        const firstSetWidth = getFirstSetWidth();
        const viewportWidth = window.innerWidth;
        const copiesNeeded = Math.ceil((viewportWidth * 2) / firstSetWidth);

        for (let i = 0; i < copiesNeeded; i++) {
            originalItems.forEach(item => {
                track.appendChild(item.cloneNode(true));
            });
        }

        let position = -firstSetWidth; // Start offset so first set is already in view
        let animationId;
        const speed = 0.8;

        function animate() {
            position += speed;

            // Reset when we've scrolled one full original set to the right
            if (position >= 0) {
                position = -firstSetWidth;
            }

            track.style.transform = `translateX(${position}px)`;
            animationId = requestAnimationFrame(animate);
        }

        // Wait for images to load
        if (document.readyState === 'complete') {
            animate();
        } else {
            window.addEventListener('load', animate);
        }

        // Pause on hover
        track.parentElement.addEventListener('mouseenter', () => cancelAnimationFrame(animationId));
        track.parentElement.addEventListener('mouseleave', animate);

    })();
    </script>

    <script>
    (function() {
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

        // Clone enough to fill viewport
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

        // Pause on hover
        track.addEventListener('mouseenter', () => cancelAnimationFrame(animationId));
        track.addEventListener('mouseleave', animate);

    })();
    </script>

</body>

</html>