<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }</script>

    {{-- Neutral Sans carries the page; Instrument Serif is the italic accent
         used for the highlighted words and the stat figures in the Figma file. --}}
    {{-- Neutral Sans is the brand face, and THIS stylesheet is the only
         thing that declares the family. navbar.css, purlstudios.css and the
         page stylesheets all name 'Neutral Sans' directly, so when this link
         was dropped the navbar and every heading silently fell back to the
         browser's default sans. It stays until a licensed copy is self-hosted
         in public/fonts. Archivo below is only the fallback if this host is
         unreachable - it is not a replacement. --}}
    <link href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans"
          rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap"
          rel="stylesheet">

    @include('partials.seo', [
        'metaTitle' => "Apparel Manufacturing Capabilities in Pakistan | Purl Studios",
        'metaDescription' => "Fabric sourcing, dyeing, washing and finishing, printing and embellishment, custom branding and packaging, quality control and full-cycle production - every apparel manufacturing capability through one partner.",
        'metaImage' => 'images/fabric-sourcing-rolls.png',
    ])

    {{-- purlstudios.css keeps the shared palette, font stack, navbar and footer
         styling; capabilities.css only adds what this page needs on top. --}}
    @vite(['resources/css/purlstudios.css', 'resources/css/capabilities.css'])
</head>

<body class="cap-page">

@include('partials.navbar')

{{-- ============================ HERO ============================ --}}
<header class="cap-hero">
    <span class="cap-hero-glow cap-hero-glow--left" aria-hidden="true"></span>
    <span class="cap-hero-glow cap-hero-glow--right" aria-hidden="true"></span>

    <div class="cap-wrap cap-hero-inner">
        <h1 class="cap-h1">Our Manufacturing <em>Capabilities</em></h1>

        <p class="cap-hero-sub">
            From fabric sourcing to final packaging every process handled with precision,
            responsibility, and an unwavering commitment to quality.
        </p>

        <div class="cap-hero-actions">
            <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
               class="cap-btn" data-turbo="false">
                Start Your Project
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4.5 11.5 11.5 4.5M5.8 4.5h5.7v5.7" stroke="currentColor"
                          stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="{{ route('gallery') }}" class="cap-btn cap-btn--ghost">View Gallery</a>
        </div>
    </div>
</header>

{{-- ======================= FABRIC SOURCING ======================= --}}
<section class="cap-section" aria-labelledby="cap-fabric">
    <div class="cap-wrap">
        <div class="cap-split">
            <div class="cap-split-copy">
                <p class="cap-eyebrow">Full Range</p>
                <h2 class="cap-h2" id="cap-fabric">Fabric <em>Sourcing</em></h2>

                <p class="cap-lead">
                    The selection of fabric is fundamental to determining the overall quality of
                    every garment. PURL Studio sources superior materials from trusted suppliers,
                    offering a broad selection of cotton, fleece, French terry, jersey, rib,
                    polyester blends, technical performance fabrics, and sustainable textile options.
                </p>

                <p class="cap-lead">
                    For brands seeking something unique, we also support custom fabric sourcing and
                    development based on specific product requirements.
                </p>

                <ul class="cap-tags">
                    <li>Cotton</li>
                    <li>Fleece</li>
                    <li>French Terry</li>
                    <li>Jersey</li>
                    <li>Rib</li>
                    <li>Polyester Blends</li>
                    <li>Technical Performance</li>
                    <li>Sustainable Textiles</li>
                </ul>

                <a href="{{ route('contact') }}" class="cap-link">
                    Explore Fabric Options
                    <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

            <figure class="cap-split-media">
                <img src="{{ asset('images/fabric-sourcing-rolls.png') }}"
                     width="600" height="540" loading="lazy" decoding="async"
                     alt="Rolls of cotton, fleece and jersey fabric sourced for garment production at Purl Studios">
            </figure>
        </div>
    </div>
</section>

