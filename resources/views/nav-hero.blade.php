<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Purl Studios — Garments Manufacturing</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <style>
    *,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
    :root{
      --purple:#550273;
      --purple-light:#844986;
      --cream:#E9E2B1;
      --cream-dark:#d4cc94;
      --charcoal:#1a0a22;
      --charcoal-mid:#2e1a3a;
      --white:#ffffff;
      --off-white:#faf9f6;
      --text-mid:#5a4a66;
    }
    html{scroll-behavior:smooth;}
    body{font-family:'Inter',sans-serif;background:var(--white);color:var(--charcoal);overflow-x:hidden;}

    /* ══════════════════════════════
       NAVBAR — deep purple bg
    ══════════════════════════════ */
   nav {
  position: fixed;
  top: 20px;              /* distance from top */
  left: 50%;
  transform: translateX(-50%);

  z-index: 300;

  width: calc(100% - 40px);
  max-width: 90%;

  display: flex;
  align-items: center;
  justify-content: space-between;

  padding: 14px 52px;

  background: var(--purple);
  border-radius: 50px;
  border-bottom: 1px solid rgba(233,226,177,0.12);

  transition: all 0.3s ease;
}

    nav.scrolled{
      background:#550273;
      box-shadow:0 4px 32px rgba(0,0,0,0.35);
    }

    /* LOGO */
    .logo-purl{
        max-width:90px;
        width: 100%;
        height:auto;
        display:block;
      }
    .logo{text-decoration:none;display:flex;align-items:baseline;gap:1px;}
    

    /* NAV LINKS — inline desktop */
    .nav-links{
      display:flex;align-items:center;
      gap:4px;list-style:none;
    }
    .nav-links li a{
      position:relative;
      display:inline-block;
      font-size:14px;font-weight:400;letter-spacing:0.25px;
      color:rgba(233,226,177,0.7);
      text-decoration:none;
      padding:8px 16px;
      transition:color 0.22s;
      overflow:hidden;
    }
    /* animated underline — slides in from left */
    .nav-links li a::after{
      content:'';
      position:absolute;
      bottom:4px;left:16px;right:16px;
      height:1.5px;
      background:var(--cream);
      border-radius:2px;
      transform:scaleX(0);
      transform-origin:left center;
      transition:transform 0.3s cubic-bezier(0.4,0,0.2,1);
    }
    .nav-links li a:hover{color:var(--cream);}
    .nav-links li a:hover::after{transform:scaleX(1);}
    .nav-links li a.active{color:var(--cream);font-weight:500;}
    .nav-links li a.active::after{transform:scaleX(1);}

    /* subtle lift on hover */
    .nav-links li a:hover{transform:translateY(-1px);}
    .nav-links li{transition:transform 0.2s;}

    /* small label number beside each link */
    .overlay-links a .num{
      font-family:'Inter',sans-serif;
      font-size:11px;font-weight:400;
      letter-spacing:2px;
      color:rgba(233,226,177,0.3);
      vertical-align:super;
      margin-right:8px;
    }

    /* overlay bottom row */
    .overlay-bottom{
      position:absolute;bottom:40px;
      display:flex;align-items:center;gap:20px;
      opacity:0;transition:opacity 0.3s 0.5s;
    }
    .nav-overlay.open .overlay-bottom{opacity:1;}
    .overlay-cta{
      display:inline-flex;align-items:center;gap:8px;
      background:var(--cream);color:var(--purple);
      font-size:13.5px;font-weight:600;letter-spacing:0.3px;
      padding:12px 28px;border-radius:100px;
      text-decoration:none;
      transition:background 0.2s,transform 0.15s;
    }
    .overlay-cta:hover{background:var(--off-white);transform:translateY(-1px);}
    .overlay-cta svg{width:13px;height:13px;}

    /* right side of nav */
    .nav-right{display:flex;align-items:center;gap:14px;}
       .button{
      position:relative;
      overflow:hidden;
      padding:10px 24px;
      border:2px solid white;
      border-radius:100px;
      color:white;
      text-decoration:none;
      font-size:14px;
      font-weight:bold;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
    }
    .button-hero{
          max-width: 170px !important;
    padding: 14px 24px !important;
    color: #fff !important;
    background: var(--purple) !important;
    border: 2px solid var(--purple) !important;
    }

    .button__label{
      position:relative;
      z-index:2;
      transition:color 0.3s ease;
    }

    .button__flair{
      position:absolute;

      width:250px;
      height:250px;

      background:#e9e2b1;
      border-radius:50%;

      z-index:1;

      left:0;
      top:0;

      transform:translate(-50%, -50%) scale(0);
      pointer-events:none;
    }

    .button:hover .button__label{
      color:#550273;
    }
    .button:hover{
      border-color:#550273;
    }

