@php
    /*
     |----------------------------------------------------------------
     | How It Works - step data
     |----------------------------------------------------------------
     | Built from the Figma frame "How it works page redesigned"
     | (1441 x 11746). The type scale, spacing and colours in
     | resources/css/how-it-works.css are read from that file rather
     | than estimated.
     |
     | Steps alternate automatically: odd steps put the copy on the
     | left over #FFFFFF, even steps put the mockup on the left over
     | #F6F6F6, so adding or removing a step keeps the rhythm.
     |
     | 'lead' is the word set in Instrument Serif italic; 'rest' is the
     | remainder in Neutral Sans bold. Both are 70px / 77px / -0.5px.
     */
    $steps = [
        [
            'no' => '01', 'lead' => 'EXPLORE', 'rest' => 'THE POSSIBILITIES',
            'img' => 'explore-apparel-manufacturing-options.png',
            'alt' => 'Purl Studios platform screen for exploring fabrics, craft techniques and minimum order quantities',
            'points' => [
                'Explore an extensive selection of materials to ensure the optimal fit for your product requirements.',
                'Review advanced craft techniques and comprehensive production capabilities to support your design vision.',
                'View minimum order quantities tailored to your product specifications for efficient production planning.',
                'Obtain clear, upfront pricing information to facilitate informed decision-making prior to order placement.',
                'Receive detailed insights into our manufacturing locations and processes to ensure full transparency throughout production.',
            ],
        ],
        [
            'no' => '02', 'lead' => 'SHAPE', 'rest' => 'YOUR PRODUCT',
            'img' => 'build-custom-product-tech-pack.png',
            'alt' => 'Creating a new custom garment product in the Purl Studios tech pack builder',
            'points' => [
                'Build your product from the ground up materials, fit, construction notes, and embellishments, all in your control.',
                'Use ready-made tech pack modules and library assets to move faster.',
                'Or skip the manual work entirely and let the Co-Pilot build it with you, conversation by conversation.',
                'Either way, your product, your specs, your pace.',
            ],
        ],
        [
            'no' => '03', 'lead' => 'UPLOAD', 'rest' => 'YOUR TECH PACK',
            'img' => 'upload-existing-garment-tech-pack.png',
            'alt' => 'Uploading an existing garment tech pack PDF to the Purl Studios platform',
            'cta' => '[upload your tech pack here]',
            'points' => [
                'Already have a tech pack ready? Upload it directly to the platform.',
                'Share your materials, measurements, construction details, and specifications in one place.',
                "Our team reviews your file to ensure it's clear and complete.",
                'Skip the manual build process and move straight into production planning.',
            ],
        ],
        [
            'no' => '04', 'lead' => 'REVIEW', 'rest' => '&amp; VALIDATION',
            'img' => 'tech-pack-review-validation.png',
            'alt' => 'Purl Studios team reviewing and validating a garment tech pack before production begins',
            'points' => [
                'We review your tech pack before production begins.',
                'And verify that all specifications are accurate, complete, and ready for manufacturing.',
                'If anything is missing or unclear, we reach out directly through the built-in chat.',
                'To ask you to clarify or fill in that missing detail before production starts.',
                'No guesswork, just clear communication before we move forward.',
            ],
        ],
        [
            'no' => '05', 'lead' => 'PRE-PRODUCTION', 'rest' => 'SAMPLE',
            'img' => 'pre-production-garment-sample.png',
            'alt' => 'Pre-production garment sample approval screen in the Purl Studios dashboard',
            'points' => [
                'Before bulk production begins, we create a sample just for your approval.',
                'It lets you check materials, fit, construction, and finishing in real life not just on paper.',
                'Review it, request adjustments, and confirm it matches your expectations exactly.',
                "Only once you've validated the quality do we move forward with larger volumes.",
            ],
        ],
        [
            'no' => '06', 'lead' => 'PRODUCTION', 'rest' => '&amp; TRACKING',
            'img' => 'garment-production-tracking-dashboard.png',
            'alt' => 'Real-time garment production tracking dashboard showing cutting, sewing and quality control stages',
            'points' => [
                'Your approval is the last checkpoint.',
                'Following approval, your order enters the production stage without delay.',
                'Receive real-time visibility into every stage of production.',
                'Follow timelines, milestones, and progress from a single dashboard.',
                'From cutting and sewing to printing and quality control, every step is documented.',
            ],
        ],
        [
            'no' => '07', 'lead' => 'LABELS', 'rest' => '',
            'img' => 'custom-garment-brand-care-labels.png',
            'alt' => 'Selecting and positioning custom brand, care and size labels on a garment in the platform',
            'points' => [
                'Choose from a comprehensive selection of brand, care, and size labels available on the platform, or upload your custom label designs to ensure full brand alignment.',
                'Easily position and preview each label directly on your product within the platform before moving to production, ensuring precise placement and visual accuracy.',
                'Verify all label specifications alongside your tech pack to maintain consistency and alignment throughout the production process.',
                'Every finished product is delivered with precise labeling, fully prepared for retail display, shelf placement, or direct-to-customer fulfillment.',
            ],
        ],
        [
            'no' => '08', 'lead' => 'PACKAGING', 'rest' => '&amp; FINISHING',
            'img' => 'garment-packaging-and-finishing.png',
            'alt' => 'Choosing garment packaging, presentation accessories and export carton options',
            'points' => [
                'Individual garment packaging, presentation accessories, and carton packaging options tailored to your product requirements.',
                'Each item may be chosen with or without custom design artwork, offering flexibility to match your brand standards.',
                'Identification details are incorporated to ensure accurate tracking, handling, and traceability throughout the supply chain.',
                'All packaging selections are formally documented within your tech pack to ensure consistent and precise execution during production.',
            ],
        ],
        [
            'no' => '09', 'lead' => 'REQUEST', 'rest' => 'QUOTE',
            'img' => 'request-sampling-production-quote.png',
            'alt' => 'Requesting a sampling and bulk production quote from a finalised garment tech pack',
            'points' => [
                'Submit a request for a sample quote based on your finalized tech pack specifications, with transparent pricing covering materials, construction, and sample development.',
                'Review and approve the quote prior to the commencement of sample production.',
                'Upon sample approval, request a formal production quote reflecting your confirmed specifications and Minimum Order Quantity.',
                'Review and approve this quote before production is scheduled, ensuring full cost transparency and accurate budgeting at every stage.',
            ],
        ],
        [
            'no' => '10', 'lead' => 'BILLING', 'rest' => '',
            'img' => 'billing-invoices-and-payments.png',
            'alt' => 'Billing dashboard showing invoice status, amounts and due dates with online card payment',
            'points' => [
                'Track payment status at a glance, whether unpaid, paid, or pending due dates.',
                'Access detailed invoice breakdowns, including amounts, issue dates, and due dates for every order.',
                'Make payments and download receipts directly through the platform, with complete financial transparency at every stage.',
            ],
        ],
        [
            'no' => 'FINAL STEP', 'lead' => 'Shipping', 'rest' => '&amp; Delivery',
            'img' => 'garment-shipping-and-delivery-tracking.png',
            'alt' => 'Shipping and delivery tracking with live shipment status and export documentation',
            'points' => [
                'Once packaging is complete, your order is prepared for dispatch to your designated destination.',
                'Shipment status and estimated delivery timelines can be tracked in real time.',
                'All relevant shipping documentation is made available directly through the platform.',
                'Products are delivered complete, on schedule, and ready for market distribution.',
            ],
        ],
        [
            'no' => 'ALWAYS AVAILABLE', 'lead' => 'Dedicated', 'rest' => 'Support Chat',
            'img' => 'dedicated-production-support-chat.png',
            'alt' => 'Built-in support chat connecting brands with the Purl Studios team at every production stage',
            'points' => [
                'Get direct access to our team through the built-in chat, available at every stage of your journey.',
                'Ask questions, request updates, or resolve issues without leaving the platform.',
                'No lengthy emails or external tools just quick, real-time communication.',
                'Support is always one message away, from your first idea to final delivery.',
            ],
        ],
    ];

    $processSchema = [
        '@context' => 'https://schema.org',
        '@type'    => 'HowTo',
        'name'     => 'How apparel manufacturing works with Purl Studios',
        'description' => 'The stages Purl Studios runs between a brand\'s first idea and a delivered production order.',
        'totalTime'   => 'P12W',
        'step' => array_map(fn ($s, $i) => [
            '@type'    => 'HowToStep',
            'position' => $i + 1,
            'name'     => trim(html_entity_decode($s['lead'] . ' ' . $s['rest'])),
            'text'     => $s['points'][0],
        ], $steps, array_keys($steps)),
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script>if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }</script>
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
    {{-- Instrument Serif carries the step numbers and the italic lead word. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/purlstudios.css', 'resources/css/how-it-works.css'])
    @include('partials.seo', [
        'metaTitle' => "How It Works - Tech Pack to Delivery | Purl Studios",
        'metaDescription' => "See how Purl Studios turns an idea into finished garments: shape your product, upload a tech pack, approve a sample, then production, labels, packaging, billing and delivery.",
        'metaImage' => 'images/build-custom-product-tech-pack.png',
        'metaSchema' => $processSchema,
    ])
</head>

<body class="hiw-page">
    @include('partials.navbar')

    {{-- ============ HERO ============ --}}
    <header class="hiw-hero">
        <div class="hiw-wrap">
            <h1 class="hiw-hero-title">From Product Concept to<br class="hiw-hero-break"> Production</h1>
            <p class="hiw-hero-sub">
                Purl Studios simplifies the product development and manufacturing process by bringing
                product specifications, sampling, production, and order management together in one
                streamlined platform.
            </p>
        </div>
    </header>

    {{-- ============ STEPS ============ --}}
    <h2 class="hiw-sr-only">The Purl Studios manufacturing process, step by step</h2>

    @foreach ($steps as $i => $step)
        <section class="hiw-step{{ $i % 2 ? ' hiw-step--alt' : '' }}" aria-labelledby="hiw-step-{{ $i }}">
            <div class="hiw-wrap hiw-step-grid">

                <figure class="hiw-step-shot">
                    <img src="{{ asset('images/' . $step['img']) }}"
                         alt="{{ $step['alt'] }}"
                         width="1560" height="1160"
                         @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                </figure>

                <div class="hiw-step-copy">
                    <p class="hiw-step-no">{{ $step['no'] }}</p>

                    <h3 class="hiw-step-title" id="hiw-step-{{ $i }}">
                        <em>{{ $step['lead'] }}</em>@if ($step['rest'])<span>{!! $step['rest'] !!}</span>@endif
                    </h3>

                    <ul class="hiw-step-points">
                        @foreach ($step['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>

                    @if (!empty($step['cta']))
                        <p class="hiw-step-cta">
                            <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                               data-turbo="false">{{ $step['cta'] }}</a>
                        </p>
                    @endif
                </div>

            </div>
        </section>
    @endforeach

    {{-- ============ CLOSING CTA ============ --}}
    <section class="hiw-outro">
        <div class="hiw-wrap">
            <p class="hiw-outro-lead">
                Every stage above runs inside one platform, so you approve the work and watch it move
                instead of chasing separate suppliers for updates. Orders start at 50 units per style.
            </p>
            <div class="hiw-outro-actions">
                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="hiw-btn hiw-btn--solid" data-turbo="false">
                    Start Your Project <span aria-hidden="true">&#8599;</span>
                </a>
                <a href="{{ route('capabilities') }}" class="hiw-btn hiw-btn--outline">
                    Explore Capabilities
                </a>
            </div>
            <p class="hiw-outro-links">
                Indicative costs are on <a href="{{ route('pricing') }}">Pricing</a>, and the short
                answers on MOQ, sampling and lead times are on <a href="{{ route('faqs') }}">FAQs</a>.
            </p>
        </div>
    </section>

    @include('partials.cta-row')
    @include('partials.footer')

    @vite(['resources/js/purlstudios.js'])
</body>
</html>