{{-- ================= DYEING, WASHING & FINISHING ================= --}}
<section class="cap-section" aria-labelledby="cap-dyeing">
    <div class="cap-wrap">
        <div class="cap-split cap-split--flip">
            <div class="cap-split-copy">
                <p class="cap-eyebrow">Dyeing &amp; Washes</p>
                <h2 class="cap-h2" id="cap-dyeing">Dyeing, Washing <em>&amp; Finishing</em></h2>

                <p class="cap-lead">
                    From clean contemporary finishes to vintage-inspired treatments, we offer a
                    variety of dyeing and garment finishing techniques that enhance both appearance
                    and performance.
                </p>

                <ul class="cap-checks">
                    @foreach ([
                        'Reactive Dyeing',
                        'Pigment &amp; Garment Dyeing',
                        'Enzyme Washing',
                        'Silicone Washing',
                        'Acid Wash',
                        'Stone Wash',
                        'Softening Treatments',
                        'Custom Color Matching',
                    ] as $wash)
                        <li>
                            <span class="cap-check-ico" aria-hidden="true">
                                <svg viewBox="0 0 16 16" fill="none">
                                    <path d="M3.5 8.5 6.5 11.5 12.5 5" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            {!! $wash !!}
                        </li>
                    @endforeach
                </ul>
            </div>

            <figure class="cap-split-media">
                <img src="{{ asset('images/garment-dyeing-washing.png') }}"
                     width="1200" height="1120" loading="lazy" decoding="async"
                     alt="Garment worker dyeing fabric by hand in an indigo washing unit">
            </figure>
        </div>
    </div>
</section>

{{-- ============ PRINTING, DECORATION & EMBELLISHMENT ============ --}}
<section class="cap-section cap-section--pad100" aria-labelledby="cap-decoration">
    <div class="cap-wrap">
        <div class="cap-head-center">
            <p class="cap-eyebrow">Raw Materials</p>
            <h2 class="cap-h2" id="cap-decoration">Dyeing &amp; <em>Washes</em></h2>
            <p class="cap-lead">
                We offer a wide range of decoration techniques to help brands create products that
                stand out. Whether your design is vibrant, clean, or elaborate, we help select the
                best technique to achieve the desired finish.
            </p>
        </div>

        <div class="cap-deco">
            <figure class="cap-deco-shot">
                <img src="{{ asset('images/screen-printing-apparel.png') }}"
                     width="920" height="1040" loading="lazy" decoding="async"
                     alt="Screen printing a graphic onto a cut t-shirt panel in the print room">
            </figure>

            <div class="cap-deco-card">
                <h3>Printing Techniques</h3>
                <ul>
                    <li>Screen Printing</li>
                    <li>Puff Printing</li>
                    <li>High Density Printing</li>
                    <li>Heat Transfer</li>
                    <li>DTF Printing</li>
                    <li>Sublimation</li>
                    <li>Reflective Printing</li>
                </ul>
            </div>

            <div class="cap-deco-card">
                <h3>Embellishments</h3>
                <ul>
                    <li>Embroidery</li>
                    <li>Appliqué</li>
                    <li>Silicone Badges</li>
                    <li>Rubber Patches</li>
                    <li>Woven Patches</li>
                </ul>
            </div>

            <p class="cap-deco-note">
                Whether your design is <em>Vibrant</em>, <em>Clean</em> or <em>Elaborate</em>,
                we help select the best fit of technique to achieve the desired finish.
            </p>
        </div>
    </div>
</section>

{{-- ============== CUSTOM BRANDING &amp; PACKAGING ============== --}}
<section class="cap-brand" aria-labelledby="cap-branding">
    <div class="cap-wrap">
        <div class="cap-brand-grid">
            <div class="cap-split-copy">
                <p class="cap-eyebrow">Branding &amp; Packaging</p>
                <h2 class="cap-h2" id="cap-branding">Custom Branding <em>&amp; Packaging</em></h2>

                <p class="cap-lead">
                    Strong brands are built through thoughtful details. PURL Studio provides
                    complete branding solutions — every element designed to create a premium
                    customer experience from production to retail.
                </p>

                <ul class="cap-brand-list">
                    <li>Woven Labels</li>
                    <li>Printed Neck Labels</li>
                    <li>Hang Tags</li>
                    <li>Custom Packaging</li>
                    <li>Poly Bags</li>
                    <li>Size Stickers</li>
                    <li>Barcode Labels</li>
                    <li>Custom Accessories &amp; Trims</li>
                </ul>
            </div>

            <figure class="cap-brand-media">
                <img src="{{ asset('images/custom-branding-packaging.png') }}"
                     width="1040" height="1120" loading="lazy" decoding="async"
                     alt="Folded fabric rolls prepared for custom branding, labelling and packaging">
                <figcaption class="cap-brand-caption">
                    Every branding element is designed to create a premium customer experience
                    from production to retail.
                </figcaption>
            </figure>
        </div>
    </div>
