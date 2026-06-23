<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PurlStudios-Merchandise</title>
  <meta name="description" content="PurlStudios' in-house cut-and-sew operation. Atelier-grade garment production for premium brands." />
  <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet" />

  <style>
    *, *::before, *::after {
      margin: 0; padding: 0; box-sizing: border-box;
    }

    :root {
      --purple:       #550273;
      --purple-deep:  #3a0152;
      --purple-light: #844986;
      --cream:        #E9E2B1;
      --cream-dark:   #d4cc94;
      --charcoal:     #1a0a22;
      --charcoal-mid: #2e1a3a;
      --white:        #ffffff;
      --off-white:    #faf9f6;
      --ink:          #1d1320;
      --text-mid:     #5a4a66;
      --text-soft:    #7a6b85;
      --line:         #ece6f2;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--white);
      color: var(--ink);
      overflow-x: hidden;
    }

    img { display: block; max-width: 100%; }
    ul  { list-style: none; }
    a   { color: inherit; text-decoration: none; }

    h1,h2{
      font-family: 'Poppins', sans-serif !important;
    }

    .container {
      width: 90%;
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 40px;
    }

    .eyebrow {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .16em;
      text-transform: uppercase;
      color: #fff;
    }

    /* ── REVEAL ON SCROLL ── */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.65s ease, transform 0.65s ease;
    }
    .reveal.visible            { opacity: 1; transform: translateY(0); }
    .reveal.delay-1            { transition-delay: 0.1s; }
    .reveal.delay-2            { transition-delay: 0.2s; }
    .reveal.delay-3            { transition-delay: 0.3s; }
    .reveal.delay-4            { transition-delay: 0.4s; }

    /* ── NAVBAR ── */
    .navbar {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 100;
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid transparent;
      transition: border-color 0.3s, box-shadow 0.3s;
    }
    .navbar.scrolled {
      border-color: var(--line);
      box-shadow: 0 1px 16px rgba(85,2,115,0.07);
    }
    .navbar-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 76px;
    }
    .navbar-brand {
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      font-size: 20px;
      color: var(--purple);
      position: relative;
      z-index: 110;
    }
    .navbar-links {
      display: flex;
      align-items: center;
      gap: 36px;
    }
    .navbar-links a {
      font-size: 14px;
      font-weight: 500;
      color: var(--text-mid);
      transition: color 0.2s;
    }
    .navbar-links a:hover { color: var(--purple); }
    .btn-nav {
      background: var(--purple);
      color: var(--cream);
      border: none;
      padding: 10px 22px;
      font-size: 13px;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      letter-spacing: 0.03em;
      transition: background 0.2s;
    }
    .btn-nav:hover { background: var(--purple); }

    /* hamburger */
    .hamburger {
      display: none;
      flex-direction: column;
      justify-content: center;
      gap: 5px;
      cursor: pointer;
      background: none;
      border: none;
      padding: 6px;
      position: relative;
      z-index: 110;
    }
    .hamburger span {
      display: block;
      width: 24px; height: 2px;
      background: var(--ink);
      transition: transform 0.3s, opacity 0.3s;
      transform-origin: center;
    }
    .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .hamburger.open span:nth-child(2) { opacity: 0; }
    .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    /* mobile overlay */
    .mobile-menu {
      display: none;
      position: fixed;
      inset: 0;
      background: var(--white);
      z-index: 105;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 36px;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s;
    }
    .mobile-menu.open {
      display: flex;
      opacity: 1;
      pointer-events: all;
    }
    .mobile-menu a {
      font-family: 'Inter', sans-serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--ink);
      transition: color 0.2s;
    }
    .mobile-menu a:hover { color: var(--purple); }
    .btn-mobile {
      background: var(--purple);
      color: var(--cream);
      border: none;
      padding: 14px 40px;
      font-size: 14px;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      margin-top: 8px;
    }

    /* ── HERO ── */
    /* ════════════════════════
       1. PAGE HERO
    ════════════════════════ */
    .merch-hero {
        padding: 148px 0 70px;
        text-align: center;
    }
    .merch-hero .ps-eyebrow { text-align: center; }
    .merch-hero-title {
        font-family: 'Inter', sans-serif;
        font-weight: 700; font-size: 45px;
        letter-spacing: .02em; color: var(--ink);
        margin-bottom: 40px;
    }
    .merch-hero-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: start;
        text-align: left;
    }
    .merch-hero-split h1 {
        font-family: 'Inter', sans-serif;
        font-weight: 700; font-size: clamp(32px, 4.5vw, 54px);
        line-height: 1.1; letter-spacing: -0.02em; color: var(--ink);
    }
    .merch-hero-split h1 em {
        font-style: normal;
    }
    .merch-hero-split p {
        font-size: 15px; line-height: 1.8; color: var(--text-mid);
        padding-top: 8px;
    }

    .btn-primary {
      background: var(--cream);
      color: var(--charcoal);
      border: none;
      padding: 16px 36px;
      font-size: 12px;
      font-weight: 700;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      transition: background 0.2s;
    }
    .btn-primary:hover { background: var(--white); }
    .btn-ghost {
      background: transparent;
      color: var(--white);
      border: 1px solid rgba(255,255,255,0.25);
      padding: 16px 36px;
      font-size: 12px;
      font-weight: 500;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      transition: background 0.2s;
    }
    .btn-ghost:hover { background: rgba(255,255,255,0.1); }

    /* ── PHILOSOPHY ── */
    .philosophy {
      padding: 100px 0;
      background: var(--off-white);
    }
    .philosophy-grid {
      display: grid;
      grid-template-columns: 1fr 1.6fr;
      gap: 80px;
    }
    .philosophy h2 {
      font-family: 'Inter', sans-serif;
      font-size: clamp(26px, 3vw, 40px);
      font-weight: 700;
      color: var(--ink);
      margin-top: 16px;
      line-height: 1.18;
    }
    .philosophy .eyebrow { display: block; }
    .philosophy-body p {
      font-size: 19px;
      line-height: 1.78;
      color: var(--text-mid);
      font-weight: 300;
      margin-bottom: 20px;
    }
    .philosophy-body p.small {
      font-size: 15.5px;
      color: var(--text-soft);
    }
    .philosophy-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 32px;
      border-top: 1px solid var(--line);
      padding-top: 36px;
      margin-top: 36px;
    }
    .stat-num {
      font-family: 'Inter', sans-serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--purple);
      margin-bottom: 6px;
    }
    .stat-label {
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--text-mid);
    }

    /* ── PROCESS ── */
    .process { padding: 100px 0; background: var(--white); }
    .process-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
    }
    .process-img-wrap {
      position: relative;
      aspect-ratio: 4/5;
    }
    .process-img-wrap::before {
      content: '';
      position: absolute;
      inset: 0;
      transform: translate(16px, 16px);
      background: #844986;
    }
    .process-img-wrap img {
      position: relative;
      z-index: 1;
      width: 100%; height: 100%;
      object-fit: cover;
      filter: contrast(1.1) saturate(0.88);
    }
    .process-text .eyebrow { display: block; margin-bottom: 16px; }
    .process-text h2 {
      font-family: 'Inter', sans-serif;
      font-size: clamp(30px, 4vw, 50px);
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 44px;
      line-height: 1.1;
    }
    .step { display: flex; gap: 24px; margin-bottom: 36px; }
    .step-num {
      font-family: 'Inter', sans-serif;
      font-size: 17px;
      font-weight: 700;
      color: rgba(85,2,115,0.3);
      padding-top: 3px;
      flex-shrink: 0;
      transition: color 0.25s;
    }
    .step:hover .step-num { color: var(--purple); }
    .step h3 { font-size: 16px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
    .step p  { font-size: 14px; color: var(--text-soft); line-height: 1.7; }

    /* ── SERVICES ── */
    .services { padding: 100px 0; background: #550273; }
    .services-head {
      text-align: center;
      max-width: 640px;
      margin: 0 auto 60px;
    }
    .services-head .eyebrow { display: block; margin-bottom: 16px; }
    .services-head h2 {
      font-family: 'Inter', sans-serif;
      font-size: clamp(30px, 4vw, 50px);
      font-weight: 700;
      color: #fff;
      line-height: 1.1;
    }
    .services-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }
    .service-card {
      background: var(--white);
      padding: 36px 26px;
      transition: transform 0.3s;
    }
    .service-card:hover { transform: translateY(-8px); }
    .service-icon {
      width: 46px; height: 46px;
      background: rgba(85,2,115,0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 26px;
    }
    .service-icon-dot { width: 14px; height: 14px; background: var(--purple); }
    .service-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 12px; }
    .service-card p  { font-size: 13px; color: var(--text-mid); line-height: 1.7; }

    /* ── CAROUSEL ── */
    .carousel-section { padding: 100px 0; background: var(--off-white); overflow: hidden; }
    .carousel-header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      margin-bottom: 44px;
    }
    .carousel-header .eyebrow { display: block; margin-bottom: 14px; }
    .carousel-header h2 {
      font-family: 'Inter', sans-serif;
      font-size: clamp(26px, 3vw, 40px);
      font-weight: 700;
      color: var(--ink);
    }
    .carousel-controls { display: flex; gap: 10px; }
    .carousel-btn {
      width: 46px; height: 46px;
      border: 1px solid var(--line);
      background: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s, border-color 0.2s;
    }
    .carousel-btn:hover { background: var(--purple); border-color: var(--purple); }
    .carousel-btn:hover svg { stroke: white; }
    .carousel-btn svg {
      width: 18px; height: 18px;
      stroke: var(--ink);
      fill: none;
      stroke-width: 1.8;
      stroke-linecap: round;
      stroke-linejoin: round;
    }
    .carousel-track-wrap {
      overflow: hidden;
      cursor: grab;
      user-select: none;
    }
    .carousel-track-wrap:active { cursor: grabbing; }
    .carousel-track {
      display: flex;
      gap: 24px;
      transition: transform 0.45s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      will-change: transform;
    }
    .carousel-slide { flex: 0 0 calc(33.333% - 16px); min-width: 0; }
    .carousel-img {
      position: relative;
      aspect-ratio: 3/4;
      overflow: hidden;
      margin-bottom: 14px;
    }
    .carousel-img img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.65s ease;
    }
    .carousel-img:hover img { transform: scale(1.05); }
    .carousel-img::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(26,10,34,0.09);
      transition: opacity 0.4s;
      pointer-events: none;
    }
    .carousel-img:hover::after { opacity: 0; }
    .carousel-caption {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--text-mid);
    }

    /* ── CTA ── */
    .cta {
      padding: 100px 0;
      background: var(--charcoal);
      color: var(--white);
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .cta::before {
      content: '';
      position: absolute;
      top: 0; right: 0;
      width: 50%; height: 100%;
      background: var(--charcoal-mid);
      transform: skewX(-20deg);
      transform-origin: bottom;
      opacity: 0.5;
    }
    .cta-content { position: relative; z-index: 1; }
    .cta .eyebrow { color: var(--cream); display: block; margin-bottom: 24px; }
    .cta h2 {
      font-family: 'Inter', sans-serif;
      font-size: clamp(30px, 5vw, 62px);
      font-weight: 700;
      line-height: 1.08;
      max-width: 680px;
      margin: 0 auto 22px;
    }
    .cta p {
      font-size: 16px;
      color: rgba(255,255,255,0.62);
      font-weight: 300;
      max-width: 500px;
      margin: 0 auto 44px;
      line-height: 1.72;
    }
    .btn-cta {
      background: var(--purple);
      color: var(--white);
      border: none;
      padding: 18px 44px;
      font-size: 12px;
      font-weight: 700;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      transition: background 0.25s, color 0.25s;
    }
    .btn-cta:hover { background: var(--white); color: var(--purple); }

    /* ── FOOTER ── */
    footer {
      background: var(--charcoal);
      border-top: 1px solid rgba(255,255,255,0.07);
      padding: 80px 0 40px;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr 1fr 1fr;
      gap: 48px;
      margin-bottom: 60px;
    }
    .footer-brand {
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      font-size: 22px;
      color: var(--cream);
      display: block;
      margin-bottom: 18px;
    }
    .footer-tagline { font-size: 13px; color: var(--text-soft); line-height: 1.75; }
    .footer-col h4 {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--white);
      margin-bottom: 22px;
    }
    .footer-col ul { display: flex; flex-direction: column; gap: 12px; }
    .footer-col a  { font-size: 13px; color: var(--text-soft); transition: color 0.2s; }
    .footer-col a:hover { color: var(--cream); }
    .footer-col li { font-size: 13px; color: var(--text-soft); line-height: 1.65; }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.07);
      padding-top: 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }
    .footer-bottom p { font-size: 12px; color: var(--text-soft); }
    .footer-bottom-links { display: flex; gap: 22px; }
    .footer-bottom a { font-size: 12px; color: var(--text-soft); transition: color 0.2s; }
    .footer-bottom a:hover { color: var(--white); }

    /* ── RESPONSIVE ── */
    @media (max-width: 1024px) {
      .services-grid   { grid-template-columns: repeat(2, 1fr); }
      .philosophy-grid { grid-template-columns: 1fr; gap: 48px; }
      .process-grid    { grid-template-columns: 1fr; gap: 48px; }
      .footer-grid     { grid-template-columns: 1fr 1fr; }
      .carousel-slide  { flex: 0 0 calc(50% - 12px); }
    }
    @media (max-width: 768px) {
      .container { padding: 0 20px; }
      .navbar-links, .btn-nav { display: none; }
      .hamburger { display: flex; }
      .services-grid  { grid-template-columns: 1fr; }
      .carousel-controls { display: none; }
      .carousel-slide { flex: 0 0 82%; }
      .philosophy-stats { grid-template-columns: repeat(2, 1fr); }
      .footer-grid    { grid-template-columns: 1fr; gap: 32px; }
      .footer-bottom  { flex-direction: column; align-items: flex-start; }
       .merch-hero-title { font-size: 30px}
    }

    /* CAROUSEL SECTION */
     .cs-section {
      width: 100%;
      background: #fff;
      padding: 64px 0 40px;
    }
 
    .cs-title {
      text-align: center;
      font-size: 40px;
      font-weight: 700;
      color: #111;
      margin-bottom: 56px;
      letter-spacing: -0.5px;
    }
 
    .cs-slider-wrap {
      position: relative;
      overflow: hidden;
    }
 
    .cs-track {
      display: flex;
      transition: transform 0.55s cubic-bezier(0.4, 0, 0.2, 1);
      will-change: transform;
    }
 
    .cs-slide {
      min-width: 100%;
      display: flex;
      align-items: center;
      gap: 56px;
      padding: 0 64px 48px;
    }
 
    .cs-left {
      flex: 1;
      min-width: 0;
    }
 
    .cs-brand {
      margin-bottom: 24px;
    }
 
    .cs-brand-name {
      font-size: 24px;
      font-weight: 700;
      color: #111;
      font-family: Georgia, 'Times New Roman', serif;
    }
 
    .cs-brand-est {
      font-size: 12px;
      color: #555;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      display: block;
      margin-top: 4px;
    }
 
    .cs-story-title {
      font-size: 20px;
      font-weight: 600;
      color: #111;
      margin: 28px 0 12px;
      font-family: 'Poppins', sans-serif !important;
    }
 
    .cs-story-body {
      font-size: 15.5px;
      color: #444;
      line-height: 1.8;
    }
 
    .cs-right {
      flex: 0 0 440px;
      max-width: 440px;
    }
 
    .cs-img-wrap {
      border-radius: 18px;
      overflow: hidden;
      height: 380px;
      background: #e0e0e0;
    }
 
    .cs-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
 
    .cs-nav {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 28px;
      padding-top: 12px;
    }
 
    .cs-btn {
      background: none;
      border: none;
      cursor: pointer;
      font-size: 24px;
      color: #111;
      padding: 8px;
      line-height: 1;
      transition: opacity 0.2s;
    }
 
    .cs-btn:hover { opacity: 0.4; }
 
    .cs-dots {
      display: flex;
      gap: 10px;
    }
 
    .cs-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: #ccc;
      border: none;
      cursor: pointer;
      padding: 0;
      transition: background 0.3s;
    }
 
    .cs-dot.active { background: var(--purple); }
 
    /* Responsive */
    @media (max-width: 900px) {
      .cs-slide { gap: 36px; padding: 0 40px 40px; }
      .cs-right { flex: 0 0 340px; max-width: 340px; }
      .cs-img-wrap { height: 300px; }
    }
 
    @media (max-width: 680px) {
      .cs-slide {
        flex-direction: column;
        padding: 0 24px 36px;
        gap: 28px;
      }
      .cs-right {
        flex: none;
        max-width: 100%;
        width: 100%;
      }
      .cs-img-wrap { height: 250px; }
      .cs-title { font-size: 28px; margin-bottom: 36px; }
    }

     /* ════════════════════════
       2. START SMALL SECTION
    ════════════════════════ */
    .start-small {
        background: var(--off-white);
        border-radius: 16px;
        margin: 0 auto 0;
        max-width: 90%;
        padding: 60px 60px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
    }
    .start-small-text h2 {
        font-family: 'Inter', sans-serif;
        font-weight: 700; font-size: clamp(30px, 4vw, 48px);
        line-height: 1.12; color: var(--ink); margin-bottom: 18px;
    }
    .start-small-text p {
        font-size: 14px; line-height: 1.8; color: var(--text-mid); margin-bottom: 20px;
    }
    .start-small-list { margin-bottom: 0; }
    .start-small-list li {
        position: relative; padding-left: 16px;
        font-size: 14px; line-height: 1.7; color: var(--text-mid); margin-bottom: 8px;
    }
    .start-small-list li::before {
        content: '•'; position: absolute; left: 0; color: var(--ink); font-weight: 700;
    }
    .start-small-image {
        display: flex; align-items: center; justify-content: center;
    }
    .start-small-image img {
        width: 100%; max-width: 380px;
        object-fit: contain;
        z-index: 1 !important;
        position: relative;
    }

  .img-wrap{
    position: relative;
    display: inline-block;
}

