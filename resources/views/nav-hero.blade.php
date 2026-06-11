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

  padding: 20px 52px;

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
       HERO — white left, purple right, REAL image prominent
    ══════════════════════════════ */
    .hero{
      min-height:100vh;
      display:grid;
      grid-template-columns:55% 45%;
      overflow:hidden;
      background:var(--white);

    }

    /* LEFT — text content on white */
    .hero-content{
      display:flex;flex-direction:column;justify-content:center;
      padding:112px 56px 80px 64px;
      position:relative;background:var(--white);z-index:2;
    }
    .hero-content::after{
      content:'';position:absolute;
      top:-100px;right:-100px;
      width:300px;height:300px;border-radius:50%;
      background:radial-gradient(circle,rgba(233,226,177,0.22) 0%,transparent 70%);
      pointer-events:none;z-index:-1;
    }

    .eyebrow{
      display:none;align-items:center;gap:8px;
      background:rgba(85,2,115,0.07);
      border:1px solid rgba(85,2,115,0.18);
      border-radius:100px;padding:6px 16px 6px 8px;
      margin-bottom:28px;width:fit-content;
      opacity:0;animation:fadeUp 0.6s 0.15s forwards;
    }
    .eyebrow-dot{
      width:20px;height:20px;border-radius:50%;background:var(--purple);
      display:none;align-items:center;justify-content:center;
    }
    .eyebrow-dot svg{width:10px;height:10px;}
    .eyebrow-text{font-size:10.5px;font-weight:600;letter-spacing:1.8px;text-transform:uppercase;color:var(--purple); display:none}

    .headline{
      font-family:poppins, sans-serif;
      font-size:clamp(38px,4.4vw,62px);
      font-weight:800;line-height:1.07;
      color:var(--charcoal);
      letter-spacing:-1.5px;margin-bottom:22px;
    }
    .headline .ln{overflow:hidden;display:block;}
    .headline .lni{display:block;opacity:0;transform:translateY(105%);}
    .headline .lni.go{animation:lineUp 0.85s cubic-bezier(0.16,1,0.3,1) forwards;}
    .headline .pu{color:var(--purple);}
    .headline em{font-style:italic;}

    @keyframes lineUp{from{opacity:0;transform:translateY(105%);}to{opacity:1;transform:translateY(0);}}
    @keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}

    .sub{
      font-size:15.5px;font-weight:300;line-height:1.8;
      color:var(--text-mid);max-width:400px;margin-bottom:36px;
      opacity:0;animation:fadeUp 0.6s 0.85s forwards;
    }
    .btns{
      display:flex;align-items:center;gap:12px;flex-wrap:wrap;
      opacity:0;animation:fadeUp 0.6s 1s forwards;
    }
    .btn-fill{
      display:inline-flex;align-items:center;gap:8px;
      background:var(--purple);color:var(--cream);
      font-size:13.5px;font-weight:600;
      padding:13px 28px;border-radius:100px;text-decoration:none;
      transition:background 0.2s,transform 0.15s,box-shadow 0.2s;
    }
    .btn-fill:hover{background:var(--purple-light);transform:translateY(-2px);box-shadow:0 8px 26px rgba(85,2,115,0.3);}
    .btn-fill svg{width:14px;height:14px;transition:transform 0.2s;}
    .btn-fill:hover svg{transform:translate(2px,-2px);}
    .btn-ghost{
      display:inline-flex;align-items:center;gap:7px;
      font-size:13.5px;font-weight:400;color:var(--purple);
      border:1.5px solid rgba(85,2,115,0.25);
      padding:13px 24px;border-radius:100px;text-decoration:none;
      transition:border-color 0.2s,background 0.2s;
    }
    .btn-ghost:hover{border-color:var(--purple);background:rgba(85,2,115,0.05);}

    .stats{
      display:flex;gap:0;
      margin-top:44px;padding-top:36px;
      border-top:1px solid rgba(85,2,115,0.1);
      opacity:0;animation:fadeUp 0.6s 1.15s forwards;
    }
    .stat{flex:1;position:relative;}
    .stat+.stat{padding-left:24px;}
    .stat+.stat::before{content:'';position:absolute;left:0;top:4px;bottom:4px;width:1px;background:rgba(85,2,115,0.1);}
    .stat-num{
      font-family:poppins, sans-serif;
      font-size:34px;font-weight:800;color:var(--purple);
      line-height:1;margin-bottom:5px;letter-spacing:-0.5px;
    }
    .stat-lbl{font-size:10.5px;font-weight:400;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-mid);opacity:0.7;}

    /* ── RIGHT — image panel ── */
    .hero-img-panel{
      position:relative;overflow:hidden;
      background:var(--charcoal);
    }

    /* main hero image — FULL, prominent */
    .hero-main-photo{
      position:absolute;inset:0;
      width:100%;height:100%;
      object-fit:cover;object-position:center 15%;
      opacity:0.75;
      animation:slowzoom 22s ease-in-out infinite alternate;
      transition:opacity 0.5s;
    }
    @keyframes slowzoom{
      from{transform:scale(1.03);}
      to{transform:scale(1.09) translateY(-18px);}
    }

    /* subtle purple tint overlay */
    .img-tint{
      position:absolute;inset:0;z-index:1;
      background:linear-gradient(
        160deg,
        rgba(85,2,115,0.5) 0%,
        rgba(85,2,115,0.1) 60%,
        rgba(26,10,34,0.55) 100%
      );
    }

    /* left-edge blend into white */
    .img-blend{
      position:absolute;left:0;top:0;bottom:0;width:18%;z-index:2;
      background:linear-gradient(90deg,var(--white) 0%,transparent 100%);
    }

    /* floating photo mosaic — bottom-right corner */
    .mosaic{
      position:absolute;
      bottom:52px;right:24px;
      z-index:3;
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:8px;
      width:220px;
      opacity:0;
      animation:fadeUp 0.8s 1.1s forwards;
    }
    .mc{
      border-radius:10px;overflow:hidden;
      border:2px solid rgba(255,255,255,0.15);
      position:relative;
    }
    .mc img{
      width:100%;height:100%;object-fit:cover;display:block;
      transition:transform 0.5s ease;
    }
    .mc:hover img{transform:scale(1.07);}
    .mc:nth-child(1){height:100px;}
    .mc:nth-child(2){height:100px;}
    .mc:nth-child(3){grid-column:span 2;height:72px;}
    .mc-badge{
      position:absolute;bottom:6px;left:6px;
      background:rgba(233,226,177,0.92);color:var(--purple);
      font-size:8.5px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;
      padding:3px 9px;border-radius:100px;
    }

    /* floating chip top-left of image */
    .hero-chip{
      position:absolute;top:36px;left:24px;z-index:3;
      background:rgba(255,255,255,0.1);
      border:1px solid rgba(233,226,177,0.25);
      backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
      border-radius:14px;padding:14px 18px;
      display:flex;align-items:center;gap:12px;
      opacity:0;animation:fadeUp 0.8s 1.3s forwards;
    }
    .chip-icon{
      width:38px;height:38px;border-radius:10px;
      background:var(--cream);flex-shrink:0;
      display:flex;align-items:center;justify-content:center;
    }
    .chip-icon svg{width:18px;height:18px;stroke:var(--purple);fill:none;stroke-width:1.8;}
    .chip-lbl{font-size:11.5px;font-weight:600;color:var(--cream);line-height:1.3;}
    .chip-sub{font-size:10px;color:rgba(233,226,177,0.55);margin-top:2px;}

    /* ── TICKER ── */
    .ticker-wrap{
      position:fixed;bottom:0;left:0;right:0;z-index:100;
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
      .hero{grid-template-columns:1fr;padding-top:1px;}
      .hero-content{padding:40px 24px 56px;}
      .hero-img-panel{height:60vw;}
      .img-blend{width:0;}
      .mosaic{width:160px;bottom:32px;right:16px;}
      .hero-chip{top:16px;left:16px;}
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
      .stat-num{
      font-family:poppins, sans-serif;
      font-size:25px;font-weight:800;color:var(--purple);
      line-height:1;margin-bottom:5px;letter-spacing:-0.5px;
    }
    .stat-lbl{font-size:7.5px;font-weight:400;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-mid);opacity:0.7;}

    .stats {
        padding-top:0px;
    }
}
    

  </style>