</section>

{{-- =================== QUALITY WITHOUT COMPROMISE =================== --}}
<section class="cap-section cap-section--pad100" aria-labelledby="cap-quality">
    <div class="cap-wrap">
        <div class="cap-split cap-split--flip">
            <div class="cap-split-copy">
                <h2 class="cap-h2" id="cap-quality">Quality without <em>Compromise</em></h2>

                <p class="cap-lead">
                    From the sourcing of high grade materials to final quality assessments, every
                    garment goes through careful evaluation for construction, fit, durability, and
                    finishing. Our commitment to accuracy ensures that every product leaving PURL
                    Studio reflects the quality your customers expect.
                </p>

                <ul class="cap-features">
                    @foreach ([
                        ['Construction Evaluation', 'Every seam and stitch assessed for structural integrity.'],
                        ['Fit &amp; Dimension Control', 'Precise measurement checks across all size grades.'],
                        ['Durability Testing', 'Wash, wear and stress tests before final approval.'],
                        ['Finishing Standards', 'Clean presentation with zero tolerance for inconsistencies.'],
                    ] as [$title, $copy])
                        <li>
                            <span class="cap-check-ico" aria-hidden="true">
                                <svg viewBox="0 0 16 16" fill="none">
                                    <path d="M3.5 8.5 6.5 11.5 12.5 5" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span>
                                <h3>{!! $title !!}</h3>
                                <p>{{ $copy }}</p>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <figure class="cap-split-media">
                <img src="{{ asset('images/garment-quality-inspection.png') }}"
                     width="1120" height="960" loading="lazy" decoding="async"
                     alt="Production line team stitching and inspecting finished garments before packing">
            </figure>
        </div>
    </div>
</section>

{{-- ================= BUILT TO PERFORM AT EVERY STAGE ================= --}}
<section class="cap-section cap-section--pad100" aria-labelledby="cap-advantage">
    <div class="cap-wrap">
        <div class="cap-head-center">
            <p class="cap-eyebrow">The Purl Advantage</p>
            <h2 class="cap-h2" id="cap-advantage">Built to <em>Perform</em> at Every Stage</h2>
        </div>

        <div class="cap-cards">
            <article class="cap-card">
                <span class="cap-card-num" aria-hidden="true">01</span>
                <h3>Manufacturing with Responsibility</h3>
                <p>
                    At PURL Studio, we believe responsible manufacturing creates better products and
                    stronger partnerships. We focus on effective production practices, minimizing
                    material waste, maintaining responsible manufacturing environments, and producing
                    garments built for long-term use. Our goal: to help brands create apparel that is
                    not only beautifully made but responsibly produced for the future.
                </p>
            </article>

            <article class="cap-card">
                <span class="cap-card-num" aria-hidden="true">02</span>
                <h3>Committed Manufacturing Expertise</h3>
                <p>
                    Every project is executed by experienced production teams who recognize the
                    specific requirements of different garment categories, ensuring the right
                    techniques, materials, and finishes are used from start to finish.
                </p>
            </article>

            <article class="cap-card">
                <span class="cap-card-num" aria-hidden="true">03</span>
                <h3>Full-Cycle Production Solutions</h3>
                <p>
                    From product concept development and sampling to bulk production, branding, and
                    packaging, PURL Studio offers a complete manufacturing solution in one place,
                    making the process seamlessly efficient.
                </p>
            </article>
        </div>
    </div>
</section>

