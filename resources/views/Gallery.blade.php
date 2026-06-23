<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Purl Studios | Clothing Manufacturing Portfolio</title>
  <meta name="description" content="Explore the Purl Studios portfolio. Premium apparel manufacturing for brands worldwide." />
  
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    *, *::before, *::after {
      margin: 0; padding: 0; box-sizing: border-box;
    }

    :root {
      --purple:       #550273;
      --purple-deep:  #3a0152;
      --purple-light: #844986;
      --white:        #ffffff;
      --off-white:    #faf9f6;
      --charcoal:     #1a0a22;
      --charcoal-mid: #2e1a3a;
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
      line-height: 1.6;
    }

    img { display: block; max-width: 100%; }
    ul  { list-style: none; }
    a   { color: inherit; text-decoration: none; }

    h1, h2, h3 {
      font-family: 'Poppins', sans-serif !important;
      font-weight: 600;
      line-height: 1.2;
      color: var(--charcoal);
    }

    .container {
      width: 90%;
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 40px;
    }

    
    /* ─── HERO ─── */
    .hero {
      background: var(--white);
      padding: 80px 0 60px;
      
    }

    .hero .container{
      padding-top: 5rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .hero h1 {
      font-size: 48px;
      letter-spacing: -0.03em;
      color: var(--charcoal);
      line-height: 58px;
    }

    .hero p {
      font-size: 18px;
      color: var(--text-mid);
      width:50%;
      line-height: 1.7;
    }

    /* ─── CATEGORY PILL BUTTONS ─── */
    .section-nav2 {
      padding: 20px 0 40px;
      position: relative;
      z-index: 90;
      
    }

    .pill-row {
      display: flex;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
    }

    .pill-btn {
      display: inline-block;
      padding: 14px 36px;
      border-radius: 100px;
      background: var(--purple);
      color: var(--white);
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      font-weight: 500;
      letter-spacing: 0.02em;
      border: 2px solid var(--purple);
      cursor: pointer;
      transition: all 0.25s ease;
      text-align: center;
      white-space: nowrap;
    }

    .pill-btn:hover {
      background: var(--white);
      color: var(--purple);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(85, 2, 115, 0.15);
    }

    /* ─── GALLERY SECTIONS ─── */
    .category-section {
      padding: 60px 0;
      background: var(--white);
    }

    .category-section:nth-child(even) {
      background: var(--off-white);
    }

    .section-title {
      font-size: 28px;
      margin-bottom: 8px;
      color: var(--charcoal);
      text-align: center;
    }

    .section-sub {
      color: var(--text-soft);
      font-size: 15px;
      margin-bottom: 40px;
      text-align: center;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 28px;
    }

    .gallery-item {
      background: var(--white);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(26,10,34,0.06);
      transition: transform 0.35s ease, box-shadow 0.35s ease;
      cursor: pointer;
    }

    .gallery-item:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(26,10,34,0.12);
    }

    .gallery-item figure {
      position: relative;
      overflow: hidden;
      aspect-ratio: 3/3;
      background: var(--charcoal-mid);
    }

    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .gallery-item:hover img { transform: scale(1.05); }

    .gallery-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(26,10,34,0.8) 0%, transparent 60%);
      opacity: 0;
      transition: opacity 0.35s ease;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 24px;
      color: var(--white);
    }

    .gallery-item:hover .gallery-overlay { opacity: 1; }

    .gallery-overlay span {
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--white);
      opacity: 0.9;
      margin-bottom: 4px;
    }

    .gallery-overlay h3 {
      font-size: 18px;
      color: var(--white);
      font-weight: 600;
    }

    .gallery-meta {
      padding: 20px 24px 24px;
      display: none;
    }

    .gallery-meta .tag {
      display: inline-block;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--purple);
      background: rgba(85,2,115,0.08);
      padding: 4px 12px;
      border-radius: 100px;
      margin-bottom: 10px;
    }

    .gallery-meta h3 {
      font-size: 16px;
      color: var(--charcoal);
      margin-bottom: 6px;
    }

    .gallery-meta p {
      font-size: 13px;
      color: var(--text-soft);
    }

    /* ─── FACTORIES SECTION ─── */
    .factories-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .factory-card {
      background: var(--white);
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: 36px;
      text-align: center;
      transition: all 0.3s ease;
    }

    .factory-card:hover {
      border-color: var(--purple-light);
      box-shadow: 0 12px 30px rgba(85,2,115,0.08);
      transform: translateY(-4px);
    }

    .factory-icon {
      width: 60px;
      height: 60px;
      margin: 0 auto 20px;
      background: var(--purple);
      color: var(--white);
      border-radius: 50%;
      display: grid;
      place-items: center;
      font-size: 22px;
    }

    .factory-card h3 {
      font-size: 18px;
      margin-bottom: 10px;
    }

    .factory-card p {
      font-size: 14px;
      color: var(--text-soft);
      line-height: 1.6;
    }

    /* ─── CTA ─── */
    .cta {
      padding: 80px 0;
      background: var(--purple);
      text-align: center;
      color: var(--white);
    }

    .cta h2 {
      font-size: clamp(26px, 3vw, 38px);
      margin-bottom: 16px;
      color: var(--white);
    }

    .cta p {
      opacity: 0.9;
      max-width: 560px;
      margin: 0 auto 28px;
      font-size: 16px;
    }

    .btn-white {
      display: inline-block;
      padding: 14px 36px;
      border-radius: 100px;
      background: var(--white);
      color: var(--purple);
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      font-size: 14px;
      border: 2px solid var(--white);
      transition: all 0.25s ease;
    }

    .btn-white:hover {
      background: transparent;
      color: var(--white);
    }

    /* ─── FOOTER ─── */
    .site-footer {
      background: var(--charcoal);
      color: var(--white);
      padding: 60px 0 32px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 60px;
      margin-bottom: 48px;
    }

    .footer-brand .logo {
      color: var(--white);
      margin-bottom: 16px;
      display: inline-block;
    }

    .footer-brand p {
      color: var(--text-soft);
      font-size: 14px;
      line-height: 1.7;
      max-width: 320px;
    }

    .footer-col h4 {
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--white);
      margin-bottom: 20px;
    }

    .footer-col a {
      display: block;
      color: var(--text-soft);
      font-size: 14px;
      margin-bottom: 12px;
      transition: color 0.2s;
    }

    .footer-col a:hover { color: var(--white); }

    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.08);
      padding-top: 28px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      color: var(--text-soft);
    }

    .socials {
      display: flex;
      gap: 12px;
    }

    .socials a {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 1px solid rgba(255,255,255,0.12);
      display: grid;
      place-items: center;
      color: var(--white);
      font-size: 13px;
      transition: all 0.3s;
    }

    .socials a:hover {
      background: var(--purple);
      border-color: var(--purple);
    }

    /* ─── LIGHTBOX ─── */
    .lightbox {
      position: fixed;
      inset: 0;
      background: rgba(26,10,34,0.95);
      z-index: 200;
      display: none;
      place-items: center;
      padding: 40px;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .lightbox.active {
      display: grid;
      opacity: 1;
    }

    .lightbox-inner {
      position: relative;
      max-width: 900px;
      width: 100%;
      text-align: center;
    }

    .lightbox img {
      max-height: 380px;
      width: auto;
      margin: 0 auto;
      border-radius: 12px;
      box-shadow: 0 30px 80px rgba(0,0,0,0.4);
    }

     .lightbox-meta {
      margin-top: 20px;
      text-align: center;
    }

    .lightbox-tag {
      display: inline-block;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--cream);
      background: rgba(255,255,255,0.1);
      padding: 6px 14px;
      border-radius: 100px;
      margin-bottom: 10px;
      border: 1px solid rgba(255,255,255,0.15);
      color: var(--white);
    }

    .lightbox-title {
      font-family: 'Poppins', sans-serif;
      font-size: 18px;
      font-weight: 600;
      color: var(--white);
      margin-bottom: 8px;
    }

    .lightbox-desc {
      font-size: 14px;
      color: rgba(255,255,255,0.75);
      max-width: 500px;
      margin: 0 auto;
      line-height: 1.5;
    }

    .lightbox-caption {
      color: var(--white);
      margin-top: 20px;
      font-family: 'Poppins', sans-serif;
      font-size: 18px;
    }

    .lightbox-close {
      position: absolute;
      top: -48px;
      right: 0;
      background: none;
      border: none;
      color: var(--white);
      font-size: 28px;
      cursor: pointer;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      transition: background 0.2s;
    }

    .desk-only{
        display:block !important;
    }

    .lightbox-close:hover { background: rgba(255,255,255,0.1); }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 1024px) {
      .gallery-grid { grid-template-columns: repeat(4, 1fr); }
      .factories-grid { grid-template-columns: repeat(2, 1fr); }
      .footer-grid { grid-template-columns: 1fr 1fr; }
      .gallery-meta{display:none}
    }

    @media (max-width: 768px) {
      .nav-desktop { display: none; }
      .mobile-toggle { display: block; }
      .gallery-grid { grid-template-columns: repeat(4, 1fr); }
      .gallery-meta{display:none}
      .factories-grid { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr; gap: 36px; }
      .footer-bottom { flex-direction: column; gap: 16px; text-align: center; }
      .pill-row { gap: 10px; }
      .pill-btn { padding: 12px 24px; font-size: 13px; }
      .section-nav { top: 72px; }

      .hero{
        padding-top: 0 !important;
        padding-bottom: 10px !important;
      }
        .hero .container{
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-direction: column;
      padding-left: 5px;
      padding-right: 5px; 
    }

    .desk-only{
        display:none !important;
    }

    .hero h1 {
      font-size: 26px;
      letter-spacing: -0.03em;
      color: var(--charcoal);
      line-height: 1.1;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 16px;
      color: var(--text-mid);
      width:100%;
      line-height: 1.7;
    }

    .pill-row{
    display: grid;
    grid-template-columns: repeat(3, auto);
    gap: 12px;
    justify-content: center;
}

.fact-p{
    padding: 0 !important;
}

    }
  </style>
