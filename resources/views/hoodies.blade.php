<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @include('partials.seo', [
        'metaTitle' => "Custom Hoodie & Sweatshirt Manufacturing | Purl Studios",
        'metaDescription' => "Custom hoodies and sweatshirts made to your specification — French terry, fleece and heavyweight knits with embroidery, prints and custom trims. Low MOQ.",
        'metaImage' => 'images/hoodie-right.png',
    ])
    @vite(['resources/css/hoodies.css'])
</head>

<body>
<!-- =============== Css file include ============= -->

<!-- ============ NAVBAR ============ -->
 @include('partials.navbar')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
   


<!-- ══════════════════════════════════════
     1. PAGE HERO
══════════════════════════════════════ -->
<section class="pg-hero">
    <div class="ps-container">
        <h1>Your Hoodie. Made in Pakistan.</h1>
        <p>Manufacture your Hoodie or Sweatshirt from the ground up with a low <span class="highlight">minimum of just 50 pieces.</span></p>
    </div>
</section>

<!-- ══════════════════════════════════════
     2. CONTINUOUS AUTO-SCROLL PHOTO STRIP
══════════════════════════════════════ -->
<div class="photo-strip-wrap" aria-hidden="true">
    <div class="photo-strip-track" id="photoTrack">
        <!-- Original set -->
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 1"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 2"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 3"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 4"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 5"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 6"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 7"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 8"></div>
        <!-- Duplicate for seamless loop -->
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 1"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 2"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 3"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 4"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 5"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 6"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 7"></div>
        <div class="strip-item"><img src={{ asset('images/dummy-image.png') }} alt="Custom hoodie manufactured by Purl Studios, style 8"></div>
    </div>
</div>

<!-- ══════════════════════════════════════
     3. FULL CREATIVE CONTROL
══════════════════════════════════════ -->
<section class="creative-control">
    <div class="ps-container">
        <h2>Full Creative Control.</h2>
        <p><span class="highlight">Decide every detail</span> of your Hoodie, from custom cut to fabric, stitching technique, dye, print, embroidery, and labelling. Here is a detailed document of <span class="highlight">all the manufacturing capabilities</span> we offer:</p>
        <a href="#" class="button btn-purple">
            <span class="button__flair"></span>
            <span class="button__label">Manufacturing Capabilities</span>
        </a>
    </div>
</section>

<!-- ══════════════════════════════════════
     4. THREE FEATURE CARDS
══════════════════════════════════════ -->
<section class="feature-cards">
    <div class="ps-container">
        <div class="feature-cards-grid">

            <!-- Card 1 -->
            <div class="feature-card">
                <div class="feature-card-bg">
                    <img src={{ asset('images/dummy-image.png') }} alt="Best factories">
                </div>
                <div class="feature-card-body">
                    <h3>Manufactured in the Best Factories</h3>
                    <p>Your hoodies are crafted in the same factories trusted by the most luxury brands.</p>
                    <p>With an MOQ of just 50 pieces.</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="feature-card">
                <div class="feature-card-bg">
                    <img src={{ asset('images/dummy-image.png') }} alt="Quick lead times">
                </div>
                <div class="feature-card-body">
                    <h3>Quick lead times</h3>
                    <p>Bulk production: 5–7 weeks</p>
                    <p>Physical sampling: 5–7 weeks</p>
                    <p>Digital sampling: 1 week</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="feature-card">
                <div class="feature-card-bg">
                    <img src={{ asset('images/dummy-image.png') }} alt="Competitive prices">
                </div>
                <div class="feature-card-body">
                    <h3>Competitive prices</h3>
                    <p>Ranging from <span class="fc-hl">Rs 3,500–Rs 5,000</span> according to the degree of customisation.</p>
                    <p style="font-size:12px;opacity:.65;margin-top:6px">*for 100 pieces</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     5. START MANUFACTURING — 4 STEPS
