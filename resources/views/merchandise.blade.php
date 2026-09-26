<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet" />

@vite(['resources/css/merchandise.css'])
    @include('partials.seo', [
        'metaTitle' => "Custom Branded Merchandise, Low MOQ 50 | Purl Studios",
        'metaDescription' => "Custom merch for brands, cafes, studios and teams — t-shirts, hoodies, caps and accessories produced in small batches with no wasted inventory.",
        'metaImage' => 'images/premium-white-tshirt-blank-mockup.png',
    ])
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
        <img fetchpriority="high" decoding="async" src={{ asset('images/premium-white-tshirt-blank-mockup.webp') }} alt="Premium white t-shirt" style="border-radius:8px;object-fit:cover;aspect-ratio:3/4;width:100%;max-width:360px;">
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
                    <img loading="lazy" decoding="async" src={{ asset('images/pr-1.webp') }} alt="Custom branded merchandise produced by Purl Studios" style="width:100%;height:100%;aspect-ratio:1/2;object-fit:contain;display:block;">
                </div>
                <!-- top right -->
                <div style="border-radius:10px; overflow:hidden; background:rgba(255,255,255,.1);">
                    <img loading="lazy" decoding="async" src={{ asset('images/pr-2.webp') }} alt="Custom branded merchandise produced by Purl Studios" style="width:100%;aspect-ratio:1/1;object-fit:cover;display:block;">
                </div>
                <!-- bottom right -->
                <div style="border-radius:10px; overflow:hidden; background:rgba(255,255,255,.1);">
                    <img loading="lazy" decoding="async" src={{ asset('images/pr-3.webp') }} alt="Custom branded merchandise produced by Purl Studios" style="width:100%;aspect-ratio:1/1;object-fit:cover;display:block;">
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

     @vite(['resources/js/merchandise.js'])
</body>
</html>