/* default */
.cta-icon .circle {
  fill: #550273;
  transition: filter 0.3s ease;
}

.cta-icon .arrow {
  fill: #E9E2B1;
  transform: translateX(-6px);
  transition: transform 0.3s ease, fill 0.3s ease;
}

/* hover */
.nav-cta:hover .cta-icon .arrow {
  transform: translateX(0);
  fill: #550273;
}

.nav-cta:hover .cta-icon .circle {
  filter: brightness(1.2);
}

    /* ══════════════════════════════
       HERO — VIDEO HERO
    ══════════════════════════════ */
    .hero{
      position:relative;
      min-height:100vh;
      display:flex;align-items:center;
      padding-top:7rem;
      padding-bottom:2.5rem;
      overflow:hidden;
    }

    /* Video background */
    .hero-video-wrap{
      position:absolute;inset:0;z-index:0;
    }
    .hero-video-wrap video{
      width:100%;height:100%;
      object-fit:cover;object-position:center;
    }

    /* Purplish glassmorphic overlay */
    .hero-overlay{
      position:absolute;inset:0;z-index:1;
     background:linear-gradient( 135deg, rgba(60,20,90,0.52) 0%, 
                                rgba(80,30,120,0.40) 30%, 
                                rgba(40,10,70,0.35) 60%, 
                                rgba(20,5,50,0.52) 100% );
      /* backdrop-filter:blur(1px); */
    }

    /* Content layer */
    .hero-content{
      position:relative;z-index:2;
      width:100%;
      max-width:1480px;
      margin:0 auto;
      padding:0 64px;
      display:grid;
      grid-template-columns:1fr 420px;
      gap:64px;
      align-items:center;
    }

    /* Left side */
    .hero-left{
      display:flex;flex-direction:column;
      gap:0;
    }
    .hero-eyebrow{
      font-family:'Inter',sans-serif;
      font-size:11px;letter-spacing:0.18em;text-transform:uppercase;
      color:rgba(201,146,42,0.9);
      margin-bottom:28px;
      display:flex;align-items:center;gap:12px;
    }
    .hero-eyebrow::before{content:'';width:32px;height:1px;background:rgba(201,146,42,0.7)}

    .hero-title{
      font-size:58px;
      font-weight:500;
      line-height:1.05;
      letter-spacing:-0.01em;
      color:#FAF8F4;
      margin-bottom:28px;
    }
    .hero-title em{
      font-style:italic;
      font-weight:500;
      color:#fff;
    }

    .hero-subtitle{
      font-size:18px;font-weight:400;
      color:#fff;
      line-height:1.8;
      max-width:520px;
      margin-bottom:44px;
    }

    /* Hero CTA button */
    .hero-cta{
      font-family:'Inter',sans-serif;
      font-size:12px;font-weight:500;
      letter-spacing:0.12em;text-transform:uppercase;
      display:inline-flex;align-items:center;gap:10px;
      padding:16px 40px;
      background:var(--cream);
      color:var(--purple);
      border:1px solid var(--cream);
      border-radius:2px;
      cursor:pointer;
      transition:all 0.25s ease;
      align-self:flex-start;
      text-decoration:none;
    }
    .hero-cta:hover{
      background:transparent;
      color:var(--cream);
      border-color:var(--cream);
    }

    /* Right side — glassmorphic info box */
    .hero-glass-box{
      background:rgba(255,255,255,0.06);
      backdrop-filter:blur(20px);
      -webkit-backdrop-filter:blur(20px);
      border:1px solid rgba(255,255,255,0.12);
      border-radius:4px;
      padding:40px 36px;
      display:flex;flex-direction:column;
      gap:0;
    }
    .glass-box-label{
      font-family:'Inter',sans-serif;
      font-size:9px;letter-spacing:0.2em;text-transform:uppercase;
      color:#fff;
      margin-bottom:24px;
      padding-bottom:16px;
      border-bottom:1px solid rgba(201,146,42,0.2);
    }
    .glass-stats{
      display:flex;flex-direction:column;gap:0;
    }
    .glass-stat{
      display:flex;justify-content:space-between;align-items:center;
      padding:16px 0;
      border-bottom:1px solid rgba(255,255,255,0.07);
    }
    .glass-stat:last-child{border-bottom:none}
    .glass-stat-label{
      font-size:12px;font-weight:300;
      color:rgba(250,248,244,0.55);
      letter-spacing:0.02em;
    }
    .glass-stat-val{
      font-family:'Playfair Display',serif;
      font-size:22px;font-weight:600;
      color:#FAF8F4;
      letter-spacing:-0.01em;
    }
    .glass-stat-val span{
      font-size:13px;font-weight:300;
      color:rgba(250,248,244,0.5);
      margin-left:4px;
      font-family:'Inter',sans-serif;
      letter-spacing:0.06em;
    }
    .glass-divider{
      height:1px;
      background:linear-gradient(90deg,transparent,rgba(201,146,42,0.3),transparent);
      margin:24px 0;
    }
    .glass-badge{
      display:flex;align-items:center;gap:12px;
      padding:14px 16px;
      background:rgba(201,146,42,0.1);
      border:1px solid rgba(201,146,42,0.2);
      border-radius:2px;
    }
    .glass-badge-dot{
      width:8px;height:8px;border-radius:50%;
      background:#fff;
      flex-shrink:0;
      box-shadow:0 0 8px rgba(201,146,42,0.6);
      animation:pulse-dot 2s ease-in-out infinite;
    }
    @keyframes pulse-dot{
      0%,100%{box-shadow:0 0 8px rgba(201,146,42,0.6)}
      50%{box-shadow:0 0 16px rgba(201,146,42,0.9),0 0 24px rgba(201,146,42,0.3)}
    }
    .glass-badge-text{
      font-size:12px;font-weight:300;
      color:rgba(250,248,244,0.7);
      line-height:1.4;
    }
    .glass-badge-text strong{
      color:#fff;font-weight:500;
      display:block;font-size:13px;
    }

    /* ── TICKER ── */
    .ticker-wrap{
      position:static;bottom:0;left:0;right:0;z-index:100;
      height:38px;overflow:hidden;
      border-top:1px solid rgba(85,2,115,0.1);
      background:var(--white);
      display:flex;align-items:center;
    }
    .ticker-track{
      display:flex;align-items:center;
      white-space:nowrap;
      animation:tick 30s linear infinite;
    }
    @keyframes tick{from{transform:translateX(0);}to{transform:translateX(-50%);}}
    .ti{
      font-size:10px;font-weight:500;letter-spacing:2.2px;text-transform:uppercase;
      color:var(--text-mid);opacity:0.5;
      padding:0 24px;display:inline-flex;align-items:center;gap:24px;
    }
    .ti::after{content:'✦';font-size:7px;color:var(--purple);opacity:0.6;}

    /* ══ RESPONSIVE ══ */
    @media(max-width:1024px){
      .hero-content{grid-template-columns:1fr;padding:40px 32px;gap:40px}
      .hero-glass-box{max-width:100%}
    }
    @media(max-width:600px){
      /* ── Nav: hide links + CTA, show hamburger, center logo ── */
      nav{
        padding:10px 20px;
        justify-content:center;
        position:relative;
      }
      .nav-links{display:none;}
      .nav-right{display:none;}
 
      /* logo centered via absolute positioning of hamburger */
      .logo{position:relative;z-index:1;}


      
 
      /* hamburger appears on far right */
      .mob-hamburger{
        display:flex;
        position:absolute;right:20px;top:50%;
        transform:translateY(-50%);
      }
 
      /* ── Side drawer ── */
      .mob-drawer{
        position:fixed;top:0;right:0;bottom:0;
        width:75vw;max-width:300px;
        z-index:500;
        background:var(--charcoal);
        transform:translateX(100%);
        transition:transform 0.42s cubic-bezier(0.4,0,0.2,1);
        display:flex;flex-direction:column;
        padding:28px 0 40px;
        box-shadow:-8px 0 40px rgba(0,0,0,0.45);
      }
      .mob-drawer.open{transform:translateX(0);}
 
      /* backdrop */
      .mob-backdrop{
        position:fixed;inset:0;z-index:490;
        background:rgba(0,0,0,0.55);
        opacity:0;pointer-events:none;
        transition:opacity 0.35s;
      }
      .mob-backdrop.open{opacity:1;pointer-events:auto;}
 
      /* drawer header */
      .mob-drawer-head{
        display:flex;align-items:center;justify-content:space-between;
        padding:0 28px 28px;
        border-bottom:1px solid rgba(233,226,177,0.1);
        margin-bottom:8px;
      }
      .mob-drawer-logo{
        font-family:'Playfair Display',serif;
        font-size:17px;font-weight:800;
        color:var(--cream);letter-spacing:-0.2px;
        text-decoration:none;
      }
      .mob-drawer-close{
        width:36px;height:36px;border-radius:8px;
        background:rgba(233,226,177,0.08);
        border:1px solid rgba(233,226,177,0.15);
        display:flex;align-items:center;justify-content:center;
        cursor:pointer;flex-shrink:0;
        transition:background 0.2s;
      }
      .mob-drawer-close:hover{background:rgba(233,226,177,0.14);}
      .mob-drawer-close svg{width:16px;height:16px;stroke:var(--cream);stroke-width:2;fill:none;}
 
      /* drawer links */
      .mob-drawer-links{
        list-style:none;
        padding:0 20px;
        flex:1;
      }
      .mob-drawer-links li{
        opacity:0;transform:translateX(22px);
        transition:opacity 0.35s,transform 0.35s;
      }
      /* staggered reveal when drawer opens */
      .mob-drawer.open .mob-drawer-links li:nth-child(1){opacity:1;transform:none;transition-delay:0.12s;}
      .mob-drawer.open .mob-drawer-links li:nth-child(2){opacity:1;transform:none;transition-delay:0.19s;}
      .mob-drawer.open .mob-drawer-links li:nth-child(3){opacity:1;transform:none;transition-delay:0.26s;}
      .mob-drawer.open .mob-drawer-links li:nth-child(4){opacity:1;transform:none;transition-delay:0.33s;}
 
      .mob-drawer-links a{
        display:flex;align-items:center;justify-content:space-between;
        font-size:16px;font-weight:400;
        color:rgba(233,226,177,0.65);
        text-decoration:none;
        padding:16px 12px;
        border-bottom:1px solid rgba(233,226,177,0.07);
        transition:color 0.2s,padding-left 0.2s;
      }
      .mob-drawer-links a svg{
        width:14px;height:14px;
        stroke:rgba(233,226,177,0.3);stroke-width:2;fill:none;
        transition:transform 0.2s,stroke 0.2s;
        flex-shrink:0;
      }
      .mob-drawer-links a:hover{color:var(--cream);padding-left:18px;}
      .mob-drawer-links a:hover svg{stroke:var(--cream);transform:translateX(3px);}
 
      /* drawer CTA at bottom */
      .mob-drawer-cta{
        margin:24px 20px 0;
        display:flex;
        background:var(--cream);color:var(--purple);
        font-size:13.5px;font-weight:700;letter-spacing:0.3px;
        padding:14px 24px;border-radius:100px;
        text-decoration:none;
        align-items:center;justify-content:center;gap:8px;
        transition:background 0.2s;
        opacity:0;transition:opacity 0.3s 0.38s,background 0.2s;
      }
      .mob-drawer.open .mob-drawer-cta{opacity:1;}
      .mob-drawer-cta:hover{background:var(--off-white);}
      .mob-drawer-cta svg{width:13px;height:13px;stroke:var(--purple);fill:none;stroke-width:2;}
 
      /* hero adjustments */
      .hero{min-height:auto;padding-top:100px;margin-top: -60px;}
      .hero-title{font-size: 32px;}
      .hero-subtitle{
        line-height:1.4;
        font-weight:300;
      }
      .ticker-wrap{position:static;}
    }
 
    /* hamburger button — hidden on desktop */
    .mob-hamburger{
      display:none;
      cursor:pointer;
      width:42px;height:42px;
      border-radius:9px;
      background:rgba(233,226,177,0.08);
      border:1px solid rgba(233,226,177,0.18);
      flex-direction:column;align-items:center;justify-content:center;gap:5px;
      transition:background 0.2s,border-color 0.2s;
    }
    .mob-hamburger:hover{background:rgba(233,226,177,0.15);border-color:rgba(233,226,177,0.32);}
    .mob-hamburger .hb{
      display:block;height:1.5px;background:var(--cream);border-radius:2px;
      transition:transform 0.32s cubic-bezier(0.4,0,0.2,1),opacity 0.2s,width 0.3s;
      transform-origin:center;
    }
    .mob-hamburger .hb:nth-child(1){width:18px;}
    .mob-hamburger .hb:nth-child(2){width:12px;}
    .mob-hamburger .hb:nth-child(3){width:18px;}
 
    /* drawer + backdrop — hidden on desktop */
    .mob-drawer,.mob-backdrop{display:none;}
    @media(max-width:600px){
      .mob-hamburger{display:flex;}
      .mob-drawer,.mob-backdrop{display:flex;}
      .mob-backdrop{display:block;}
    }
    @media(prefers-reduced-motion:reduce){
      *,*::before,*::after{animation:none!important;transition-duration:0.01ms!important}
    }

  </style>
