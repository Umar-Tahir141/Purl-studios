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
        'metaDescription' => "Fabric sourcing, dyeing, washing, printing, embellishment, branding, packaging and QC - full apparel manufacturing in Pakistan through one partner.",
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
                <img src="{{ asset('images/fabric-sourcing-rolls.webp') }}"
                     width="600" height="540" fetchpriority="high" decoding="async"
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
                <img src="{{ asset('images/garment-dyeing-washing.webp') }}?v=2"
                     width="600" height="560" loading="lazy" decoding="async"
                     alt="Gloved hands garment-dyeing a lavender fabric in a washing bath">
            </figure>
        </div>
    </div>
</section>

{{-- ============ SPEC YOUR WORKWEAR ============
     Figma "Capabilities page design" > Spec Your Workwear (node 2795:2967).
     1440 wide, padding 80, two columns 624 / 624 with a 42 gap:
     left  = title (70/115) + intro (18/30.96), gap 28, then the 612 x 404 image (gap 40)
     right = 2-column cards 302 x 168 (gap 20), then the CTA (gap 40). --}}
@php
    $ico = [
        'fabric'  => '<rect x="7" y="4" width="10" height="16" rx="1"/><path d="M5 4h14M5 20h14M9 9l6 3M9 13l6 3"/>',
        'stitch'  => '<path d="M12 3 5 21M12 3l7 18M8 14h8"/>',
        'colors'  => '<circle cx="8" cy="8" r="3"/><circle cx="16" cy="8" r="3"/><circle cx="8" cy="16" r="3"/><circle cx="16" cy="16" r="3"/>',
        'measure' => '<path d="M12 4 21 20H3z"/>',
        'trims'   => '<circle cx="12" cy="12" r="3"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M5.6 18.4 7 17M17 7l1.4-1.4"/>',
        'weight'  => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="m9 9 6 6M15 9l-6 6"/>',
        'logo'    => '<path d="M5 9h12v11H5z"/><path d="M8 9V7a3 3 0 0 1 6 0v2"/><path d="M19 3v4M17 5h4"/>',
        'pocket'  => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        'shield'  => '<path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'sample'  => '<rect x="3" y="8" width="18" height="12" rx="2"/><path d="M9 8V5h6v3M3 13h18"/>',
        'tools'   => '<rect x="4" y="7" width="16" height="13" rx="2"/><path d="M9 7V5h6v2M10 12h4"/>',
    ];
    $workwearSpecs = [
        ['fabric',  'Fabric and material specifications (canvas, twill, ripstop, blends)'],
        ['stitch',  'Construction and stitch details (triple-needle seams, bartacks, reinforced stress points)'],
        ['colors',  'Colors and colorways'],
        ['measure', 'Measurements, sizing, and fit'],
        ['trims',   'Trims and hardware (zippers, snaps, buttons, reflective tape)'],
        ['weight',  'Fabric weight and GSM requirements'],
        ['logo',    'Logos, embroidery, and print placement'],
        ['pocket',  'Pocket, tool loop, and utility details'],
        ['shield',  'Compliance and performance requirements (hi-vis, flame-resistant, water-repellent)'],
        ['sample',  'Sampling and production requirements'],
        ['tools',   'Pocket, tool loop, and utility details'],
    ];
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

<section class="cap-ww" aria-labelledby="cap-workwear">
    <div class="cap-wrap cap-ww-grid">

        <div class="cap-ww-left">
            <div class="cap-ww-copy">
                <h2 class="cap-ww-title" id="cap-workwear">Spec Your<br> Workwear</h2>
                <p class="cap-ww-intro">
                    Starting with an idea rather than a finished tech pack? Create your workwear
                    product directly in our software. Develop your design, customize specifications,
                    and prepare your product for manufacturing all within one platform.
                </p>
            </div>
            <img class="cap-ww-img" src="{{ asset('images/production-whole-package.webp') }}"
                 width="1224" height="808" loading="lazy" decoding="async"
                 alt="Custom workwear production package: hi-vis jacket, cargo trousers, fabric swatches, zippers, buckles and trims">
        </div>

        <div class="cap-ww-right">
            <ul class="cap-ww-cards">
                @foreach ($workwearSpecs as [$icon, $spec])
                    <li class="cap-ww-card">
                        <span class="cap-ww-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.03" stroke-linecap="round" stroke-linejoin="round">{!! $ico[$icon] !!}</svg></span>
                        <span>{{ $spec }}</span>
                    </li>
                @endforeach
            </ul>

            <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
               class="cap-btn cap-btn--lg" data-turbo="false">
                Start Your Project
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4.5 11.5 11.5 4.5M5.8 4.5h5.7v5.7" stroke="currentColor"
                          stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>

    </div>
</section>

{{-- ============ DESIGN IT YOUR WAY (KNITWEAR) ============
     Figma "Capabilities page design" > Container (node 2728:20326).
     Head: title block left, 420 intro right (top aligned), 62 below.
     Body: 616 / 616, gap 48. Left = 2x4 card grid (gap 12) + note (gap 16),
     bottom-aligned to the 616 x 651 image. --}}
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
                <ul class="cap-spec-cards">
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
                <img src="{{ asset('images/garments-with-accessories-for-design.webp') }}"
                     alt="Custom knit sweater with yarn cones, knit swatches, colour cards, buttons and labels for knitwear design"
                     width="1233" height="1314" loading="lazy" decoding="async">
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
                <img src="{{ asset('images/screen-printing-apparel.webp') }}"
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
                <img src="{{ asset('images/custom-branding-packaging.webp') }}"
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
                <img src="{{ asset('images/garment-quality-inspection.webp') }}?v=2"
                     width="1120" height="960" loading="lazy" decoding="async"
                     alt="QC inspector checking a workwear jacket for stitch strength, colour match and measurements">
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

{{-- ============ SPEC YOUR WORKWEAR (product grid) ============
     Figma "Capabilities page design" > Spec Your Workwear (node 2789:2844).
     Title 790 (70/115, -2%) + 420 intro, image 1280 wide, CTA centred. --}}
<section class="cap-section cap-section--pad100" aria-labelledby="cap-gallery">
    <div class="cap-wrap">
        <div class="cap-gallery-head">
            <h2 class="cap-ww-title" id="cap-gallery">Spec Your Workwear</h2>

            <p class="cap-lead">
                Browse our curated selection of apparel proudly produced for fashion, sportswear,
                streetwear and corporate brands. Every piece tells a story of our dedication to
                quality, accuracy and workmanship.
            </p>
        </div>

        <figure class="cap-gallery-shot">
            <img src="{{ asset('images/work-wear-spec-images.webp') }}"
                 width="2558" height="1728" loading="lazy" decoding="async"
                 alt="Custom workwear and activewear made by Purl Studios: t-shirt and shorts set, hoodie, leggings, zip-up track jacket and shorts">
        </figure>

        <div class="cap-gallery-actions">
            <a href="{{ Auth::check() ? route('dashboard') : route('login') }}" class="cap-btn cap-btn--lg" data-turbo="false">
                Start Your Project
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4.5 11.5 11.5 4.5M5.8 4.5h5.7v5.7" stroke="currentColor"
                          stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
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
