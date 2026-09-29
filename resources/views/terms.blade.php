@php
    /*
     |--------------------------------------------------------------------------
     | Terms & Conditions — clause copy
     |--------------------------------------------------------------------------
     | Section order, numbering and headings are taken verbatim from the Figma
     | "Terms & Conditions" frame. Clause 01 opens with the copy that exists in
     | the design; the remaining bodies are written to the same voice.
     */
    $clauses = [
        [
            'no'    => '01',
            'title' => 'Order Confirmation',
            'open'  => true,
            'body'  => [
                'From concept to completion, we offer full-range capabilities across every stage of garment production. Our services span design and development, fabric sourcing, manufacturing, embellishment, washing and finishing, branding, and packaging.',
                'No order shall be considered binding until a written order confirmation has been issued by Purl Studios. The confirmation shall state the agreed styles, quantities, unit price, delivery terms and production schedule, and shall prevail over any conflicting terms contained in the Buyer\'s purchase order.',
            ],
        ],
        [
            'no'    => '02',
            'title' => 'Product Specifications',
            'body'  => [
                'All goods shall be produced in accordance with the tech pack, artwork, measurement chart and approved samples supplied or approved by the Buyer. Any change to specifications after production has commenced must be requested in writing and may affect price, lead time and minimum quantities. Purl Studios shall not be liable for deviations arising from incomplete, ambiguous or late specifications provided by the Buyer.',
            ],
        ],
        [
            'no'    => '03',
            'title' => 'Sampling and Approval',
            'body'  => [
                'Development, fit and pre-production samples shall be supplied for the Buyer\'s review, and sampling charges, where applicable, shall be advised before development begins. Bulk production shall commence only after written approval of the pre-production sample. Approval of a sample constitutes acceptance of its construction, fit, trims and colour standard for the corresponding bulk order.',
            ],
        ],
        [
            'no'    => '04',
            'title' => 'Fabric and Accessories',
            'body'  => [
                'Fabrics, trims and accessories shall be sourced to the approved quality, composition and colour standard. Natural variation in shade, hand feel and weave is inherent to textile production and shall not constitute a defect where it falls within commercially accepted tolerances. Where the Buyer nominates a supplier, responsibility for that supplier\'s quality, pricing and delivery performance rests with the Buyer.',
            ],
        ],
        [
            'no'    => '05',
            'title' => 'Pricing and Payment Terms',
            'body'  => [
                'Prices are quoted per unit in the currency stated on the order confirmation and are based on the specifications, quantities and raw-material costs prevailing at the time of quotation. Unless otherwise agreed in writing, an advance deposit is payable on order confirmation and the balance prior to shipment. Bank charges, duties and taxes levied outside the country of manufacture are payable by the Buyer.',
            ],
        ],
        [
            'no'    => '06',
            'title' => 'Minimum Order Quantity (MOQ)',
            'body'  => [
                'Each style, fabric and colourway is subject to the minimum order quantity advised at the time of quotation. Orders placed below the stated minimum may be accepted at an adjusted unit price to cover set-up, sourcing and handling. Minimums are driven by mill and trim supplier requirements and shall be confirmed in writing before production begins.',
            ],
        ],
        [
            'no'    => '07',
            'title' => 'Production and Lead Time',
            'body'  => [
                'Lead times are calculated from the date of receipt of the advance payment or the date of written approval of the pre-production sample, whichever is later. Estimated dates are given in good faith and may be adjusted for delays in approvals, raw-material availability or circumstances beyond our reasonable control. Purl Studios shall notify the Buyer promptly of any anticipated deviation from the confirmed schedule.',
            ],
        ],
        [
            'no'    => '08',
            'title' => 'Quality Control and Inspection',
            'body'  => [
                'In-line and final inspections shall be carried out in accordance with the AQL standard agreed at the time of order confirmation. The Buyer, or a third-party inspector nominated by the Buyer, may inspect the goods at the factory prior to shipment subject to reasonable notice. Claims relating to quality must be raised in writing within fifteen (15) days of receipt of the goods and supported by evidence.',
            ],
        ],
        [
            'no'    => '09',
            'title' => 'Quantity Tolerance',
            'body'  => [
                'A tolerance of plus or minus five percent (±5%) on the confirmed order quantity is standard in apparel manufacturing and shall be accepted by the Buyer. Invoicing shall be based on the quantity actually shipped. Where a stricter tolerance is required, it must be agreed in writing before production begins and may affect the unit price.',
            ],
        ],
        [
            'no'    => '10',
            'title' => 'Packaging and Labeling',
            'body'  => [
                'Goods shall be packed, labeled and cartoned in accordance with the Buyer\'s approved packing instructions. Care labels, size labels, hangtags and barcodes shall be produced to the artwork supplied and approved by the Buyer. Purl Studios shall not be responsible for the accuracy of legal or regulatory label content supplied by the Buyer for its destination market.',
            ],
        ],
        [
            'no'    => '11',
            'title' => 'Shipping and Delivery',
            'body'  => [
                'Goods shall be delivered in accordance with the Incoterm stated on the order confirmation, and risk and title shall pass in accordance with that term. Freight forwarders nominated by the Buyer shall be booked at the Buyer\'s cost and risk. Partial shipments may be made where agreed, and each shipment shall be treated as a separate delivery for invoicing purposes.',
            ],
        ],
        [
            'no'    => '12',
            'title' => 'Export Documentation',
            'body'  => [
                'Purl Studios shall issue the commercial invoice, packing list and certificate of origin required for export from the country of manufacture. Additional documentation — including inspection certificates, GSP forms or laboratory test reports — shall be provided where requested and may be subject to additional charges. Import clearance, duties and regulatory compliance in the destination country remain the responsibility of the Buyer.',
            ],
        ],
    ];

    $tradeTerms = [
        [
            'no'    => '02',
            'title' => 'Incoterms',
            'open'  => true,
            'body'  => [
                'Delivery terms shall be governed by Incoterms 2020, as applicable. The specific term Free On Board (FOB), Cost, Insurance and Freight (CIF), Ex Works (EXW), or Delivered Duty Paid (DDP) shall be clearly specified in the order confirmation or commercial invoice and shall determine the respective responsibilities of the parties with regard to shipping, insurance, customs clearance, and risk transfer.',
            ],
        ],
        [
            'no'    => '03',
            'title' => 'Payment Security',
            'body'  => [
                'Payments shall be made by telegraphic transfer or irrevocable letter of credit as specified in the order confirmation. Where a letter of credit is used, it shall be opened through a first-class bank and shall be workable against the documents listed in the confirmation. Goods remain the property of Purl Studios until payment has been received in full.',
            ],
        ],
        [
            'no'    => '04',
            'title' => 'Quality Standards',
            'body'  => [
                'All goods shall be manufactured to the quality standard approved by the Buyer at pre-production stage and inspected against the agreed AQL level before shipment. Testing for shrinkage, colour fastness and fibre composition shall be carried out at an accredited laboratory where required. Goods meeting the approved standard and the agreed tolerances shall be deemed conforming.',
            ],
        ],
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
    {{-- purlstudios.css carries the shared container, palette and font stack;
         terms.css only adds what this page needs on top. --}}
    @vite(['resources/css/purlstudios.css', 'resources/css/terms.css'])
    @include('partials.seo', [
        'metaTitle' => "Terms & Conditions for Orders and Production | Purl Studios",
        'metaDescription' => "The terms that govern orders, sampling, production, quality control and delivery with Purl Studios.",
        'metaImage' => 'images/purl-studios-signed-agreement-document.png',
        // Structured data: the terms page as a WebPage, plus a breadcrumb.
        'metaSchema' => [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    'name' => 'Terms & Conditions',
                    'url' => 'https://purlstudios.com/terms',
                    'description' => 'The terms that govern orders, sampling, production, quality control and delivery with Purl Studios.',
                    'publisher' => ['@type' => 'Organization', 'name' => 'Purl Studios', 'url' => 'https://purlstudios.com/'],
                ],
                [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://purlstudios.com/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Terms & Conditions', 'item' => 'https://purlstudios.com/terms'],
                ],
            ],
            ],
        ],
    ])