</head>
<body>

<!-- ══════ NAVBAR ══════ -->
<nav id="navbar">

  <a href="#" class="logo">
    <img src={{ asset('images/purl-studios-final.png') }} alt="purl-sutdio-logo" class="logo-purl">
  </a>

  <ul class="nav-links">
    <li><a href="#" class="active">How It Works</a></li>
    <li><a href="#">Capabilities</a></li>
    <li><a href="#">Collections</a></li>
    <li><a href="#">Pricing</a></li>
  </ul>

  <div class="nav-right">
     <a href="#" class="button">
      <span class="button__flair"></span>
      <span class="button__label">PurlStudios OS</span>
    </a>
  </div>

  <!-- mobile hamburger -->
  <div class="mob-hamburger" id="mobHamburger" role="button" aria-label="Open menu">
    <span class="hb"></span>
    <span class="hb"></span>
    <span class="hb"></span>
  </div>

</nav>

<!-- ══════ MOBILE SIDE DRAWER ══════ -->
<div class="mob-backdrop" id="mobBackdrop"></div>
 
<div class="mob-drawer" id="mobDrawer">
 
  <div class="mob-drawer-head">
    <a href="#" class="mob-drawer-logo">
      <img src={{ asset('images/purl-studios-final.png') }} alt="Purl Studios Logo" class="logo-purl">
    </a>
    <div class="mob-drawer-close" id="mobClose">
      <svg viewBox="0 0 16 16"><path d="M3 3l10 10M13 3L3 13" stroke-linecap="round"/></svg>
    </div>
  </div>
 
  <ul class="mob-drawer-links">
    <li>
      <a href="#">How It Works
        <svg viewBox="0 0 14 14"><path d="M3 7h8M8 4l3 3-3 3"/></svg>
      </a>
    </li>
    <li>
      <a href="#">Capabilities
        <svg viewBox="0 0 14 14"><path d="M3 7h8M8 4l3 3-3 3"/></svg>
      </a>
    </li>
    <li>
      <a href="#">Collections
        <svg viewBox="0 0 14 14"><path d="M3 7h8M8 4l3 3-3 3"/></svg>
      </a>
    </li>
    <li>
      <a href="#">Pricing
        <svg viewBox="0 0 14 14"><path d="M3 7h8M8 4l3 3-3 3"/></svg>
      </a>
    </li>
  </ul>
 
  <a href="#" class="mob-drawer-cta">PurlStudios OS</a>
 