══════════════════════════════════════ -->
<section class="steps-section">
    <div class="ps-container">

        <div class="steps-head">
            <h2>Start Manufacturing Hoodies Now.</h2>
            <div class="steps-head-right">
                <p>Simply follow the step-by-step guide.</p>
                <p>Be aware: low-quality or incomplete submissions may be rejected, delaying your order. <a href="#"><span class="highlight">Submit when you're ready.</span></a></p>
            </div>
        </div>

        <div class="steps-grid">

            <!-- Step 1 -->
            <div class="step-item">
                <div class="step-image step-ph-1">
                    <img src={{ asset('images/dummy-image.png') }} alt="Configure your hoodie">
                </div>
                <div class="step-num">1. Configure Your Hoodie</div>
                <p class="step-desc">Use our intuitive software, PurlOS, to define cut, materials, colors, and finishes.</p>
            </div>

            <!-- Step 2 -->
            <div class="step-item">
                <div class="step-image step-ph-2">
                    <img src={{ asset('images/dummy-image.png') }} alt="Submit your graphics">
                </div>
                <div class="step-num">2. Submit Your Graphics</div>
                <p class="step-desc">Upload your design elements using our streamlined tech pack illustrator template.</p>
            </div>

            <!-- Step 3 -->
            <div class="step-item">
                <div class="step-image step-ph-3">
                    <img src={{ asset('images/dummy-image.png') }} alt="Sampling">
                </div>
                <div class="step-num">3. Sampling</div>
                <p class="step-desc">We create a physical prototype to ensure every detail is perfect. <span class="step-hl">Sample cost – Rs 400.</span></p>
            </div>

            <!-- Step 4 -->
            <div class="step-item">
                <div class="step-image step-ph-4">
                    <img src={{ asset('images/dummy-image.png') }} alt="Production and delivery">
                </div>
                <div class="step-num">4. Production &amp; Delivery</div>
                <p class="step-desc">Once approved, your custom hoodies are manufactured with a lead time of 5–7 weeks. <span class="step-hl">Price Range – Rs 3,500–Rs 5,000</span></p>
            </div>

        </div>

        <!-- CTA row -->
        <div class="steps-cta-row">
            <div>
                <a href="#" class="button btn-outline-dark">
                    <span class="btn-circle-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M10 8.5l5 3.5-5 3.5V8.5z" fill="var(--ink)" stroke="none"/></svg>
                    </span>
                    <span class="button__flair"></span>
                    <span class="button__label">Start Production</span>
                </a>
            </div>
            <p class="steps-cta-text">If you already have a <strong><span class="highlight">production-ready tech pack</span></strong>, you can instead send it with your details to <a href="mailto:info@purlstudios.com">info@purlstudios.com</a>.</p>
        </div>

    </div>
</section>

<!-- ══════════════════════════════════════
     6. YOUTUBE TUTORIAL
══════════════════════════════════════ -->
<section class="yt-section">
    <div class="ps-container">
        <p>Here's a step-by-step tutorial for starting production with our manufacturing software, <strong>PurlOS.</strong></p>
        <div class="yt-embed">
            <iframe
                src="https://www.youtube.com/embed/VIDEO_ID"
                title="How to Manufacture Hoodies with Purl Studios"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

  <!-- ============ CTA ROW ============ -->
     @include('partials.cta-row')
 <!-- ============ FOOTER ============ -->
 <!-- ========= Php partials footer =========== -->
 @include('partials.footer')

 
<!-- ══ SCRIPTS ══ -->
<script>
/* GSAP button flair */
document.querySelectorAll('.button').forEach(btn => {
    const flair = btn.querySelector('.button__flair');
    if (!flair) return;
    btn.addEventListener('mousemove', e => {
        const r = btn.getBoundingClientRect();
        gsap.set(flair, { x: e.clientX - r.left, y: e.clientY - r.top });
    });
    btn.addEventListener('mouseenter', () => gsap.to(flair, { scale: 1, duration: .4, ease: 'power2.out' }));
    btn.addEventListener('mouseleave', () => gsap.to(flair, { scale: 0, duration: .4, ease: 'power2.out' }));
});

/* Respect reduced motion — pause the strip */
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const track = document.getElementById('photoTrack');
    if (track) track.style.animationPlayState = 'paused';
}
</script>

</body>
</html>