{{-- =============== VERSATILE PRODUCTION (dark band) =============== --}}
<section class="cap-dark" aria-labelledby="cap-scale">
    <div class="cap-wrap">
        <div class="cap-dark-grid">
            <div class="cap-dark-copy">
                <p class="cap-eyebrow">Scale With Confidence</p>
                <h2 class="cap-dark-h2" id="cap-scale">
                    Versatile Production for <em>Brands at Every Stage</em>
                </h2>

                <p class="cap-lead">
                    Whether you are in the final stage of your first collection or expanding an
                    established label, our production competencies are designed to scale with your
                    business. We support both low-MOQ and bulk production manufacturing while
                    maintaining precision, quality, and attention to detail.
                </p>

                <ul class="cap-modes">
                    <li class="cap-tile">
                        <h3>Low MOQ</h3>
                        <p>Ideal for emerging labels launching their first collection.</p>
                    </li>
                    <li class="cap-tile">
                        <h3>Bulk</h3>
                        <p>Scalable production for established retailers and growing brands.</p>
                    </li>
                </ul>

                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="cap-btn" data-turbo="false">
                    Start Your Project
                    <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

            <ul class="cap-stats">
                <li>
                    <span class="cap-stat-num">500+</span>
                    <span class="cap-stat-label">Brands Served</span>
                </li>
                <li>
                    <span class="cap-stat-num">12+</span>
                    <span class="cap-stat-label">Years of Manufacturing Expertise</span>
                </li>
                <li>
                    <span class="cap-stat-num">100%</span>
                    <span class="cap-stat-label">Quality Guaranteed</span>
                </li>
            </ul>
        </div>
    </div>
</section>

{{-- ========================= PRODUCT GALLERY ========================= --}}
{{-- ============ SPEC YOUR WORKWEAR ============
     Figma "Capabilities page design" > Workwear (node 2725:19841, 1441 x 1269).
     Image 616 x 813 on the left, a 2-column spec grid on the right. --}}
@php
    $workwearSpecs = [
        'Fabric and material specifications (canvas, twill, ripstop, blends)',
        'Fabric weight and GSM requirements',
        'Construction and stitch details (triple-needle seams, bartacks, reinforced stress points)',
        'Measurements, sizing, and fit',
        'Colors and colorways',
        'Logos, embroidery, and print placement',
        'Trims and hardware (zippers, snaps, buttons, reflective tape)',
        'Pocket, tool loop, and utility details',
        'Compliance and performance requirements (hi-vis, flame-resistant, water-repellent)',
        'Sampling and production requirements',
    ];
    $workwearChips = ['Canvas &amp; Twill', 'Ripstop', 'Hi-Vis', 'Flame-Resistant', 'Water-Repellent'];

    $knitwearSpecs = [
        'Yarn and material specifications',
        'Gauge and GSM requirements',
        'Stitch and knit structures',
        'Measurements and sizing',
        'Colors and colorways',
        'Artwork and patterns',
        'Trims and finishing details',
        'Sampling and production requirements',
    ];
@endphp

<section class="cap-spec" aria-labelledby="cap-workwear">
    <div class="cap-wrap">

        <div class="cap-spec-head">
            <div>
                <p class="cap-spec-eyebrow">Workwear</p>
                <h2 class="cap-spec-title" id="cap-workwear">Spec Your<br class="cap-spec-br"> Workwear</h2>
            </div>
            <p class="cap-spec-intro">
                Starting with an idea rather than a finished tech pack? Create your workwear
                product directly in our software. Develop your design, customize specifications,
                and prepare your product for manufacturing all within one platform.
            </p>
        </div>

        <div class="cap-spec-grid">
            <figure class="cap-spec-shot">
                <img src="{{ asset('images/workwear-manufacturing.png') }}"
                     alt="Industrial workwear garments on the production line at a Purl Studios partner factory"
                     width="616" height="813" loading="lazy">
                <span class="cap-spec-pill">Workwear Spec Platform</span>
                <figcaption class="cap-spec-caption">
                    <p>Our digital workflow helps you manage the important details of your
                       workwear product, including:</p>
                    <ul class="cap-spec-chips">
                        @foreach ($workwearChips as $chip)
                            <li>{!! $chip !!}</li>
                        @endforeach
                    </ul>
                </figcaption>
            </figure>

            <ul class="cap-spec-cards">
                @foreach ($workwearSpecs as $spec)
                    <li class="cap-spec-card">{{ $spec }}</li>
                @endforeach
            </ul>
        </div>

    </div>