</head>
<body>

  <!-- ============ NAVBAR ============ -->
     @include('partials.navbar')

  

  <!-- HERO -->
  <section class="hero">
    <div class="container">
      <h1>Purlstudios <br class="desk-only"> Gallery</h1>
      <p>Explore the Purl Studios gallery to see garments we've produced for brands worldwide. Use these references as inspiration to create your own custom clothing collections.</p>
    </div>
  </section>

  <!-- CATEGORY PILLS -->
  <nav class="section-nav2" style="background-color: transparent !important;">
    <div class="container">
      <div class="pill-row">
        <a href="#cut-sew" class="pill-btn">Cut & Sew</a>
        <a href="#knitwear" class="pill-btn">Knitwear</a>
        <a href="#activewear" class="pill-btn">Activewear</a>
        <a href="#accessories" class="pill-btn">Accessories</a>
        <a href="#factories" class="pill-btn">Factories</a>
      </div>
    </div>
  </nav>

  <!-- CUT & SEW -->
  <section class="category-section" id="cut-sew">
    <div class="container" style="max-width: 100%; width:95%; padding:5px !important">
      <h2 class="section-title">Cut & Sew</h2>
      <p class="section-sub">T-shirts, hoodies, and custom streetwear manufactured with precision.</p>
      <div class="gallery-grid">
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Oversized+Tee" alt="Oversized T-Shirt" />
            <div class="gallery-overlay"><span>Cut & Sew</span><h3>Oversized Vintage Tee</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">T-Shirts</span><h3>Oversized Vintage Tee</h3><p>Heavyweight cotton, garment dyed</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/3a0152/ffffff?text=French+Terry" alt="French Terry Hoodie" />
            <div class="gallery-overlay"><span>Cut & Sew</span><h3>French Terry Hoodie</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Hoodies</span><h3>French Terry Hoodie</h3><p>450gsm brushed interior</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/550273/ffffff?text=Washed+Tee" alt="Washed Tee" />
            <div class="gallery-overlay"><span>Cut & Sew</span><h3>Vintage Wash Tee</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">T-Shirts</span><h3>Vintage Wash Tee</h3><p>Enzyme wash, distressed hem</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/1a0a22/ffffff?text=Zip+Fleece" alt="Zip Fleece" />
            <div class="gallery-overlay"><span>Cut & Sew</span><h3>Zip Fleece Jacket</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Outerwear</span><h3>Zip Fleece Jacket</h3><p>Polar lining, YKK hardware</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/844986/ffffff?text=Longsleeve" alt="Longsleeve" />
            <div class="gallery-overlay"><span>Cut & Sew</span><h3>Heavy Longsleeve</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">T-Shirts</span><h3>Heavy Longsleeve</h3><p>240gsm ring-spun cotton</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Cargo+Pants" alt="Cargo Pants" />
            <div class="gallery-overlay"><span>Cut & Sew</span><h3>Technical Cargo</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bottoms</span><h3>Technical Cargo</h3><p>Double knee, bar-tacked seams</p></div>
        </article>
         <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/844986/ffffff?text=Longsleeve" alt="Longsleeve" />
            <div class="gallery-overlay"><span>Cut & Sew</span><h3>Heavy Longsleeve</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">T-Shirts</span><h3>Heavy Longsleeve</h3><p>240gsm ring-spun cotton</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Cargo+Pants" alt="Cargo Pants" />
            <div class="gallery-overlay"><span>Cut & Sew</span><h3>Technical Cargo</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bottoms</span><h3>Technical Cargo</h3><p>Double knee, bar-tacked seams</p></div>
        </article>
      </div>
    </div>
  </section>

  <!-- KNITWEAR -->
  <section class="category-section" id="knitwear" >
    <div class="container" style="max-width: 100%; width:95%; padding:5px !important">
      <h2 class="section-title">Knitwear</h2>
      <p class="section-sub">Fine gauge sweaters, cardigans, and seamless knit pieces.</p>
      <div class="gallery-grid">
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/3a0152/ffffff?text=Merino+Crew" alt="Merino Crewneck" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Merino Crewneck</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sweaters</span><h3>Merino Crewneck</h3><p>18-gauge fine knit</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/550273/ffffff?text=Cashmere+Blend" alt="Cashmere Blend" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Cashmere Blend</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sweaters</span><h3>Cashmere Blend</h3><p>Soft-touch, ribbed trims</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/1a0a22/ffffff?text=Cardigan" alt="Cardigan" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Chunky Cardigan</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Cardigans</span><h3>Chunky Cardigan</h3><p>5-gauge wool blend</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/844986/ffffff?text=Knit+Polo" alt="Knit Polo" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Knit Polo</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Polos</span><h3>Knit Polo</h3><p>12-gauge cotton-silk</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Seamless+Top" alt="Seamless Top" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Seamless Tank</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Seamless</span><h3>Seamless Tank</h3><p>Whole-garment construction</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/3a0152/ffffff?text=Mock+Neck" alt="Mock Neck" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Mock Neck</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sweaters</span><h3>Mock Neck</h3><p>Merino wool, tubular knit</p></div>
        </article>
         <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Seamless+Top" alt="Seamless Top" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Seamless Tank</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Seamless</span><h3>Seamless Tank</h3><p>Whole-garment construction</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/3a0152/ffffff?text=Mock+Neck" alt="Mock Neck" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Mock Neck</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sweaters</span><h3>Mock Neck</h3><p>Merino wool, tubular knit</p></div>
        </article>
      </div>
    </div>
  </section>

  <!-- ACTIVEWEAR -->
  <section class="category-section" id="activewear" >
    <div class="container" style="max-width: 100%; width:95%; padding:5px !important">
      <h2 class="section-title">Activewear</h2>
      <p class="section-sub">Performance fabrics, compression fits, and moisture-wicking layers.</p>
      <div class="gallery-grid">
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/550273/ffffff?text=Seamless+Leggings" alt="Seamless Leggings" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Seamless Leggings</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Leggings</span><h3>Seamless Leggings</h3><p>Compressive, moisture-wicking</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/1a0a22/ffffff?text=Compression+Set" alt="Compression Set" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Compression Set</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sets</span><h3>Compression Set</h3><p>4-way stretch, flatlock seams</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Running+Shorts" alt="Running Shorts" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Running Shorts</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Shorts</span><h3>Running Shorts</h3><p>Liner brief, laser-cut hem</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/844986/ffffff?text=Sports+Bra" alt="Sports Bra" />
            <div class="gallery-overlay"><span>Activewear</span><h3>High-Impact Bra</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bras</span><h3>High-Impact Bra</h3><p>Power mesh, bonded edges</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/3a0152/ffffff?text=Training+Top" alt="Training Top" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Training Top</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Tops</span><h3>Training Top</h3><p>Perforated back panel</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/550273/ffffff?text=Track+Pants" alt="Track Pants" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Tapered Track Pants</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bottoms</span><h3>Tapered Track Pants</h3><p>Brushed fleece, zip cuffs</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/3a0152/ffffff?text=Training+Top" alt="Training Top" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Training Top</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Tops</span><h3>Training Top</h3><p>Perforated back panel</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/550273/ffffff?text=Track+Pants" alt="Track Pants" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Tapered Track Pants</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bottoms</span><h3>Tapered Track Pants</h3><p>Brushed fleece, zip cuffs</p></div>
        </article>
      </div>
    </div>
  </section>

  <!-- ACCESSORIES -->
  <section class="category-section" id="accessories" style="max-width: 100%; width:95%; padding:5px !important">
    <div class="container" style="max-width: 100%; width:95%; padding:5px !important">
      <h2 class="section-title">Accessories</h2>
      <p class="section-sub">Bags, caps, and finishing touches produced to the same standard as our apparel.</p>
      <div class="gallery-grid">
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Canvas+Tote" alt="Canvas Tote" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Canvas Tote</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bags</span><h3>Canvas Tote</h3><p>14oz organic cotton</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/1a0a22/ffffff?text=Woven+Cap" alt="Woven Cap" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Woven Label Cap</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Headwear</span><h3>Woven Label Cap</h3><p>6-panel twill, custom label</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/3a0152/ffffff?text=Bucket+Hat" alt="Bucket Hat" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Reversible Bucket</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Headwear</span><h3>Reversible Bucket</h3><p>Printed nylon, mesh lining</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/550273/ffffff?text=Duffel+Bag" alt="Duffel Bag" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Technical Duffel</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bags</span><h3>Technical Duffel</h3><p>Water-resistant tarpaulin</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/844986/ffffff?text=Scarf" alt="Scarf" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Jacquard Scarf</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Winter</span><h3>Jacquard Scarf</h3><p>Merino-acrylic blend</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Crossbody" alt="Crossbody" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Mini Crossbody</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bags</span><h3>Mini Crossbody</h3><p>Recycled ripstop</p></div>
        </article>
         <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/844986/ffffff?text=Scarf" alt="Scarf" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Jacquard Scarf</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Winter</span><h3>Jacquard Scarf</h3><p>Merino-acrylic blend</p></div>
        </article>
        <article class="gallery-item" onclick="openLightbox(this)">
          <figure>
            <img src="https://placehold.co/600x800/2e1a3a/ffffff?text=Crossbody" alt="Crossbody" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Mini Crossbody</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bags</span><h3>Mini Crossbody</h3><p>Recycled ripstop</p></div>
        </article>
      </div>
    </div>
  </section>

  <!-- FACTORIES -->
  <section class="category-section" id="factories">
    <div class="container fact-p">
      <h2 class="section-title">Factories</h2>
      <p class="section-sub">Our vetted manufacturing network built on transparency, capacity, and craft.</p>
      <div class="factories-grid">
        <div class="factory-card">
          <div class="factory-icon"><i class="fas fa-cut"></i></div>
          <h3>Cut & Sew Unit</h3>
          <p>Portugal-based CMT facility specializing in premium jersey and woven garments with small minimums.</p>
        </div>
        <div class="factory-card">
          <div class="factory-icon"><i class="fas fa-temperature-low"></i></div>
          <h3>Knitwear Mill</h3>
          <p>Italian and Portuguese knitwear partners offering 5-gauge to 18-gauge production and fully fashioned seams.</p>
        </div>
        <div class="factory-card">
          <div class="factory-icon"><i class="fas fa-running"></i></div>
          <h3>Activewear Lab</h3>
          <p>Technical sportswear factory with seamless knitting, bonding, and four-way stretch fabrication.</p>
        </div>
        <div class="factory-card">
          <div class="factory-icon"><i class="fas fa-paint-brush"></i></div>
          <h3>Dye & Wash House</h3>
          <p>GOTS-certified dyeing, garment washing, enzyme treatments, and vintage finishing.</p>
        </div>
        <div class="factory-card">
          <div class="factory-icon"><i class="fas fa-print"></i></div>
          <h3>Print & Embroidery</h3>
          <p>Screen print, DTG, heat transfer, and high-density embroidery with color matching.</p>
        </div>
        <div class="factory-card">
          <div class="factory-icon"><i class="fas fa-box-open"></i></div>
          <h3>Packaging Studio</h3>
          <p>Custom polybags, hangtags, woven labels, and retail-ready packaging fulfillment.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ CTA ROW ============ -->
     @include('partials.cta-row')

  <!-- ============ FOOTER ============ -->
    <!-- ========= Php partials footer =========== -->
     @include('partials.footer')

   <!-- LIGHTBOX -->
  <div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
    <div class="lightbox-inner">
      <button class="lightbox-close" onclick="closeLightbox(event)"><i class="fas fa-times"></i></button>
      <img id="lightboxImg" src="" alt="" />
      <div class="lightbox-meta">
        <span class="lightbox-tag" id="lightboxTag"></span>
        <h3 class="lightbox-title" id="lightboxTitle"></h3>
        <p class="lightbox-desc" id="lightboxDesc"></p>
      </div>
    </div>
  </div>

  <script>
    function toggleMobileNav() {
      document.getElementById('mobileNav').classList.toggle('active');
    }

    function openLightbox(el) {
      const img = el.querySelector('img').src;
      const tag = el.querySelector('.gallery-meta .tag').textContent;
      const title = el.querySelector('.gallery-meta h3').textContent;
      const desc = el.querySelector('.gallery-meta p').textContent;

      document.getElementById('lightboxImg').src = img;
      document.getElementById('lightboxTag').textContent = tag;
      document.getElementById('lightboxTitle').textContent = title;
      document.getElementById('lightboxDesc').textContent = desc;

      document.getElementById('lightbox').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox(e) {
      if (e.target.id === 'lightbox' || e.target.closest('.lightbox-close')) {
        document.getElementById('lightbox').classList.remove('active');
        document.body.style.overflow = '';
      }
    }
  </script>
</body>
</html>