</div>

<!-- ══════ HERO (VIDEO HERO) ══════ -->
<section class="hero">

  <!-- Looping muted background video -->
  <div class="hero-video-wrap">
    <video
      autoplay
      muted
      loop
      playsinline
      poster="{{ asset('images/vid-poster.jpg') }}"
    >
      <source src="{{ asset('images/hero-video-main.mp4') }}" type="video/mp4">
    </video>
  </div>

  <!-- Purplish glassmorphic overlay -->
  <div class="hero-overlay"></div>

  <!-- Content -->
  <div class="hero-content">

    <!-- LEFT: heading + subheading + CTA -->
    <div class="hero-left">
      <h1 class="hero-title">
        Focus on Building the<br>
        Fashion Brand You<br>
        <em>Believe In.</em>
      </h1>
      <p class="hero-subtitle">Behind every successful brand is a reliable production process. We'll handle the suppliers, sampling, production coordination, and manufacturing complexity. You stay focused on creating products, growing your community, and building a brand that lasts.</p>
      <a href="#" class="button button-hero">
      <span class="button__flair"></span>
      <span class="button__label">PurlStudios OS</span>
    </a>
    </div>

    <!-- RIGHT: glassmorphic info box -->
    <div class="hero-glass-box">
      <div class="glass-box-label">Platform at a glance</div>

      <div class="glass-stats">
       
        <div class="glass-stat">
          <div class="glass-stat-label">Vetted Factories</div>
          <div class="glass-stat-val">30+ <span>global</span></div>
        </div>
        <div class="glass-stat">
          <div class="glass-stat-label">Brands Served</div>
          <div class="glass-stat-val">400+ <span>worldwide</span></div>
        </div>
      </div>

      <div class="glass-divider"></div>

      <div class="glass-badge">
        <div class="glass-badge-dot"></div>
        <div class="glass-badge-text">
          <strong>Free to start</strong>
          Create an account and receive quotes at no cost — you only pay when you enter production.
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ticker -->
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

<script>
const nav=document.getElementById('navbar');
window.addEventListener('scroll',()=>nav.classList.toggle('scrolled',scrollY>30),{passive:true});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.getElementById('mobHamburger');
    const drawer = document.getElementById('mobDrawer');
    const backdrop = document.getElementById('mobBackdrop');
    const closeBtn = document.getElementById('mobClose');

    hamburger.onclick = function () {
        drawer.classList.add('open');
        backdrop.classList.add('open');
    };

    closeBtn.onclick = function () {
        drawer.classList.remove('open');
        backdrop.classList.remove('open');
    };

    backdrop.onclick = function () {
        drawer.classList.remove('open');
        backdrop.classList.remove('open');
    };
});
</script>

<script>
  document.querySelectorAll(".button").forEach(button => {
    const flair = button.querySelector(".button__flair");

    button.addEventListener("mousemove", (e) => {
      const rect = button.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      gsap.set(flair, { x: x, y: y });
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