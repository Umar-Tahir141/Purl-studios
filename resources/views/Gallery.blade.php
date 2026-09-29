<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  @vite(['resources/css/gallery.css'])
  
    @include('partials.seo', [
        'metaTitle' => "Streetwear & Apparel Portfolio in Pakistan | Purl Studios",
        'metaDescription' => "Custom streetwear made in Pakistan for independent brands: t-shirts, hoodies, knitwear, activewear and trims, from 50 pieces.",
        'metaImage' => 'images/denim-gallery.png',
    ])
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
    <div class="container container--wide">
      <h2 class="section-title">Cut &amp; Sew</h2>
      <p class="section-sub">The jersey, interlock, pique and performance fabrics we cut and sew into t-shirts, hoodies and custom streetwear.</p>
      <div class="gallery-grid gallery-grid--square">
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Single Jersey" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/cut-and-sew/single-jersey-knit-fabric.webp') }}" alt="Grey single jersey knit fabric used for custom t-shirts" width="800" height="703" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Cut &amp; Sew</span><h3>Single Jersey</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Jersey</span><p class="gallery-meta-title">Single Jersey</p><p>Lightweight knit for tees and tops</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Interlock Knit" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/cut-and-sew/interlock-knit-fabric.webp') }}" alt="Pink interlock knit fabric with a pinked edge for cut and sew garments" width="800" height="874" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Cut &amp; Sew</span><h3>Interlock Knit</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Knit Fabric</span><p class="gallery-meta-title">Interlock Knit</p><p>Smooth double knit for tees and polos</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Piqué Knit" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/cut-and-sew/pique-knit-fabric.webp') }}" alt="Beige pique knit fabric for custom polo shirts" width="800" height="703" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Cut &amp; Sew</span><h3>Piqu&eacute; Knit</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Knit Fabric</span><p class="gallery-meta-title">Piqu&eacute; Knit</p><p>Textured knit for polo shirts</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Jacquard Knit" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/cut-and-sew/jacquard-knit-fabric.webp') }}" alt="Olive green jacquard knit fabric with a woven geometric pattern" width="800" height="704" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Cut &amp; Sew</span><h3>Jacquard Knit</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Knit Fabric</span><p class="gallery-meta-title">Jacquard Knit</p><p>Patterned knit for statement pieces</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Athletic Mesh" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/cut-and-sew/athletic-mesh-fabric.webp') }}" alt="White athletic mesh fabric for breathable sportswear" width="800" height="704" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Cut &amp; Sew</span><h3>Athletic Mesh</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Performance</span><p class="gallery-meta-title">Athletic Mesh</p><p>Breathable mesh for sportswear panels</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Polyester" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/cut-and-sew/polyester-performance-fabric.webp') }}" alt="Grey polyester fabric for activewear and performance garments" width="800" height="704" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Cut &amp; Sew</span><h3>Polyester</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Performance</span><p class="gallery-meta-title">Polyester</p><p>Durable, quick-dry synthetic</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Poly-Cotton Blend" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/cut-and-sew/polyester-cotton-blend-fabric.webp') }}" alt="Cream polyester cotton blend fabric for hoodies and sweatshirts" width="800" height="704" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Cut &amp; Sew</span><h3>Poly-Cotton Blend</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Blends</span><p class="gallery-meta-title">Poly-Cotton Blend</p><p>Soft, easy-care everyday fabric</p></div>
        </article>
      </div>
    </div>
  </section>

  <!-- KNITWEAR -->
  <section class="category-section" id="knitwear">
    <div class="container container--wide">
      <h2 class="section-title">Knitwear</h2>
      <p class="section-sub">Fine gauge sweaters, cardigans, and seamless knit pieces.</p>
      <div class="gallery-grid gallery-grid--tall">
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Merino Crewneck" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/knitwear/merino-crew-neck-sweater.webp') }}" alt="Purple merino wool crew neck sweater knitted by Purl Studios" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Merino Crewneck</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sweaters</span><p class="gallery-meta-title">Merino Crewneck</p><p>Fine-gauge merino wool</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Cashmere Blend" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/knitwear/cashmere-blend-sweater.webp') }}" alt="Beige cashmere blend crew neck sweater with ribbed trims" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Cashmere Blend</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sweaters</span><p class="gallery-meta-title">Cashmere Blend</p><p>Soft-touch, ribbed trims</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Knit Cardigan" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/knitwear/knit-cardigan.webp') }}" alt="Brown knit cardigan with a button front and ribbed cuffs" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Knit Cardigan</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Cardigans</span><p class="gallery-meta-title">Knit Cardigan</p><p>Button front, ribbed trims</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Knit Polo" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/knitwear/knit-polo-shirt.webp') }}" alt="Mauve textured knit polo shirt with a three-button placket" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Knit Polo</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Polos</span><p class="gallery-meta-title">Knit Polo</p><p>Textured knit, 3-button placket</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Seamless Rib Top" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/knitwear/seamless-rib-knit-top.webp') }}" alt="Brown seamless rib knit long sleeve top" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Seamless Rib Top</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Seamless</span><p class="gallery-meta-title">Seamless Rib Top</p><p>Whole-garment rib knit</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Mock Neck" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/knitwear/mock-neck-sweater.webp') }}" alt="Dusty pink mock neck knit sweater" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Mock Neck</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sweaters</span><p class="gallery-meta-title">Mock Neck</p><p>Fine knit, mock collar</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Turtleneck" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/knitwear/turtleneck-sweater.webp') }}" alt="Grey ribbed turtleneck sweater" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Turtleneck</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sweaters</span><p class="gallery-meta-title">Turtleneck</p><p>Ribbed roll neck</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Cable Knit Vest" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/knitwear/cable-knit-sweater-vest.webp') }}" alt="Grey cable knit V-neck sweater vest" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Knitwear</span><h3>Cable Knit Vest</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Vests</span><p class="gallery-meta-title">Cable Knit Vest</p><p>Cable knit, V-neck</p></div>
        </article>
      </div>
    </div>
  </section>

  <!-- ACTIVEWEAR -->
  <section class="category-section" id="activewear">
    <div class="container container--wide">
      <h2 class="section-title">Activewear</h2>
      <p class="section-sub">Performance fabrics, compression fits, and moisture-wicking layers.</p>
      <div class="gallery-grid gallery-grid--tall">
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Seamless Leggings" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/seamless-leggings.webp') }}" alt="Purple seamless compression leggings" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Seamless Leggings</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Leggings</span><p class="gallery-meta-title">Seamless Leggings</p><p>Compressive, moisture-wicking</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Compression Set" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/compression-set.webp') }}" alt="Charcoal compression t-shirt and compression shorts set" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Compression Set</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sets</span><p class="gallery-meta-title">Compression Set</p><p>4-way stretch, flatlock seams</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Running Shorts" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/running-shorts.webp') }}" alt="Brown running shorts with a drawcord waist" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Running Shorts</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Shorts</span><p class="gallery-meta-title">Running Shorts</p><p>Drawcord waist, lightweight shell</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Sports Bra" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/sports-bra.webp') }}" alt="Mauve racerback sports bra" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Sports Bra</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bras</span><p class="gallery-meta-title">Sports Bra</p><p>Racerback, high support</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Training Top" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/training-top.webp') }}" alt="Beige raglan sleeve training t-shirt" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Training Top</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Tops</span><p class="gallery-meta-title">Training Top</p><p>Raglan sleeves, quick-dry</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Track Pants" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/track-pants.webp') }}" alt="Beige track pants with a drawcord waist" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Track Pants</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Bottoms</span><p class="gallery-meta-title">Track Pants</p><p>Relaxed fit, drawcord waist</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Zip-Up Track Jacket" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/zip-up-track-jacket.webp') }}" alt="Tan full-zip track jacket with a stand collar" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Zip-Up Track Jacket</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Outerwear</span><p class="gallery-meta-title">Zip-Up Track Jacket</p><p>Full zip, stand collar</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Athletic Hoodie" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/athletic-hoodie.webp') }}" alt="Blue athletic pullover hoodie with a kangaroo pocket" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Athletic Hoodie</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Hoodies</span><p class="gallery-meta-title">Athletic Hoodie</p><p>Brushed fleece, kangaroo pocket</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Training Set" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/activewear/training-tee-and-shorts-set.webp') }}" alt="Charcoal training t-shirt and shorts set" width="800" height="1067" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Activewear</span><h3>Training Set</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Sets</span><p class="gallery-meta-title">Training Set</p><p>Moisture-wicking tee and shorts</p></div>
        </article>
      </div>
    </div>
  </section>

  <!-- ACCESSORIES -->
  <section class="category-section" id="accessories">
    <div class="container container--wide">
      <h2 class="section-title">Accessories</h2>
      <p class="section-sub">Zippers, buttons, drawcords and brand badges sourced to the same standard as our apparel.</p>
      <div class="gallery-grid gallery-grid--wide">
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Garment Zippers" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/accessories/garment-zippers.webp') }}" alt="Assorted metal, nylon and plastic garment zippers" width="960" height="640" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Garment Zippers</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Zippers</span><p class="gallery-meta-title">Garment Zippers</p><p>Metal, nylon and plastic teeth</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Zipper Pullers" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/accessories/zipper-pullers.webp') }}" alt="Assorted rubber, cord and metal zipper pullers" width="960" height="640" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Zipper Pullers</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Trims</span><p class="gallery-meta-title">Zipper Pullers</p><p>Rubber, cord and metal pullers</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Antique Metal Buttons" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/accessories/antique-metal-buttons.webp') }}" alt="Antique brass and gunmetal four-hole metal buttons" width="960" height="640" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Antique Metal Buttons</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Buttons</span><p class="gallery-meta-title">Antique Metal Buttons</p><p>Brass and gunmetal finishes</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Draw Cords" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/accessories/drawcords.webp') }}" alt="Assorted flat and round hoodie drawcords in multiple colours" width="960" height="640" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Draw Cords</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Cords</span><p class="gallery-meta-title">Draw Cords</p><p>Flat and round, custom tipped</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Drawcord Tips" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/accessories/drawcord-tips.webp') }}" alt="Metal and plastic drawcord tips in assorted colours" width="960" height="640" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Drawcord Tips</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Trims</span><p class="gallery-meta-title">Drawcord Tips</p><p>Metal and plastic aglets</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Fabric Badges" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/accessories/woven-fabric-badges.webp') }}" alt="Assorted woven and printed fabric brand badges" width="960" height="640" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Fabric Badges</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Labels</span><p class="gallery-meta-title">Fabric Badges</p><p>Woven and printed brand badges</p></div>
        </article>
        <article class="gallery-item" tabindex="0" role="button" aria-label="View Rubber Badges" onclick="openLightbox(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(this)}">
          <figure>
            <img src="{{ asset('images/gallery/accessories/rubber-badges.webp') }}" alt="Raised rubber PVC brand badges for apparel" width="960" height="640" loading="lazy" decoding="async" />
            <div class="gallery-overlay"><span>Accessories</span><h3>Rubber Badges</h3></div>
          </figure>
          <div class="gallery-meta"><span class="tag">Labels</span><p class="gallery-meta-title">Rubber Badges</p><p>Raised PVC brand patches</p></div>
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
      <img id="lightboxImg" src="" alt="Purl Studios gallery garment preview" />
      <div class="lightbox-meta">
        <span class="lightbox-tag" id="lightboxTag"></span>
        <p class="lightbox-title" id="lightboxTitle"></p>
        <p class="lightbox-desc" id="lightboxDesc"></p>
      </div>
    </div>
  </div>

  @vite(['resources/js/gallery.js'])
</body>
</html>