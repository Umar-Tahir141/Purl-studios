<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    {{-- reload should start at the top of the page, not the last-scrolled section --}}
    <script>
        if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }
        // Set before paint so the scroll-reveal styles only apply when JS runs.
        document.documentElement.classList.add('hv-js');
    </script>
    {{-- Neutral Sans is the brand face, and THIS stylesheet is the only
         thing that declares the family. navbar.css, purlstudios.css and the
         page stylesheets all name 'Neutral Sans' directly, so when this link
         was dropped the navbar and every heading silently fell back to the
         browser's default sans. It stays until a licensed copy is self-hosted
         in public/fonts. Archivo below is only the fallback if this host is
         unreachable - it is not a replacement. --}}
    @include('partials.font-neutral')
    {{-- Archivo is only the fallback face, so it loads without blocking render. --}}
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"></noscript>
    {{-- The hero poster is the LCP element: fetch it first. --}}
    <link rel="preload" as="image" href="{{ asset('images/vid-poster.webp') }}" fetchpriority="high">
    {{-- purlstudios.css keeps the shared palette, container, buttons and type
         helpers that about/terms also rely on; home-v2.css is homepage-only. --}}
    @include('partials.inline-css', ['entries' => ['resources/css/purlstudios.css', 'resources/css/home-v2.css']])
    @include('partials.seo', [
        'metaTitle' => "Low MOQ Clothing Manufacturer in Pakistan | Purl Studios",
        'metaDescription' => "Low MOQ clothing manufacturer in Pakistan. Custom apparel from 50 pieces per style, with sampling, production, QC and delivery.",
        'metaImage' => 'images/finished-denim-garment-manufacturing-og.jpg',
        'metaOrganization' => true,
    ])
</head>