.img-wrap::before{
    content:'';
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    transform:translate(16px,16px);
    background:#844986;
    border-radius:8px;
    z-index:0;
}


    /* dummy tee placeholder */
    .tee-placeholder {
        width: 340px; height: 380px;
        background: linear-gradient(160deg, #f0ece8, #e8e2dc);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        position: relative; overflow: hidden;
    }
    .tee-placeholder::before {
        content: '';
        position: absolute;
        width: 200px; height: 220px;
        background: rgba(255,255,255,.6);
        border-radius: 8px 8px 80px 80px / 8px 8px 60px 60px;
        top: 50%; left: 50%;
        transform: translate(-50%, -55%);
        border: 1px solid rgba(0,0,0,.06);
    }

    /* ════════════════════════
       3. FULLY PERSONALIZED (purple band)
    ════════════════════════ */
    .personalized {
        background: var(--purple);
        padding: 80px 0;
        margin-top: 0;
    }
    .personalized-inner {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }
    .personalized-text h2 {
        font-family: 'Inter', sans-serif;
        font-weight: 700; font-size: clamp(28px, 4vw, 46px);
        line-height: 1.12; color: #fff; margin-bottom: 18px;
    }
    .personalized-text p {
        font-size: 14px; line-height: 1.8; color: rgba(233,226,177,.75); margin-bottom: 24px;
    }
    .personalized-list { margin-bottom: 32px; }
    .personalized-list li {
        position: relative; padding-left: 18px;
        font-size: 14px; line-height: 1.7; color: rgba(255,255,255,.85); margin-bottom: 10px;
    }
    .personalized-list li::before {
        content: '•'; position: absolute; left: 0; color: var(--cream); font-weight: 700;
    }
    /* mosaic grid */
    .personalized-mosaic {
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: auto auto;
        gap: 10px;
    }
    .mosaic-item {
        border-radius: 10px; overflow: hidden;
        background: rgba(255,255,255,.1);
    }
    .mosaic-item img {
        width: 100%; height: 100%; object-fit: cover; display: block;
    }
    .mosaic-item.tall { grid-row: span 2; }
    .mosaic-ph {
        border-radius: 10px;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.15);
    }
    .mosaic-ph-inner {
        width: 100%; aspect-ratio: 1/1;
        display: flex; align-items: center; justify-content: center;
    }
    .mosaic-ph-inner.tall {
        aspect-ratio: 1/2.05;
    }

     @media(max-width: 1024px) {
        .merch-hero-split  { grid-template-columns: 1fr; gap: 30px; }
        .start-small       { grid-template-columns: 1fr; padding: 48px 36px; }
        .personalized-inner { grid-template-columns: 1fr; }
        .slide-inner       { grid-template-columns: 1fr; gap: 36px; }
        .cta-cards         { max-width: 100%; }
        .footer-grid       { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 600px) {
        .ps-container { padding: 0 22px; }
        nav { padding: 10px 20px; }
        .nav-links, .nav-right { display: none; }
        .mob-hamburger { display: flex; }
        .mob-backdrop, .mob-drawer { display: flex; }
        .merch-hero { padding: 50px 0 50px; }
        .start-small { max-width: 100%; border-radius: 0; padding: 48px 22px; }
        .tee-placeholder { width: 100%; height: 280px; }
        .personalized { padding: 60px 0; }
        .made-simple { padding: 70px 0 60px; }
        .stories { padding: 60px 0 80px; }
        .cta-cards { grid-template-columns: 1fr; }
        .footer-grid { grid-template-columns: 1fr; gap: 36px; }
        .footer-bottom span { font-size: 24px; }
        .slide-brand { font-size: 28px; }
    }

  </style>
</head>
<body>

  <!-- ============ NAVBAR ============ -->
     @include('partials.navbar')

  <main>

    <!-- HERO -->
    <!-- ══════════════════════════════════
     1. PAGE HERO
══════════════════════════════════ -->
<section class="merch-hero">
    <div class="ps-container">
        <h2 class="merch-hero-title">For Merchandise</h2>
        <div class="merch-hero-split">
            <div>
                <h1>Create premium merch for your business — effortlessly.</h1>
            </div>
            <div>
                <p>Elevate your brand with high-quality merchandise made in Pakistan. Choose from a range of pre-engineered fits and leverage a large range of customisation options to create your very own clothes. Use our fast-track production lines and receive delivery in just 4–8 weeks.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════
     2. START SMALL. MOVE FAST.
══════════════════════════════════ -->
<div class="start-small">
    <div class="start-small-text">
        <h2>Start Small.<br>Move Fast.</h2>
        <p>For small businesses, restaurants, and music labels, convenience is everything. We built Purl Studios to make small-scale, high-quality production as easy and convenient as possible — so you can create, manufacture, and sell amazing merch without the usual headaches.</p>
        <ul class="start-small-list">
            <li>Produce as few as 50 pieces</li>
            <li>Average lead time of just 7 weeks</li>
            <li>Rapid digital Sampling</li>
            <li>Produce in the best factories of Pakistan</li>
        </ul>
    </div>
    <div class="start-small-image">
        <div class="img-wrap">
        <img src={{ asset('images/merchandise.png') }} alt="Premium white t-shirt" style="border-radius:8px;object-fit:cover;aspect-ratio:3/4;width:100%;max-width:360px;">
         </div>
      </div>
</div>

<!-- ══════════════════════════════════
     3. FULLY PERSONALIZED MERCH (purple)
══════════════════════════════════ -->
<section class="personalized">
    <div class="ps-container">
        <div class="personalized-inner">
            <!-- Left: text -->
            <div class="personalized-text">
                <h2>Fully Personalized Merch</h2>
                <p>Ditch the regular merch blank with basic prints on. Leverage full creative control to design garments that are a true extension of your business. Launch your own merch line with confidence!</p>
                <ul class="personalized-list">
                    <li>Industry Leading Printing Machines</li>
                    <li>Create a Fully Custom Garment</li>
                    <li>Highest Quality &amp; Sustainable</li>
                    <li>Custom Neck &amp; Care Labels</li>
                </ul>
                <a href="#" class="button">
                    <span class="button__flair"></span>
                    <span class="button__label">See References</span>
                </a>
            </div>

            <!-- Right: mosaic grid of images -->
            <div class="personalized-mosaic">
                <!-- tall left image -->
                <div style="grid-row:span 2; border-radius:10px; overflow:hidden; background:rgba(255,255,255,.1);">
                    <img src={{ asset('images/pr-1.png') }} alt="Merch item" style="width:100%;height:100%;aspect-ratio:1/2;object-fit:contain;display:block;">
                </div>
                <!-- top right -->
                <div style="border-radius:10px; overflow:hidden; background:rgba(255,255,255,.1);">
                    <img src={{ asset('images/pr-2.png') }} alt="Merch item" style="width:100%;aspect-ratio:1/1;object-fit:cover;display:block;">
                </div>
                <!-- bottom right -->
                <div style="border-radius:10px; overflow:hidden; background:rgba(255,255,255,.1);">
                    <img src={{ asset('images/pr-3.png') }} alt="Merch item" style="width:100%;aspect-ratio:1/1;object-fit:cover;display:block;">
                </div>
            </div>
        </div>
    </div>
</section>


    

   
    <!-- CAROUSEL -->
   <section class="cs-section" aria-label="Customer Stories">
  <h2 class="cs-title">Customer Stories</h2>
 
  <div class="cs-slider-wrap">
    <div class="cs-track" id="track">
 
      <!-- Slide 1 -->
      <div class="cs-slide">
        <div class="cs-left">
          <div class="cs-brand">
            <span class="cs-brand-name">Luminary Roasters</span>
            <span class="cs-brand-est">EST. 2018</span>
          </div>
          <p class="cs-story-title">Luminary Roasters</p>
          <p class="cs-story-body">Brooklyn's beloved specialty coffee brand, Luminary Roasters, was gearing up for their limited-edition winter blend launch and needed merch that matched the moment. They came to Purl Studios with a vision: premium hoodies in deep burgundy with an embroidered sunrise crest. In under three weeks, Purl Studios delivered samples, refined the palette, and moved straight into a full production run — arriving just in time for the launch weekend and selling out within 48 hours.</p>
        </div>
        <div class="cs-right">
          <div class="cs-img-wrap">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&q=80" alt="Luminary Roasters coffee shop" loading="lazy" />
          </div>
        </div>
      </div>
 
      <!-- Slide 2 -->
      <div class="cs-slide">
        <div class="cs-left">
          <div class="cs-brand">
            <span class="cs-brand-name">Verdant Fitness</span>
            <span class="cs-brand-est">EST. 2021</span>
          </div>
          <p class="cs-story-title">Verdant Fitness</p>
          <p class="cs-story-body">When Verdant Fitness decided to rebrand and drop a capsule activewear collection, they needed a production partner who could move at startup speed without cutting corners on quality. Purl Studios handled everything — from eco-fabric sourcing and 3D fit mockups to custom labels and biodegradable packaging. The result was a ten-piece collection that felt premium, wore beautifully, and told the sustainability story their community cared about deeply.</p>
        </div>
        <div class="cs-right">
          <div class="cs-img-wrap">
            <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800&q=80" alt="Verdant Fitness studio" loading="lazy" />
          </div>
        </div>
      </div>
 
      <!-- Slide 3 -->
      <div class="cs-slide">
        <div class="cs-left">
          <div class="cs-brand">
            <span class="cs-brand-name">Sable Bookshop</span>
            <span class="cs-brand-est">EST. 2016</span>
          </div>
          <p class="cs-story-title">Sable Bookshop</p>
          <p class="cs-story-body">Sable Bookshop, an independent literary haven in Edinburgh, wanted to celebrate their tenth anniversary with a tote bag and tee that readers would actually love wearing. Purl Studios worked closely with their in-house illustrator to translate hand-drawn artwork into print-ready files, then produced a short run of 200 units with striking two-color screen prints. The anniversary drop became a community event — and every piece sold before the weekend was over.</p>
        </div>
        <div class="cs-right">
          <div class="cs-img-wrap">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800&q=80" alt="Sable Bookshop interior" loading="lazy" />
          </div>
        </div>
      </div>
 
    </div>
  </div>
 
  <div class="cs-nav" aria-label="Slide navigation">
    <button class="cs-btn" id="prev" aria-label="Previous slide">&#8592;</button>
    <div class="cs-dots" id="dots">
      <button class="cs-dot active" aria-label="Slide 1"></button>
      <button class="cs-dot" aria-label="Slide 2"></button>
      <button class="cs-dot" aria-label="Slide 3"></button>
    </div>
    <button class="cs-btn" id="next" aria-label="Next slide">&#8594;</button>
  </div>
</section>

   <!-- ============ CTA ROW ============ -->
     @include('partials.cta-row')

  </main>

   <!-- ============ FOOTER ============ -->
    <!-- ========= Php partials footer =========== -->
     @include('partials.footer')

     <script>
  const track = document.getElementById('track');
  const dots = document.querySelectorAll('.cs-dot');
  const total = 3;
  let cur = 0, timer;
 
  function go(n) {
    cur = (n + total) % total;
    track.style.transform = 'translateX(-' + cur * 100 + '%)';
    dots.forEach((d, i) => d.classList.toggle('active', i === cur));
  }
 
  function next() { go(cur + 1); }
  function prev() { go(cur - 1); }
 
  function startAuto() { timer = setInterval(next, 4500); }
  function resetAuto() { clearInterval(timer); startAuto(); }
 
  document.getElementById('next').addEventListener('click', () => { next(); resetAuto(); });
  document.getElementById('prev').addEventListener('click', () => { prev(); resetAuto(); });
  dots.forEach((d, i) => d.addEventListener('click', () => { go(i); resetAuto(); }));
 
  startAuto();
</script>

  <script>
    /* ── SCROLL REVEAL ── */
    const revealEls = document.querySelectorAll('.reveal');
    const revealObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    revealEls.forEach(el => revealObs.observe(el));
  </script>
</body>
</html>