</section>

{{-- ============ DESIGN IT YOUR WAY (KNITWEAR) ============
     Figma "Capabilities page design" > Knitwear (node 2728:20332).
     Mirror of the workwear block: spec grid left, image 616 x 651 right. --}}
<section class="cap-spec cap-spec--flip" aria-labelledby="cap-knitwear">
    <div class="cap-wrap">

        <div class="cap-spec-head">
            <div>
                <p class="cap-spec-eyebrow">Knitwear</p>
                <h2 class="cap-spec-title" id="cap-knitwear">Design it Your Way</h2>
                <p class="cap-spec-sub">Design Your Knitwear in Our Software</p>
            </div>
            <p class="cap-spec-intro">
                Starting with an idea rather than a finished tech pack? Create your knitwear
                product directly in our software. Develop your design, customize specifications,
                and prepare your product for manufacturing all within one platform.
            </p>
        </div>

        <div class="cap-spec-grid">
            <div class="cap-spec-col">
                <ul class="cap-spec-cards cap-spec-cards--single">
                    @foreach ($knitwearSpecs as $spec)
                        <li class="cap-spec-card">{{ $spec }}</li>
                    @endforeach
                </ul>

                <div class="cap-spec-note">
                    <h3>From Knitwear Concept to Production</h3>
                    <p class="cap-spec-note-lead">Upload your Tech pack or design.</p>
                    <p>
                        Create or upload your knitwear product, finalize the specifications, and
                        send it through a streamlined process toward sampling and production.
                    </p>
                </div>
            </div>

            <figure class="cap-spec-shot">
                <img src="{{ asset('images/knitweardesign-manufacturing.png') }}"
                     alt="Knitted fabric swatches in natural and indigo yarns used for custom knitwear development"
                     width="616" height="651" loading="lazy">
                <span class="cap-spec-pill">Knitwear Spec Platform</span>
                <figcaption class="cap-spec-caption">
                    <p>Our digital workflow helps you manage the important details of your
                       knitwear product, including:</p>
                </figcaption>
            </figure>
        </div>

    </div>
</section>

<section class="cap-section cap-section--pad100" aria-labelledby="cap-gallery">
    <div class="cap-wrap">
        <div class="cap-gallery-head">
            <div>
                <p class="cap-eyebrow">Product Gallery</p>
                <h2 class="cap-h2" id="cap-gallery">Browse our <em>curated</em> selection</h2>
            </div>

            <p class="cap-lead">
                Browse our curated selection of apparel proudly produced for fashion, sportswear,
                streetwear and corporate brands. Every piece tells a story of our dedication to
                quality, accuracy and workmanship.
            </p>
        </div>

        <figure class="cap-gallery-shot">
            <img src="{{ asset('images/apparel-product-gallery.png') }}"
                 width="2561" height="1560" loading="lazy" decoding="async"
                 alt="Gallery of custom streetwear, sportswear and fashion apparel produced by Purl Studios">
        </figure>

        <div class="cap-gallery-actions">
            <a href="{{ route('gallery') }}" class="cap-btn">
                View Full Gallery
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- ================= READY TO MAKE YOUR NEXT MOVE ================= --}}
<section class="cap-cta">
    <div class="cap-wrap">
        <div class="cap-cta-panel">
            <img class="cap-cta-bloom" src="{{ asset('images/flower.png') }}"
                 alt="Decorative purple flower graphic" width="900" height="900" aria-hidden="true" loading="lazy">

            <h2 class="cap-cta-title">
                Ready<span class="cap-cta-chip" aria-hidden="true"><img
                    src="{{ asset('images/about-fabric-rolls.jpg') }}" alt="Rolls of fabric ready for garment production"
                    width="510" height="315" loading="lazy"></span>to Make Your
                <br>Next Move?
            </h2>

            <p class="cap-cta-sub">
                Create better products, smarter quantities, and a more resilient production
                process with Purl Studios.
            </p>

            <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
               class="cap-cta-btn" data-turbo="false">Start Your Project</a>
        </div>
    </div>
</section>

@include('partials.footer')

@vite(['resources/js/purlstudios.js'])
</body>
</html>
