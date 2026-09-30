<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.seo', [
        'metaTitle'       => "Sustainable Apparel Production & Quality | Purl Studios",
        'metaDescription' => "How Purl Studios builds quality and sustainability into apparel production in Pakistan: certified fibres, responsible finishing, QC.",
        'metaImage'       => 'images/sustainable-fabric-materials.png',
        // Structured data: the report as a WebPage about sustainable apparel
        // production, published by Purl Studios, plus a breadcrumb.
        'metaSchema'      => [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    'name' => 'Quality & Sustainability Report',
                    'url' => 'https://purlstudios.com/sustainability',
                    'description' => 'How Purl Studios builds quality and sustainability into apparel production in Pakistan: certified fibres, responsible finishing, QC.',
                    'about' => ['Sustainable apparel manufacturing', 'Quality control', 'Localized manufacturing', 'Waste reduction'],
                    'primaryImageOfPage' => 'https://purlstudios.com/images/sustainable-fabric-materials.png',
                    'publisher' => ['@type' => 'Organization', 'name' => 'Purl Studios', 'url' => 'https://purlstudios.com/'],
                ],
                [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://purlstudios.com/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Sustainability', 'item' => 'https://purlstudios.com/sustainability'],
                ],
            ],
            ],
        ],
    ])

    {{-- Neutral Sans is the brand face, and THIS stylesheet is the only
         thing that declares the family. navbar.css, purlstudios.css and the
         page stylesheets all name 'Neutral Sans' directly, so when this link
         was dropped the navbar and every heading silently fell back to the
         browser's default sans. It stays until a licensed copy is self-hosted
         in public/fonts. --}}
    <link href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans"
          rel="stylesheet">
    @vite(['resources/css/purlstudios.css', 'resources/css/sustainability-report.css'])
