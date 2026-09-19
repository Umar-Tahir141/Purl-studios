<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  @vite(['resources/css/gallery.css'])
  
    @include('partials.seo', [
        'metaTitle' => "Portfolio — Garments We Have Produced | Purl Studios",
        'metaDescription' => "A look at garments produced through the Purl Studios network: t-shirts, hoodies, denim, knitwear and activewear made for independent fashion brands.",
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

  @vite(['resources/js/gallery.js'])
</body>
</html>