</head>
<body>

<!-- ══════ NAVBAR ══════ -->
<nav id="navbar">

  <a href="#" class="logo">
    <img src={{ asset('images/purl-studios-bg.png') }} alt="purl-sutdio-logo" class="logo-purl">
    <!-- <span class="logo-word">Purl Studios</span><span class="logo-dot">.</span> -->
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

    <span class="button__label">
      PurlStudios OS
    </span>

  </a>
  </div>

   <!-- mobile hamburger — only shown on mobile via CSS -->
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
      <img src={{ asset('images/purl-studios-bg.png') }} alt="Purl Studios Logo" class="logo-purl">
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
 
  <a href="#" class="mob-drawer-cta">
    PurlStudios OS
  </a>
 
</div>

<!-- ══════ HERO ══════ -->
<section class="hero">

  <!-- LEFT: text -->
  <div class="hero-content">

    <div class="eyebrow">
      <div class="eyebrow-dot">
        <svg viewBox="0 0 10 10" fill="none" stroke="#E9E2B1" stroke-width="2.2"><path d="M5 1v4l2.5 1.5"/></svg>
      </div>
      <span class="eyebrow-text">Premium Garments Manufacturing</span>
    </div>

    <h1 class="headline">
      <span class="ln"><span class="lni" style="animation-delay:0.3s">Crafted with</span></span>
      <span class="ln"><span class="lni pu" style="animation-delay:0.45s"><em>Precision.</em></span></span>
      <span class="ln"><span class="lni" style="animation-delay:0.6s">Built to Scale.</span></span>
    </h1>

    <p class="sub">
      From concept to finished garment — Purl Studios partners with brands to deliver
      premium cut &amp; sew manufacturing, low minimums, fast lead times,
      and uncompromising quality at every stitch.
    </p>

    <div class="btns">
      <a href="#" class="btn-fill">
        Request a Sample
        <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7.5h9M9 4l3.5 3.5L9 11"/></svg>
      </a>
      <a href="#" class="btn-ghost">See Our Capabilities</a>
    </div>

    <div class="stats">
      <div class="stat">
        <div class="stat-num">50+</div>
        <div class="stat-lbl">Min. Order</div>
      </div>
      <div class="stat">
        <div class="stat-num">6 Wk</div>
        <div class="stat-lbl">Lead Time</div>
      </div>
      <div class="stat">
        <div class="stat-num">100%</div>
        <div class="stat-lbl">QC Checked</div>
      </div>
      <div class="stat">
        <div class="stat-num">12+</div>
        <div class="stat-lbl">Fabric Types</div>
      </div>
    </div>

  </div>

  <!-- RIGHT: LARGE IMAGE + mosaic -->
  <div class="hero-img-panel">

    <!-- The big garment photo — full height, full width of right panel -->
    <img class="hero-main-photo"
      src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=1200&q=90"
      alt="Garment manufacturing workshop"/>

    <div class="img-tint"></div>
    <div class="img-blend"></div>

    <!-- floating chip top -->
    <div class="hero-chip" style="display:none">
      <div class="chip-icon">
        <svg viewBox="0 0 18 18"><circle cx="9" cy="9" r="7"/><path d="M9 5v4l2.5 1.8"/></svg>
      </div>
      <div>
        <div class="chip-lbl">6-Week Turnaround</div>
        <div class="chip-sub">Sample → Production-ready</div>
      </div>
    </div>

    <!-- mosaic bottom corner -->
    <div class="mosaic">
      <div class="mc">
        <img src="{{ asset('images/fabric.jpg') }}" alt="Logo">
        <span class="mc-badge">Fabric</span>
      </div>
      <div class="mc">
        <img src="{{ asset('images/threads.jpg') }}" alt="Logo">
      </div>
      <div class="mc">
        <img src="{{ asset('images/finished-g.jpg') }}" alt="Logo">
        <span class="mc-badge">100% QC</span>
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
window.addEventListener('load',()=>{
  document.querySelectorAll('.headline .lni').forEach(el=>el.classList.add('go'));
});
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

    const button = document.querySelector(".button");
    const flair = document.querySelector(".button__flair");

    // Mouse move inside button
    button.addEventListener("mousemove", (e) => {

      const rect = button.getBoundingClientRect();

      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;

      gsap.set(flair, {
        x: x,
        y: y
      });

    });

    // Mouse enter
    button.addEventListener("mouseenter", () => {

      gsap.to(flair, {
        scale: 1,
        duration: 0.4,
        ease: "power2.out"
      });

    });

    // Mouse leave
    button.addEventListener("mouseleave", () => {

      gsap.to(flair, {
        scale: 0,
        duration: 0.4,
        ease: "power2.out"
      });

    });

  </script>
</body>
</html>