<body class="hv-page">
    @include('partials.navbar')

    {{-- ============================ HERO ============================ --}}
    <header class="hv-hero hv-hero--video">
        {{-- Sewing-machine footage as the hero background (moved up from the
             old standalone video section). Muted/looping/decorative, so it is
             aria-hidden; home-v2.js starts playback and skips it for users who
             prefer reduced motion. The overlay keeps the dark copy readable. --}}
        <div class="hv-hero-media" aria-hidden="true">
            <video id="hvVideo"
                   poster="{{ asset('images/vid-poster.webp') }}"
                   data-webm="{{ asset('images/hero-sewing-bg.webm') }}"
                   data-mp4="{{ asset('images/hero-sewing-bg.mp4') }}"
                   autoplay
                   playsinline
                   muted
                   loop
                   preload="auto"></video>
            {{-- Exactly ONE full-quality file is ever requested. Apple devices (every
                 iPhone/iPad browser, and Safari on Mac) get the H.264 MP4, which they
                 always play. Everything else gets the smaller VP9 WebM, falling back
                 to the MP4 if WebM is not supported. Listing both as <source> tags
                 let both download. --}}
            <script>
                (function () {
                    var v = document.getElementById('hvVideo');
                    if (!v) return;
                    var ua = navigator.userAgent || '';
                    var ios = /iPad|iPhone|iPod/.test(ua) || (/Macintosh/.test(ua) && navigator.maxTouchPoints > 1);
                    var safari = /Safari/.test(ua) && !/Chrome|Chromium|Android|Edg\//.test(ua);
                    var webm = !!v.canPlayType && v.canPlayType('video/webm; codecs="vp9"') !== '';
                    v.muted = true;
                    v.src = (!ios && !safari && webm) ? v.dataset.webm : v.dataset.mp4;
                })();
            </script>
        </div>
        <span class="hv-hero-overlay" aria-hidden="true"></span>
        <span class="hv-hero-glow" aria-hidden="true"></span>

        <div class="ps-container">
            {{-- SEO: the keyword line is the page's single H1; the large display
                 line below is a styled <p>. Visually identical to before - the only
                 computed-style difference (h1 bold default) is reset in home-v2.css. --}}
            <h1 class="hv-hero-eyebrow" data-rise>Low MOQ clothing manufacturing in Pakistan. Build better.</h1>

            <p class="hv-hero-title" data-rise>
                The <em>Future</em> of<br>
                Garment Manufacturing<br>
                Is More Flexible.
            </p>

            <div class="hv-hero-body">
                <div class="hv-hero-copy" data-rise>
                    <p class="hv-hero-lead">
                        We help ambitious brands manufacture high-quality garments through a
                        faster, more transparent, and more responsible supply chain.
                    </p>
                    <p class="hv-hero-sub">
                        Purl Studios connects brands with specialized manufacturing capabilities
                        across Pakistan bringing sourcing, product development, production,
                        quality control, and fulfillment together through one coordinated partner.
                    </p>
                </div>
            </div>

            <div class="hv-hero-foot">
                <ul class="hv-chips" data-rise>
                    <li><span>For fashion</span> brands</li>
                    <li><span>DTC</span> brands</li>
                    <li><span>Emerging</span> labels</li>
                    <li><span>Established</span> retailers</li>
                </ul>

                <div class="hv-hero-actions" data-rise>
                    <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                       class="hv-btn hv-btn--solid" data-turbo="false">
                        Start Your Project <span aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('how-works') }}" class="hv-btn hv-btn--outline">
                        Explore How Purl Works
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- ============================ FOUNDER ============================ --}}
    <section class="hv-founder">
        <div class="ps-container">
            <div class="hv-founder-grid">
                <div class="hv-founder-copy" data-rise>
                    <p class="hv-eyebrow hv-eyebrow--plain">The Vision Behind Purl Studios</p>
                    <h2 class="hv-founder-title">Meet <br><em>UMAIR BAJWA</em></h2>
                    <p class="hv-founder-role">FOUNDER &amp; CEO</p>
                    <p class="hv-founder-text">
                        What began with a vision for better apparel manufacturing has grown into a
                        commitment to quality, craftsmanship, and lasting partnerships. Discover the
                        story behind Purl Studios and the people shaping what we make.
                    </p>
                    <a href="{{ route('about') }}" class="hv-link">
                        Discover Our Story <span aria-hidden="true">↗</span>
                    </a>
                </div>

                <figure class="hv-founder-photo" data-rise>
                    <img src="{{ asset('images/founder-image-home.webp') }}"
                         alt="Umair Bajwa, Founder and CEO of Purl Studios"
                         width="900" height="1000" loading="lazy">
                </figure>
            </div>
        </div>
    </section>

    {{-- ============================ THE PROBLEM ============================ --}}
    <section class="hv-problem">
        <div class="ps-container">
            <p class="hv-eyebrow" data-rise>The Problem</p>
            <h2 class="hv-h2 hv-h2--center" data-rise>
                Your Brand Shouldn't Have to<br>
                <span class="hv-purple">Manage Manufacturing.</span>
            </h2>

            <ul class="hv-prob-cards">
                @foreach ([
                    ['01', 'Too many suppliers.'],
                    ['02', 'Too much inventory.'],
                    ['03', 'Too much dead stock.'],
                    ['04', 'Too little visibility.'],
                ] as $card)
                    <li class="hv-prob-card" data-rise>
                        <span class="hv-prob-num">{{ $card[0] }}</span>
                        <p>{{ $card[1] }}</p>
                    </li>
                @endforeach
            </ul>

            <p class="hv-prob-foot" data-rise>
                Traditional production is slow, fragmented, and often built around large commitments.<br>
                You should be building your brand not chasing factories.
            </p>
        </div>
    </section>

    {{-- ============================ THE PURL SOLUTION ============================ --}}
    <section class="hv-solution">
        <div class="ps-container">
            <div class="hv-solution-grid">
                <div data-rise>
                    <p class="hv-eyebrow hv-eyebrow--left">The Purl Solution</p>
                    <h2 class="hv-h2">One Partner. <br>Multiple Abilities.</h2>

                    <p class="hv-body">
                        Purl Studios connects your brand to a network of specialized manufacturing
                        partners through a single coordinated production system.
                    </p>
                    <p class="hv-body">
                        From sourcing and sampling to production and quality control, we manage the
                        complexity behind your garments. See the
                        <a href="{{ route('how-works') }}">seven stages we run from tech pack to
                        delivery</a>, or browse the
                        <a href="{{ route('capabilities') }}">fabrics, washes and finishing we
                        produce in-house</a>.<br>
                        Produce smarter. Move faster. Waste less.
                    </p>

                    <figure class="hv-solution-map">
                        <img src="{{ asset('images/pakistan-apparel-network.webp') }}"
                             srcset="{{ asset('images/pakistan-apparel-network-700.webp') }} 700w, {{ asset('images/pakistan-apparel-network.webp') }} 1308w"
                             sizes="(max-width: 900px) 92vw, 650px"
                             alt="Map of the Purl Studios apparel manufacturing network across Pakistan, with partner factories connected to a single product"
                             width="1308" height="876" loading="lazy" decoding="async">
                    </figure>
                </div>

                <div class="hv-network" data-rise>
                    <h3 class="hv-network-title">One Network. <br>Built Around Your <br>Product.</h3>
                    <img class="hv-network-arrow" src="{{ asset('images/one-networkarrow.png') }}"
                         alt="Arrow linking fashion brands to the Purl Studios manufacturing network" width="220" height="150" loading="lazy">
                    <p class="hv-network-sub">More Than a Factory</p>
                    <p class="hv-network-text">
                        No single factory is right for every product. That's why Purl Studios doesn't
                        lock you into one production line we connect your brand with a curated network
                        of specialized manufacturing partners across Pakistan, each selected for a
                        specific capability, material, or process. Whether it's knitwear, denim,
                        embroidery, or technical fabrics, we match your product to the partner best
                        equipped to make it, not the one that happens to be available. The result:
                        better quality, tighter specialization, and a supply chain that flexes around
                        what you're actually building.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ SUSTAINABILITY ============================ --}}
    <section class="hv-sustain">
        <div class="ps-container">
            <div class="hv-sustain-grid">
                <div class="hv-sustain-card" data-rise>
                    <p class="hv-eyebrow hv-eyebrow--left">Sustainability</p>
                    <h2 class="hv-h2">
                        <em class="hv-purple">Smarter Production</em><br>
                        Is Better for Everyone
                    </h2>
                    <p class="hv-body">
                        Better production isn't just better for the business it's better for the
                        resources that go into every garment. By reducing unnecessary processes,
                        replenishing what already works, and responding to real demand rather than
                        forecasts, we cut dead-stock risk at the source. Less overproduction. Less
                        fabric, water, and labor are spent on garments that never sell.
                    </p>
                    <p class="hv-quote">Make what's needed, when it's needed, nothing more.</p>
                </div>

                <figure class="hv-sustain-photo" data-rise>
                    <img src="{{ asset('images/hand-embroidery-knitwear-production.webp') }}"
                             srcset="{{ asset('images/hand-embroidery-knitwear-production-700.webp') }} 700w, {{ asset('images/hand-embroidery-knitwear-production.webp') }} 1000w"
                             sizes="(max-width: 900px) 92vw, 650px"
                         alt="Hand embroidery and knitwear produced within the Purl Studios network"
                         width="1000" height="1368" loading="lazy" decoding="async">
                </figure>
            </div>
        </div>
    </section>

    {{-- ============================ QUALITY ASSURANCE ============================ --}}
    <section class="hv-quality">
        <div class="ps-container">
            <p class="hv-eyebrow hv-eyebrow--left" data-rise>Quality Assurance</p>

            <div class="hv-quality-head">
                <h2 class="hv-h2" data-rise>
                    <em class="hv-purple">Quality</em> Isn't <br>Inspected. It's <br>embedded in.
                </h2>
                <p class="hv-body" data-rise>
                    Most quality control happens at the end, after the damage is already done. Ours
                    doesn't. Every stage of production is a checkpoint, not just the last one.
                    Because catching a flaw after a thousand units have been made isn't quality
                    control; it's damage control.
                </p>
            </div>

            <ul class="hv-qa-grid">
                @foreach ([
                    ['01', 'Standardized Checkpoints', 'Cutting, stitching, washing, and finishing each stage is verified before it moves to the next. Problems get caught at the source, not discovered in a finished batch.'],
                    ['02', 'One Standard, Every Partner', "Specialization doesn't mean inconsistency. Every partner in the network, regardless of their specialization, is held to the same benchmark."],
                    ['03', 'Approved in Reality, Not on Paper', 'No full production run begins without a physical sample that has been reviewed and signed off. Specs are a starting point; approval only happens once we can hold the product in hand.'],
                    ['04', 'Full Traceability', 'Every order is tracked through every stage. If something needs adjusting, we know exactly where and fix it before it scales into a bigger problem.'],
                ] as $qa)
                    <li class="hv-qa-card" data-rise>
                        <span class="hv-qa-num">{{ $qa[0] }}</span>
                        <h3>{{ $qa[1] }}</h3>
                        <p>{{ $qa[2] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ============================ CAPABILITIES ============================ --}}
    @php
        $capabilities = [
            ['no' => '01', 'name' => 'Knitwear',
             'img' => 'knitwear-garment-production.webp',
             'text' => 'From basics to structured knits, produced by partners who specialize in fabric behavior, shrinkage control, and finish consistency, not just volume.'],
            ['no' => '02', 'name' => 'Embroidery &amp; Detailing',
             'img' => 'embroidery-detailing-production.webp',
             'text' => 'Hand and machine embroidery, prints, and embellishments are executed by partners who specialize in detailed work rather than general assembly.'],
            ['no' => '03', 'name' => 'Embellishment',
             'img' => 'embellishment-beadwork-sequins-production.webp',
             'text' => 'Beadwork, appliqué, prints, and other decorative work handled by partners equipped to handle fine detail applications without compromising the garment.'],
            ['no' => '04', 'name' => 'Packaging',
             'img' => 'custom-garment-packaging-production.webp',
             'text' => 'Considered packaging that protects your product down to every detail. From materials to finishing, we make sure packaging is as considered as what\'s inside.'],
        ];
    @endphp

    <section class="hv-cap">
        <div class="ps-container">
            <p class="hv-eyebrow hv-eyebrow--left" data-rise>Capabilities</p>
            <h2 class="hv-h2" data-rise>
                Every Category. The <em class="hv-purple">Right Partner</em> <br>for Each One.
            </h2>
            <p class="hv-cap-note" data-rise>
                We don't force every product through the same line. Our network spans specialized
                partners across Pakistan each one built around a specific capability, not a general one.
            </p>
            <p class="hv-cap-note hv-cap-note--lead" data-rise>
                without forcing your product into someone else's specialty.
            </p>
            <p class="hv-cap-note" data-rise>
                Fabric sourcing, dyeing and washing, screen printing, embellishment, custom
                branding and packaging are all covered in detail on our
                <a href="{{ route('capabilities') }}">Capabilities</a> page.
            </p>

            <div class="hv-cap-grid" data-rise>
                <ul class="hv-cap-tabs" role="tablist" aria-label="Manufacturing capabilities">
                    @foreach ($capabilities as $i => $cap)
                        <li role="presentation">
                            <button type="button" role="tab"
                                    class="hv-cap-tab{{ $i === 0 ? ' is-active' : '' }}"
                                    id="cap-tab-{{ $cap['no'] }}"
                                    aria-controls="cap-panel-{{ $cap['no'] }}"
                                    aria-selected="{{ $i === 0 ? 'true' : 'false' }}">
                                <span class="hv-cap-tab-name">{!! $cap['name'] !!}</span>
                                <span class="hv-cap-tab-no">{{ $cap['no'] }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>

                <div class="hv-cap-panels">
                    @foreach ($capabilities as $i => $cap)
                        <div class="hv-cap-panel{{ $i === 0 ? ' is-active' : '' }}"
                                 id="cap-panel-{{ $cap['no'] }}"
                                 role="tabpanel"
                                 aria-labelledby="cap-tab-{{ $cap['no'] }}"
                                 @if ($i !== 0) hidden @endif>
                            {{-- Hidden tab panels must NOT be loading="lazy": a lazy image inside a
                                 hidden panel never starts downloading until its tab is clicked,
                                 which is why the other tabs looked slow. They load up front at low
                                 priority so switching tabs is instant. --}}
                            <img src="{{ asset('images/' . $cap['img']) }}"
                                 alt="{{ strip_tags($cap['name']) }} produced within the Purl Studios network"
                                 width="1096" height="350" decoding="async"
                                 @if ($i === 0) loading="lazy" @else fetchpriority="low" @endif>
                            <h3>{{ $cap['no'] }} / {!! $cap['name'] !!}</h3>
                            <p>{{ $cap['text'] }}</p>
                            <p class="hv-cap-quote">"Every stitch calibrated to your specification."</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="hv-cta-row" data-rise>
                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="hv-btn hv-btn--solid" data-turbo="false">
                    Start Your Project <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ============================ WHY PURL STUDIO ============================ --}}
    <section class="hv-why">
        <div class="ps-container">
            <p class="hv-eyebrow hv-eyebrow--left" data-rise>Why Purl Studio</p>
            <h2 class="hv-h2" data-rise>
                A Manufacturing Process Built<br>
                Around Your <em class="hv-purple">Product</em>
            </h2>

            <ul class="hv-why-grid">
                @foreach ([
                    ['Specialization Over Convenience', 'Purl Studios operates through a curated network of specialized manufacturing partners, each selected for their expertise in a specific category. Every product is assigned to the partner with the optimal capabilities for its requirements.'],
                    ['One Point of Contact, Not a Dozen Vendors', 'No juggling multiple factories, follow-ups, or miscommunication across suppliers. One network, one point of accountability for every product category.'],
                    ['No Guesswork on Quality', 'Every partner is held to the same standard, checked at every stage, not just at final inspection. What you approve is what you get.'],
                    ['Production That Matches Demand', 'We produce closer to real demand, reducing dead stock and wasted capital.'],
                    ['Full Visibility, Start to Finish', 'Know exactly where your product is in production, no chasing updates, no black-box manufacturing.'],
                    ['The Right Partner for Every Product', "Denim, knitwear, embroidery, and embellishment are each handled by a specialist, not a generalist stretched across categories they don't excel at."],
                ] as $why)
                    <li class="hv-why-card" data-rise>
                        <span class="hv-why-rule" aria-hidden="true"></span>
                        <h3>{{ $why[0] }}</h3>
                        <p>{{ $why[1] }}</p>
                    </li>
                @endforeach
            </ul>

            <p class="hv-quote hv-quote--wide" data-rise>
                Manufacturing that runs the way it should, so you can focus on the brand, not the factory floor.
            </p>

            <p class="hv-body hv-body--center" data-rise>
                Wondering about minimum order quantities, sampling time or what a tech pack
                needs to contain? Those are answered on our
                <a href="{{ route('faqs') }}">FAQs</a> page. Ready to talk through a specific
                style? <a href="{{ route('contact') }}">Contact our sourcing team</a> - we
                reply within one business day.
            </p>

            <div class="hv-cta-row" data-rise>
                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="hv-btn hv-btn--solid" data-turbo="false">
                    Start Your Project <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ============================ COMPARISON ============================ --}}
    <section class="hv-vs">
        <div class="ps-container">
            <h2 class="hv-vs-title" data-rise>
                <span class="hv-vs-line">Traditional Manufacturing</span>
                <span class="hv-vs-badge">Vs</span>
                <span class="hv-vs-line">Purl Studios</span>
            </h2>

            <div class="hv-vs-table-wrap" data-rise>
                <table class="hv-vs-table">
                    <thead>
                        <tr><th scope="col">Features</th><th scope="col">Purl Studio</th><th scope="col">Traditional</th></tr>
                    </thead>
                    <tbody>
                        @foreach ([
                            'Supplier Management',
                            'Single Point of Contact',
                            'Production Scheduling &amp; Planning',
                            'Live Production Tracking',
                            'Transparent Pricing',
                            'End to end project management',
                        ] as $feature)
                            <tr>
                                <th scope="row">{!! $feature !!}</th>
                                <td><img src="{{ asset('images/purl-tick.png') }}" alt="Yes" width="20" height="20" loading="lazy"></td>
                                <td><img src="{{ asset('images/purl-cross.png') }}" alt="No" width="20" height="20" loading="lazy"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="hv-vs-cta" data-rise>
                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="hv-btn hv-btn--solid" data-turbo="false">
                    Start Your Project <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>


    {{-- ============================ UNIFIED PLATFORM ============================ --}}
    @php
        $unified = [
            ['Real-Time Brand Dashboard',
             'Get a live overview of your entire operation products, sampling, production, and billing all in one place.',
             'real-time-brand-dashboard-overview.webp', 'lav'],
            ['End to End Pipeline Visibility',
             'Track every product\'s journey from "Under Review" to "Sampling" to "In Production" to "Billing", with zero guesswork on where things stand.',
             'order-pipeline-tracking-dashboard.webp', 'pink'],
            ['Data Driven Order Insights',
             'Monitor order volume trends over time, so you can spot growth patterns and plan ahead with confidence',
             'order-insights-analytics-dashboard.webp', 'mint'],
            ['Unified Brand Control Center',
             'Manage products, samples, production, billing, and communication with your team without switching between multiple tools or platforms.',
             'brand-control-center-dashboard.webp', 'peach'],
        ];
    @endphp

    <section class="hv-unified">
        <div class="ps-container">
            <div class="hv-unified-head">
                <h2 class="hv-h2 hv-h2--center" data-rise>
                    Unified Platform For<br>
                    <em class="hv-purple">Global Production</em>
                </h2>
                <p class="hv-unified-lead" data-rise>
                    Using our platform, you can seamlessly extend your supply chain through a network
                    offering virtually limitless capacity and specialized manufacturing capabilities.
                    From design to delivery, every step is managed through a single, unified system
                    manufacturing at the touch of a button.
                </p>
            </div>

            <ul class="hv-uni-rows">
                @foreach ($unified as $i => $row)
                    <li class="hv-uni-row hv-uni-row--{{ $row[3] }}{{ $i % 2 ? ' hv-uni-row--flip' : '' }}" data-rise>
                        <div class="hv-uni-copy">
                            <h3>{{ $row[0] }}</h3>
                            <p>{{ $row[1] }}</p>
                        </div>
                        <div class="hv-uni-shot">
                            <img src="{{ asset('images/' . $row[2]) }}"
                                 alt="{{ $row[0] }} in the Purl Studios platform"
                                 width="1260" height="776" loading="lazy">
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="hv-cta-row" data-rise>
                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="hv-btn hv-btn--solid" data-turbo="false">
                    Start Your Project <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ============================ BUILT IN PAKISTAN ============================ --}}
    <section class="hv-pak">
        <div class="ps-container">
            <h2 class="hv-h2 hv-h2--center" data-rise>
                Built In Pakistan. Designed For<br>
                <em class="hv-purple">The World.</em>
            </h2>

            <p class="hv-pak-lead" data-rise>
                Pakistan has spent generations building expertise in textiles and garment manufacturing.
                This expertise is best utilized when connected with leading global brands seeking
                operational excellence. Purl Studios is our way of building that connection.
                We're starting with garments. But our ambition is much bigger
            </p>

            <figure class="hv-pak-map" data-rise>
                <img src="{{ asset('images/purl-studios-pakistan-manufacturing-network-map.webp') }}"
                     alt="The Purl Studios manufacturing network across Pakistan"
                     width="464" height="524" loading="lazy">
            </figure>

            <div class="hv-pak-foot">
                <p class="hv-quote" data-rise>
                    We aim to create a manufacturing infrastructure that enables brands to produce
                    what they need, when they need it, with greater transparency and reduced waste.
                </p>

                <div class="hv-pak-note" data-rise>
                    <p>
                        Our development process is ongoing, continuous We invite you to partner
                        with us in this endeavour.
                    </p>
                    <p class="hv-pak-sign">Founder, Purl Studios</p>
                </div>
            </div>

            <div class="hv-cta-row" data-rise>
                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="hv-btn hv-btn--solid" data-turbo="false">
                    Start Your Project <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ============================ HAVE A PROJECT IN MIND ============================ --}}
    <section class="hv-project">
        <div class="ps-container">
            <div class="hv-project-panel" data-rise>
                <img class="hv-project-bloom" src="{{ asset('images/flower.png') }}"
                     alt="Decorative purple flower graphic" width="900" height="900" aria-hidden="true" loading="lazy">

                <h2 class="hv-project-title">
                    Have a<span class="hv-project-chip" aria-hidden="true"><img
                        src="{{ asset('images/about-fabric-rolls.jpg') }}" alt="Rolls of fabric ready for garment production"
                        width="510" height="315" loading="lazy"></span>Project in Mind
                    <br>Next Move?
                </h2>

                <p class="hv-project-sub">Let us help you build something better.</p>
                <p class="hv-project-line">Purl Studios Garment Manufacturing, Reimagined.</p>

                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="hv-project-btn" data-turbo="false">Start Your Project</a>
            </div>
        </div>
    </section>

    @include('partials.footer')

    @vite(['resources/js/home-v2.js'])
</body>
</html>