</head>
<body>

    {{-- ============================================================
         HEADER / NAVIGATION
    ============================================================ --}}
    @include('partials.navbar')

    {{-- ============================================================
         HERO
    ============================================================ --}}
    <section class="hero">
        <div class="container">
            <h1 class="hero__title">Quality &amp; Sustainability Report</h1>
            <p class="hero__desc">
                Integrates quality and environmental responsibility at every stage of apparel
                production. Using a structured approach to material selection, circular design
                principles, a regionally distributed supply chain, and workforce empowerment, we
                develop a production model that satisfies rigorous specifications and produces
                quantifiable outcomes.
            </p>
        </div>
    </section>

    {{-- ============================================================
         WASTE MANAGEMENT
    ============================================================ --}}
    <section class="section waste-section">
        <div class="container">
            <div class="row">
                <div class="row__intro">
                    <span class="eyebrow">Waste Management</span>
                    <h2 class="section-heading">Waste isn&rsquo;t a byproduct of <span class="text-purple">production</span></h2>
                    <p class="section-text" style="margin-bottom:0;">it&rsquo;s a line item we manage, measure, and reduce.</p>
                </div>

                <div>
                    <div class="stat-card">
                        <div class="stat-card__number">14%</div>
                        <div class="stat-card__label">Cutting waste</div>
                        <p class="stat-card__desc">Held below industry norms through computer aided design marker optimisation and lean cut planning across our factory network.</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card__number">2.4%</div>
                        <div class="stat-card__label">Defective units</div>
                        <p class="stat-card__desc">Controlled through in-line inspection rather than end-of-line correction, catching issues while they&rsquo;re still fixable.</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card__number">1.8%</div>
                        <div class="stat-card__label">Other Waste (Sampling, Testing)</div>
                        <p class="stat-card__desc">Actively minimise waste by transitioning to digital sampling.</p>
                    </div>
                </div>

                <div class="waste-section__image">
                    <img fetchpriority="high" decoding="async" src="{{ asset('images/garment-production-waste-reduction.webp') }}" alt="Fabric offcuts sorted for reuse in a Purl Studios partner factory, reducing garment production waste">
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         SUSTAINABLE MATERIALS & CIRCULARITY STRATEGY
    ============================================================ --}}
    <section class="section section--gray materials-section">
        <div class="container">
            <div class="row">
                <div class="materials-section__image">
                    <img loading="lazy" decoding="async" src="{{ asset('images/sustainable-fabric-materials.webp') }}" alt="Recycled and organic fabric rolls used for sustainable apparel manufacturing">
                </div>

                <div>
                    <span class="eyebrow">Materials</span>
                    <h2 class="section-heading">Sustainable Materials &amp; <span class="text-purple">Circularity</span> Strategy</h2>
                    <p class="section-text">
                        The materials chosen for a garment determine almost everything that follows
                        &mdash; its footprint, its durability, and what happens to it at the end of
                        life. Our approach is built around a simple bias: choose materials that can
                        re-enter the system rather than just leave it.
                    </p>

                    <div class="materials-stats">
                        <div class="stat-card">
                            <div class="stat-card__number">32%</div>
                            <p class="stat-card__desc">of fabrics sourced this season are certified organic or recycled fibre, led by GOTS-certified organic cotton grown without synthetic agrochemicals.</p>
                        </div>
                        <div class="stat-card">
                            <div class="stat-card__number">94%</div>
                            <p class="stat-card__desc">Some fabrics are mono-fibre constructions, selected specifically for compatibility with mechanical and chemical recycling at the end of life.</p>
                        </div>
                    </div>

                    <div class="quote-box">Built to be recycled, not just produced</div>

                    {{-- <div class="feature-cards">
                        <div class="feature-card">
                            <div class="feature-card__icon">
                                <img loading="lazy" decoding="async" src="{{ asset('images/recycled-materials-icon.png') }}" alt="Recycled icon">
                            </div>
                            <h3 class="feature-card__title">Built to be recycled, not just produced</h3>
                            <p class="feature-card__desc">
                                Blended fabrics are difficult to recycle &mdash; separating fibres
                                chemically is costly, and the result is usually downcycled material
                                or landfill. By defaulting to mono-fibre construction wherever
                                performance allows (elastane blends are the one deliberate exception,
                                reserved for rib and stretch applications), we keep garments
                                compatible with existing recycling infrastructure rather than
                                designing around it after the fact.
                            </p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-card__icon">
                                <img loading="lazy" decoding="async" src="{{ asset('images/closed-loop-recycling-icon.png') }}" alt="Closing the loop icon">
                            </div>
                            <h3 class="feature-card__title">Closing the loop on polyester</h3>
                            <p class="feature-card__desc">
                                Reducing our reliance on virgin polyester means investing in
                                infrastructure that turns waste back into usable fibre. We work with
                                regional recycling partners to process both pre- and post-consumer
                                textile waste into spinnable polyester fibre, reducing demand for
                                petroleum-based inputs while giving factory-floor waste a useful
                                destination.
                            </p>
                        </div>
                    </div> --}}
                </div>
            </div>
              <div class="feature-cards">
                        <div class="feature-card">
                            <div class="feature-card__icon">
                                <img loading="lazy" decoding="async" src="{{ asset('images/recycled-materials-icon.png') }}" alt="Recycled icon">
                            </div>
                            <h3 class="feature-card__title">Built to be recycled, not just produced</h3>
                            <p class="feature-card__desc">
                                Blended fabrics are difficult to recycle &mdash; separating fibres
                                chemically is costly, and the result is usually downcycled material
                                or landfill. By defaulting to mono-fibre construction wherever
                                performance allows (elastane blends are the one deliberate exception,
                                reserved for rib and stretch applications), we keep garments
                                compatible with existing recycling infrastructure rather than
                                designing around it after the fact.
                            </p>
                        </div>

                        <div class="feature-card">
                            <div class="feature-card__icon">
                                <img loading="lazy" decoding="async" src="{{ asset('images/closed-loop-recycling-icon.png') }}" alt="Closing the loop icon">
                            </div>
                            <h3 class="feature-card__title">Closing the loop on polyester</h3>
                            <p class="feature-card__desc">
                                Reducing our reliance on virgin polyester means investing in
                                infrastructure that turns waste back into usable fibre. We work with
                                regional recycling partners to process both pre- and post-consumer
                                textile waste into spinnable polyester fibre, reducing demand for
                                petroleum-based inputs while giving factory-floor waste a useful
                                destination.
                            </p>
                        </div>
                    </div>
        </div>
    </section>

    {{-- ============================================================
         LOCALIZED MANUFACTURING
    ============================================================ --}}
    <section class="section section--dark manufacturing-section">
        <div class="container">
            <div class="manufacturing-section__head">
                <span class="eyebrow eyebrow--light">Supply Chain</span>
                <h2 class="section-heading section-heading--light">Localized <span class="text-purple">Manufacturing</span></h2>
            </div>

            <div class="row">
                <div>
                    <p class="section-text section-text--light" style="margin-bottom:0;">
                        Long, globalised supply chains are one of the industry&rsquo;s largest
                        sources of avoidable emissions and fragility. Our model runs in the
                        opposite direction: shorter distances, regional partners, and less
                        exposure to single points of failure.
                    </p>

                    <div class="manufacturing-list">
                        <div class="manufacturing-item">
                            <span class="manufacturing-item__icon">📍</span>
                            <div>
                                <div class="manufacturing-item__title">Shorter Distances</div>
                                <p class="manufacturing-item__desc">Regional manufacturing reduces transport emissions and lead times.</p>
                            </div>
                        </div>

                        <div class="manufacturing-item">
                            <span class="manufacturing-item__icon">🤝</span>
                            <div>
                                <div class="manufacturing-item__title">Regional Partners</div>
                                <p class="manufacturing-item__desc">Curated network of specialized manufacturers, each vetted for operational excellence.</p>
                            </div>
                        </div>

                        <div class="manufacturing-item">
                            <span class="manufacturing-item__icon">🛡️</span>
                            <div>
                                <div class="manufacturing-item__title">Resilience by Design</div>
                                <p class="manufacturing-item__desc">Less exposure to single points of failure keeps your supply chain moving.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="manufacturing-section__image">
                    <img loading="lazy" decoding="async" src="{{ asset('images/localized-garment-manufacturing.webp') }}" alt="Localized garment manufacturing floor in Pakistan, keeping production close to the supply chain">
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         WORKFORCE EMPOWERMENT & DIGITAL INTEGRATION
    ============================================================ --}}
    <section class="section split-section">
        <div class="container">
            <div class="row">
                <div class="split-section__image">
                    <img loading="lazy" decoding="async" src="{{ asset('images/garment-workforce-empowerment.webp') }}" alt="Machinists at work in a fair-wage garment facility in the Purl Studios network">
                </div>

                <div>
                    <span class="eyebrow">Workforce Empowerment &amp; Digital Integration</span>
                    <h2 class="section-heading">Workforce Empowerment &amp; <span class="text-purple">Digital Integration</span></h2>
                    <p class="section-text" style="margin-bottom:0;">
                        Consistent quality depends on the people producing it. We treat workforce
                        training as core infrastructure, not a compliance checkbox &mdash; workers
                        who can identify a defect at the source prevent far more waste than any
                        downstream inspection line.
                    </p>

                    <div class="checklist">
                        <div class="checklist-item">
                            <span class="checklist-item__icon checklist-item__icon--solid">
                                <svg viewBox="0 0 16 16" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5L6.5 12L13 4.5"/></svg>
                            </span>
                            <div>
                                <div class="checklist-item__title">In-line training</div>
                                <p class="checklist-item__desc">Line workers are trained to identify defects as they occur, reducing dependence on catching problems only at final inspection.</p>
                            </div>
                        </div>

                        <div class="checklist-item">
                            <span class="checklist-item__icon checklist-item__icon--solid">
                                <svg viewBox="0 0 16 16" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5L6.5 12L13 4.5"/></svg>
                            </span>
                            <div>
                                <div class="checklist-item__title">Digital tools</div>
                                <p class="checklist-item__desc">Production data is captured directly on the PURL Studios platform, giving factories and brand partners a shared, real-time view of schedules, quality status, and open issues.</p>
                            </div>
                        </div>

                        <div class="checklist-item">
                            <span class="checklist-item__icon checklist-item__icon--solid">
                                <svg viewBox="0 0 16 16" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5L6.5 12L13 4.5"/></svg>
                            </span>
                            <div>
                                <div class="checklist-item__title">Process workshops</div>
                                <p class="checklist-item__desc">Ongoing lean manufacturing workshops help factory teams continually refine efficiency and reduce waste at the process level, not just the material level.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         QUALITY CONTROL
    ============================================================ --}}
    <section class="section quality-section">
        <div class="container">
            <span class="eyebrow">Standards</span>
            <h2 class="section-heading">Quality <span class="text-purple">Control</span></h2>
            <p class="section-text" style="max-width:640px;">
                Durability is a sustainability strategy in its own right. A garment that lasts
                reduces the need for replacement, making rigorous quality control one of our most
                direct levers.
            </p>

            <div class="quality-section__bottom">
                <div>
                    <div class="checklist" style="margin-top:0;">
                        <div class="checklist-item">
                            <span class="checklist-item__icon checklist-item__icon--pale">
                                <svg viewBox="0 0 16 16" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5L6.5 12L13 4.5"/></svg>
                            </span>
                            <div>
                                <div class="checklist-item__title">Lab testing</div>
                                <p class="checklist-item__desc">Performance testing against shrinkage, tensile strength, colourfastness, pilling, and dimensional stability before a style enters bulk production.</p>
                            </div>
                        </div>

                        <div class="checklist-item">
                            <span class="checklist-item__icon checklist-item__icon--pale">
                                <svg viewBox="0 0 16 16" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5L6.5 12L13 4.5"/></svg>
                            </span>
                            <div>
                                <div class="checklist-item__title">Inline inspection</div>
                                <p class="checklist-item__desc">Continuous monitoring throughout production, rather than a single check at the end of the line.</p>
                            </div>
                        </div>

                        <div class="checklist-item">
                            <span class="checklist-item__icon checklist-item__icon--pale">
                                <svg viewBox="0 0 16 16" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5L6.5 12L13 4.5"/></svg>
                            </span>
                            <div>
                                <div class="checklist-item__title">Final QC</div>
                                <p class="checklist-item__desc">Every garment is inspected for visual defects and fit specifications prior to shipment, with results logged against the order record.</p>
                            </div>
                        </div>
                    </div>

                    <div class="quote-box">
                        All inspection data is centralised on PURL Studios, keeping quality records
                        traceable and actionable across every production batch &mdash; not scattered
                        across separate factory systems.
                    </div>
                </div>

                <div class="split-section__image">
                    <img loading="lazy" decoding="async" src="{{ asset('images/garment-quality-control-inspection.webp') }}" alt="Finished garments being checked against the approved sample during quality control inspection">
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         STATS SUMMARY BAR
    ============================================================ --}}
    <section class="stats-bar">
        <div class="container">
            <div class="stats-bar__grid">
                <div class="stats-bar__card">
                    <div class="stats-bar__number">14%</div>
                    <div class="stats-bar__label">Cutting Waste</div>
                    <div class="stats-bar__sub">Below industry average</div>
                </div>
                <div class="stats-bar__card">
                    <div class="stats-bar__number">2.4%</div>
                    <div class="stats-bar__label">Defective Units</div>
                    <div class="stats-bar__sub">Controlled in-line</div>
                </div>
                <div class="stats-bar__card">
                    <div class="stats-bar__number">1.8%</div>
                    <div class="stats-bar__label">Sampling Waste</div>
                    <div class="stats-bar__sub">Digital transition</div>
                </div>
                <div class="stats-bar__card">
                    <div class="stats-bar__number">32%</div>
                    <div class="stats-bar__label">Organic/Recycled Fibre</div>
                    <div class="stats-bar__sub">This season</div>
                </div>
                <div class="stats-bar__card">
                    <div class="stats-bar__number">94%</div>
                    <div class="stats-bar__label">Mono-fibre Fabrics</div>
                    <div class="stats-bar__sub">Recyclable construction</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         FOOTER
    ============================================================ --}}
    @include('partials.footer')

    @vite(['resources/js/purlstudios.js'])

</body>
</html>