<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @include('partials.seo', [
        'metaTitle' => "Custom T-Shirt Manufacturing, Low MOQ | Purl Studios",
        'metaDescription' => "Custom t-shirt manufacturing with low minimums — cotton, blends and heavyweight jersey, cut and sewn to your specification with printing and embroidery.",
        'metaImage' => 'images/product1.jpeg',
    ])
    @vite(['resources/css/t-shirts.css'])
</head>

<body>
<!-- =============== Css file include ============= -->

<!-- ============ NAVBAR ============ -->
 @include('partials.navbar')

<!-- ══════════════════════════════════════
     1. PAGE HERO
══════════════════════════════════════ -->
<section class="pg-hero">
    <div class="ps-container">
        <h1>Your T-shirt. Made in Pakistan.</h1>
        <p>Manufacture your T-shirt, Longsleeve or Tank Top from the ground up with a low <span class="highlight">minimum of just 50 pieces.</span></p>
    </div>
</section>

<!-- ══════════════════════════════════════
     2. FULL-BLEED PHOTO STRIP
══════════════════════════════════════ -->
<div class="photo-strip">
    <div class="photo-strip-item">
        <img src={{ asset('images/dummy-image.png') }} alt="Custom t-shirt manufactured by Purl Studios, style 1">
    </div>
    <div class="photo-strip-item">
        <img src={{ asset('images/dummy-image.png') }} alt="Custom t-shirt manufactured by Purl Studios, style 2">
    </div>
    <div class="photo-strip-item">
        <img src={{ asset('images/dummy-image.png') }} alt="Custom t-shirt manufactured by Purl Studios, style 3">
    </div>
    <div class="photo-strip-item">
        <img src={{ asset('images/dummy-image.png') }} alt="Custom t-shirt manufactured by Purl Studios, style 4">
    </div>
    <div class="photo-strip-item">
        <img src={{ asset('images/dummy-image.png') }} alt="Custom t-shirt manufactured by Purl Studios, style 5">
    </div>
    <div class="photo-strip-item">
        <img src={{ asset('images/dummy-image.png') }} alt="Custom t-shirt manufactured by Purl Studios, style 6">
    </div>
</div>

<!-- ══════════════════════════════════════
     3. FULL CREATIVE CONTROL
══════════════════════════════════════ -->
<section class="creative-control">
    <div class="ps-container">
        <h2>Full Creative Control.</h2>
        <p>Decide <span class="highlight">every detail of your T-shirt</span>, from custom cut to fabric, stitching technique, dye, print, embroidery, and labelling. Here is a detailed document of all the <span class="highlight">manufacturing capabilities</span> we offer:</p>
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

            <!-- Card 1: Best Factories -->
            <div class="feature-card">
                <div class="feature-card-bg">
                    <img src={{ asset('images/dummy-image.png') }} alt="Best factories">
                </div>
                <div class="feature-card-body">
                    <h3>Manufactured in the Best Factories</h3>
                    <p>Your T-shirts are crafted in the same factories trusted by the most luxury brands.</p>
                    <p style="margin-top:10px">With an MOQ of just 50 pieces.</p>
                </div>
            </div>

            <!-- Card 2: Quick Lead Times -->
            <div class="feature-card">
                <div class="feature-card-bg">
                    <img src={{ asset('images/dummy-image.png') }} alt="Quick lead times">
                </div>
                <div class="feature-card-body">
                    <h3>Quick lead times</h3>
                    <p>Bulk production: 5–7 weeks</p>
                    <p style="margin-top:6px">Physical sampling: 5–7 weeks</p>
                    <p style="margin-top:6px">Digital sampling: 1 week</p>
                </div>
            </div>

            <!-- Card 3: Competitive Prices -->
            <div class="feature-card">
                <div class="feature-card-bg">
                    <img src={{ asset('images/dummy-image.png') }} alt="Competitive prices">
                </div>
                <div class="feature-card-body">
                    <h3>Competitive prices</h3>
                    <p>Ranging from <span class="fc-highlight">Rs 1,300–Rs 2,500</span> according to the degree of customisation.</p>
                    <p style="margin-top:8px;font-size:12px;opacity:.7">*for 100 pieces</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     5. START MANUFACTURING — STEPS
══════════════════════════════════════ -->
<section class="steps-section">
    <div class="ps-container">

        <!-- Head: big title left, small copy right -->
        <div class="steps-head">
            <h2>Start Manufacturing T-shirts Now.</h2>
            <div class="steps-head-right">
                <p>Simply follow the step-by-step guide.</p>
                <p>Be aware: low-quality or incomplete submissions may be rejected, delaying your order. <a href="#" class="submit-link"><span class="highlight">Submit when you're ready.</span></a></p>
            </div>
        </div>

        <!-- 4-step grid -->
        <div class="steps-grid">

            <!-- Step 1 -->
            <div class="step-item">
                <div class="step-image step-ph-1">
                    <img src={{ asset('images/dummy-image.png') }} alt="Configure your T-shirt">
                </div>
                <div class="step-num">1. Configure Your T-shirt</div>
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
                <p class="step-desc">We create a physical prototype to ensure every detail is perfect. <span class="step-highlight">Sample cost – Rs 200.</span></p>
            </div>

            <!-- Step 4 -->
            <div class="step-item">
                <div class="step-image step-ph-4">
                    <img src={{ asset('images/dummy-image.png') }} alt="Production and delivery">
                </div>
                <div class="step-num">4. Production &amp; Delivery</div>
                <p class="step-desc">Once approved, your custom T-shirts are manufactured with a lead time of 5–7 weeks. <span class="step-highlight">Price Range – Rs 1,300–Rs 2,500</span></p>
            </div>

        </div>

        <!-- CTA row -->
        <div class="steps-cta-row">
            <!-- Left: Start Production button -->
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <a href="#" class="button btn-outline-dark" style="display:inline-flex;align-items:center;gap:10px;">
                    <span class="btn-icon" style="width:28px;height:28px;flex-shrink:0;">
                        <svg viewBox="0 0 24 24" style="width:13px;height:13px"><circle cx="12" cy="12" r="9"/><path d="M10 9l5 3-5 3V9z" fill="white" stroke="none"/></svg>
                    </span>
                    <span class="button__flair"></span>
                    <span class="button__label">Start Production</span>
                </a>
            </div>
            <!-- Right: tech pack note -->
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
                title="How to Manufacture with Purl Studios"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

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
</script>
</body>
</html>