</head>

<body class="tnc-page">
    {{-- Shared navbar, unchanged --}}
    @include('partials.navbar')

    {{-- ============ HERO ============ --}}
    <header class="tnc-hero">
        <div class="ps-container">
            <div class="tnc-hero-grid">
                <h1 class="tnc-hero-title">Terms &amp;<br>Conditions</h1>

                <div class="tnc-hero-art">
                    <img src="{{ asset('images/purl-studios-signed-agreement-document.webp') }}"
                         alt="A Purl Studios agreement with twelve active clauses, verified"
                         width="1226" height="929" fetchpriority="high">
                </div>
            </div>
        </div>
    </header>

    {{-- ============ INTRO ============ --}}
    <section class="tnc-intro">
        <div class="ps-container">
            <div class="tnc-intro-block">
                <h2 class="tnc-h2">Every Brand Starts With an Idea.</h2>
                <p class="tnc-lead">
                    Every great label begins the same way: a sketch, a swatch, a feeling you
                    can't quite name yet. We take that spark and turn it into something real:
                    a fully designed garment, complete with accurate specs, materials, and a
                    manufacturer-ready tech pack. No more guesswork, no more back-and-forth
                    revisions just a straight path from your first idea to production.
                </p>
            </div>

            <div class="tnc-intro-block">
                <h2 class="tnc-h2">
                    Pakistan has long been recognized as one of the world's most capable
                    apparel manufacturing and sourcing hubs.
                </h2>
                <p class="tnc-lead">
                    Its factories produce garments for internationally recognized brands,
                    backed by skilled craftsmanship, modern production capabilities, and
                    competitive pricing. Faisalabad, often called the &ldquo;Manchester of
                    Pakistan,&rdquo; stands at the heart of this legacy, alongside Karachi's
                    strong industrial base, together forming the backbone of our sourcing
                    network. The manufacturing capability has always been here. The challenge
                    has been navigating it.
                </p>
                <p class="tnc-lead">
                    Purl Studios bridges that gap connecting global brands with Pakistan's
                    most trusted manufacturing partners.
                </p>
            </div>
        </div>
    </section>

    {{-- ============ CLAUSES ============ --}}
    <section class="tnc-clauses">
        <div class="ps-container">
            <h2 class="tnc-title">Terms &amp; Conditions</h2>

            <div class="tnc-acc" data-tnc-acc>
                @foreach ($clauses as $clause)
                    @php $open = !empty($clause['open']); @endphp
                    <div class="tnc-item{{ $open ? ' is-open' : '' }}">
                        <button type="button"
                                class="tnc-item-head"
                                aria-expanded="{{ $open ? 'true' : 'false' }}"
                                aria-controls="clause-{{ $clause['no'] }}">
                            <span class="tnc-item-num">{{ $clause['no'] }}</span>
                            <span class="tnc-item-title">{{ $clause['title'] }}</span>
                            <span class="tnc-item-toggle" aria-hidden="true"></span>
                        </button>

                        <div class="tnc-item-panel" id="clause-{{ $clause['no'] }}" role="region">
                            <div>
                                <div class="tnc-item-body">
                                    @foreach ($clause['body'] as $para)
                                        <p>{{ $para }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ AGREEMENT ============ --}}
    <section class="tnc-agreement">
        <div class="ps-container">
            <div class="tnc-agreement-grid">

                {{-- Signature card --}}
                <div class="tnc-sign">
                    <h2 class="tnc-card-title">Agreement and Acceptance</h2>
                    <p class="tnc-card-copy">
                        The placement of an order shall constitute the Buyer's acceptance of
                        all terms and conditions set forth herein. These terms and conditions
                        shall supersede any prior verbal or written communications or
                        agreements between the parties, unless expressly amended in writing
                        and signed by both parties.
                    </p>

                    <div class="tnc-fields">
                        <label class="tnc-field">
                            <span>Product Name</span>
                            <input type="text" name="tnc_product" placeholder="Enter product name here" autocomplete="off">
                        </label>

                        <label class="tnc-field">
                            <span>Buyer:</span>
                            <input type="text" name="tnc_buyer" placeholder="Enter product name here" autocomplete="off">
                        </label>

                        <label class="tnc-field">
                            <span>Authorized Representative:</span>
                            <input type="text" name="tnc_rep" placeholder="Enter product name here" autocomplete="off">
                        </label>

                        <label class="tnc-field">
                            <span>Order/PO Number:</span>
                            <input type="text" name="tnc_po" placeholder="PO Number here" autocomplete="off">
                        </label>

                        <label class="tnc-field">
                            <span>Date</span>
                            <input type="text" name="tnc_date" placeholder="Date here" autocomplete="off">
                        </label>

                        <div class="tnc-field">
                            <span>Signature and Company Stamp:</span>
                            <div class="tnc-stamp">Signature &amp; Stamp Area</div>
                        </div>
                    </div>
                </div>

                {{-- Responsibilities --}}
                <div class="tnc-resp">
                    <article class="tnc-resp-card">
                        <span class="tnc-resp-icon">
                            <img src="{{ asset('images/tnc-2.png') }}" alt="Buyer responsibilities icon" width="44" height="44" loading="lazy">
                        </span>
                        <h2 class="tnc-card-title">Buyer Responsibilities</h2>
                        <p class="tnc-card-copy">
                            The Buyer shall be responsible for providing accurate and complete
                            specifications, artwork, and reference materials required for
                            production. The Buyer shall review and approve samples, tech packs,
                            and pre-production references within the timeframe communicated at
                            the time of order confirmation. Any delay on the Buyer's part in
                            providing approvals, feedback, or requested changes shall extend the
                            production timeline accordingly, and responsibility for any resulting
                            delays shall rest with the Buyer. The Buyer shall further ensure that
                            payments are remitted in accordance with the agreed schedule and terms.
                        </p>
                    </article>

                    <article class="tnc-resp-card">
                        <span class="tnc-resp-icon">
                            <img src="{{ asset('images/tnc-3.png') }}" alt="Our responsibilities icon" width="40" height="49" loading="lazy">
                        </span>
                        <h2 class="tnc-card-title">Our Responsibilities</h2>
                        <p class="tnc-card-copy">
                            We shall produce all goods strictly in accordance with the
                            specifications, quantities, and quality standards approved by the
                            Buyer. We shall maintain the agreed quality standards throughout the
                            production process and shall promptly notify the Buyer of any
                            anticipated delays or deviations from the agreed timeline. We shall
                            further ensure that goods are appropriately packaged, labeled, and
                            documented in preparation for shipment, in accordance with the
                            agreed terms.
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ TRADE TERMS ============ --}}
    <section class="tnc-trade">
        <div class="ps-container">
            <div class="tnc-trade-grid">
                <div class="tnc-acc" data-tnc-acc>
                    @foreach ($tradeTerms as $term)
                        @php $open = !empty($term['open']); @endphp
                        <div class="tnc-item{{ $open ? ' is-open' : '' }}">
                            <button type="button"
                                    class="tnc-item-head"
                                    aria-expanded="{{ $open ? 'true' : 'false' }}"
                                    aria-controls="trade-{{ $term['no'] }}">
                                <span class="tnc-item-num">{{ $term['no'] }}</span>
                                <span class="tnc-item-title">{{ $term['title'] }}</span>
                                <span class="tnc-item-toggle" aria-hidden="true"></span>
                            </button>

                            <div class="tnc-item-panel" id="trade-{{ $term['no'] }}" role="region">
                                <div>
                                    <div class="tnc-item-body">
                                        @foreach ($term['body'] as $para)
                                            <p>{{ $para }}</p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="tnc-trade-art">
                    <img src="{{ asset('images/tnc-4.png') }}"
                         alt="Illustration of apparel trade and shipping terms" width="364" height="394" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    {{-- Shared footer, unchanged --}}
    @include('partials.footer')

    @vite(['resources/js/purlstudios.js', 'resources/js/terms.js'])
</body>
</html>
