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
    {{-- purlstudios.css carries the shared container, heading scale, buttons and
         palette; about.css only adds what this page needs on top. --}}
    @vite(['resources/css/purlstudios.css', 'resources/css/about.css'])
    @include('partials.seo', [
        'metaTitle' => "About Purl Studios — Apparel Manufacturing in Pakistan",
        'metaDescription' => "Purl Studios is building a better way to make garments, connecting global brands with trusted factories in Faisalabad and Karachi.",
        'metaImage' => 'images/about-hero-phone.jpg',
        // Structured data: AboutPage describing the company and its founder,
        // plus a breadcrumb. Only facts that are visible on this page.
        'metaSchema' => [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'AboutPage',
                    'name' => 'About Purl Studios',
                    'url' => 'https://purlstudios.com/about',
                    'description' => 'Purl Studios is building a better way to make garments, connecting global brands with trusted factories in Faisalabad and Karachi.',
                    'mainEntity' => [
                        '@type' => 'Organization',
                        'name' => 'Purl Studios',
                        'url' => 'https://purlstudios.com/',
                        'logo' => 'https://purlstudios.com/images/purl-studios-final.png',
                        'founder' => ['@type' => 'Person', 'name' => 'Umair Bajwa', 'jobTitle' => 'Founder'],
                        'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'PK'],
                        'email' => 'info@purlstudios.com',
                        'telephone' => '+1-346-805-8224',
                    ],
                ],
                [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://purlstudios.com/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => 'https://purlstudios.com/about'],
                ],
            ],
            ],
        ],
    ])
</head>

<body>
    {{-- Shared navbar, unchanged --}}
    @include('partials.navbar')

    {{-- ============ HERO ============ --}}
    <header class="ab-hero">
        <div class="ps-container">
            <h1 class="ab-hero-title">About<br>Purl Studios</h1>
            <p class="ab-hero-sub">Building a Better Way to Make Garments</p>

            <div class="ab-hero-media">
                <img src="{{ asset('images/about-hero-phone.webp') }}"
                     alt="The Purl Studios app — build the fashion brand you believe in"
                     width="1600" height="1200" fetchpriority="high">
            </div>
        </div>
    </header>

    {{-- ============ BELIEF ============ --}}
    <section class="ab-belief">
        <div class="ps-container">
            <p class="ab-belief-lead">Purl Studios was built with a simple belief:</p>

            <p class="ab-belief-statement">
                Great brands shouldn't have to choose between quality, speed,
                profitability, and a more responsible way of producing.
            </p>

            <img loading="lazy" decoding="async" class="ab-belief-mark" src="{{ asset('images/about-belief-icon.png') }}"
                 alt="Purl Studios belief mark" width="160" height="160" aria-hidden="true">

            <p class="ab-belief-body">
                We started <strong>Purl Studios</strong> after seeing how complicated garment manufacturing
                can become for growing brands. Finding the right factory is only the
                beginning. That's when the real gauntlet starts:
            </p>
        </div>
    </section>

     {{-- ============ FOUNDER STORY ============ --}}
    <section class="ab-founder">
        <div class="ps-container">
            <div class="ab-founder-panel">
                <div class="quote-box">
                <img loading="lazy" decoding="async" src="{{ asset('images/quotes.png') }}" alt="Quotation mark" width="64" height="48" aria-hidden="true">
                <p class="ab-founder-eyebrow">Founder Story</p>
                </div>

                <h2 class="ab-founder-title">
                    I Started Purl Because Manufacturing
                    <span class="ab-founder-title-accent">Shouldn't Be This Complicated.</span>
                </h2>

                <div class="ab-founder-body">
                    <div class="ab-founder-col">
                        <p>
                            Behind every great fashion brand is a supply chain. But for many
                            brands, that supply chain becomes one of their biggest
                            challenges. I experienced this firsthand.
                        </p>
                        <p>
                            Manufacturing often involves working with multiple suppliers,
                            factories, and departments; managing timelines, minimum
                            quantities, samples, and quality issues; tracking production
                            updates; and handling endless follow-ups. And the bigger a brand
                            becomes, the more complicated it can get.
                        </p>

                        <div class="ab-founder-person">
                            <img class="ab-founder-avatar"
                                 src="{{ asset('images/about-founder.webp') }}"
                                 alt="Umair Bajwa, Founder of Purl Studios"
                                 width="84" height="84" loading="lazy">
                            <div>
                                <p class="ab-founder-name">Umair <span>Bajwa</span></p>
                                <p class="ab-founder-role">Founder, Purl Studios</p>
                            </div>
                        </div>
                    </div>

                    <div class="ab-founder-col">
                        <p>
                            I believed there had to be a better way. So I started Purl
                            Studios with a simple mission: Make garment manufacturing easier
                            for brands and better for the supply chain.
                        </p>
                        <p>
                            Purl was built to connect the capabilities of Pakistan's
                            manufacturing ecosystem and make them accessible through one
                            coordinated production partner.
                        </p>
                        <p>
                            Today, our vision goes beyond making garments. We're building a
                            more flexible manufacturing system where brands can produce
                            according to demand, move faster, reduce unnecessary inventory,
                            and maintain the quality their customers expect.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ TWO WAYS TO BUILD ============ --}}
    <section class="ab-ways">
        <div class="ps-container">
            <h2 class="ab-section-title ab-section-title--center">Two Ways to Build</h2>

            <div class="ab-ways-grid">
                <article class="ab-way-card">
                    <span class="ab-way-num">01</span>
                    <h3>Manufacturing Built Around Brands</h3>
                    <p>
                        Most brands are forced to fit into rigid manufacturing systems fixed
                        minimums, fixed timelines, fixed processes that don't bend regardless
                        of what the brand actually needs. At PURL Studio, it works the other
                        way. Our process adapts to your product, your pace, and your growth
                        stage, not the other way around.
                    </p>
                </article>

                <article class="ab-way-card">
                    <span class="ab-way-num">02</span>
                    <h3>Brands Built Around Manufacturing</h3>
                    <p>
                        For most companies, manufacturing is treated as a hurdle to clear
                        before the real business begins. We believe it should be the opposite:
                        a foundation strong enough that brands can build their entire growth
                        strategy on it, knowing production won't be what holds them back.
                    </p>
                </article>
            </div>

            <div class="ab-cycle">
                <img src="{{ asset('images/about-brand-cycle.webp') }}"
                     alt="The power of Made Around Brands — manufacturing turns ideas into products, brands bring products to people, and brands are built around manufacturing"
                     width="1400" height="933" loading="lazy">
            </div>
        </div>
    </section>

    {{-- ============ BUILT FOR THE NEXT GENERATION ============ --}}
    <section class="ab-next">
        <div class="ps-container">
            <h2 class="ab-section-title ab-next-title">
                <span class="ab-blob" aria-hidden="true"></span>
                Built for the Next<br>Generation of Brands
            </h2>

            <div class="ab-next-grid">
                <div class="ab-next-visual">
                        <video autoplay loop muted playsinline  controlslist="nodownload nofullscreen noremoteplayback"
    disablepictureinpicture
     src="{{ asset('images/about-video1.mp4') }}"
                            alt="The Purl Studios manufacturing platform"
                            width="1000" height="1080" loading="lazy" controls>
                        </video>
                </div>

                <div class="ab-next-text">
                    <h3>More Than a Manufacturer</h3>
                    <p>
                        Purl Studios is not designed solely for established fashion companies.
                        We aim to support emerging brands in developing products without
                        requiring them to become manufacturing experts. Whether you are
                        launching a first collection, developing a new product, replenishing a
                        bestseller, or scaling an established line, our goal is to provide the
                        capabilities you need without adding unnecessary complexity to the
                        manufacturing process
                    </p>
                    <p>
                        You shouldn't have to gamble your cash flow on inventory you aren't
                        sure you can sell. We don't want Purl Studios to be known as simply
                        another garment manufacturer. We are building a manufacturing platform
                        and production partner designed around transparency, flexibility,
                        technology, and long-term relationships
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ MISSION / VISION ============ --}}
    <section class="ab-mv">
        <div class="ps-container">
            <div class="ab-mv-block">
                <h2 class="ab-section-title">Our Mission</h2>
                <p>
                    To make high-quality garment manufacturing more accessible, transparent,
                    flexible, and responsible for brands worldwide, helping them create better
                    products, produce smarter quantities, reduce unnecessary waste and excess
                    dead stock, move faster, protect their cash flow, and build for the long
                    term.
                </p>
            </div>

            <div class="ab-mv-block">
                <h2 class="ab-section-title">Our Vision</h2>
                <p>
                    We envision a future where brands are no longer forced to choose between
                    speed and quality, growth and responsibility, or profitability and
                    sustainability a future where manufacturing is connected, transparent, and
                    responsive to real demand; where production adapts as brands grow; where
                    technology connects brands with the right manufacturing capabilities; and
                    where fewer resources are wasted due to inflexible supply chains. That is
                    the future PURL Studio is building.
                </p>
            </div>

            <div class="ab-mv-media">
                <video autoplay muted loop playsinline
                       poster="{{ asset('images/about-factory-poster.jpg') }}">
                    <source src="{{ asset('images/purl-studios.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
    </section>

   

    {{-- ============ CTA ============ --}}
    <section class="ab-cta">
        <div class="ps-container">
            <div class="ab-cta-panel">
                <h2 class="ab-cta-title">
                    Ready<span class="ab-cta-chip" aria-hidden="true"><img
                        src="{{ asset('images/about-fabric-rolls.jpg') }}" alt="Rolls of fabric ready for garment production"
                        width="510" height="315" loading="lazy"></span>to Make Your
                    <br>Next Move?
                </h2>
                <p class="ab-cta-sub">
                    Create better products, smarter quantities, and a more resilient
                    production process with Purl Studios.
                </p>
                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="button ab-cta-btn" data-turbo="false">
                    <span class="button__flair"></span>
                    <span class="button__label">Start Your Project</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============ CTA ROW ============ -->
     @include('partials.cta-row')
      <!-- ============ FOOTER ============ -->
    <!-- ========= Php partials footer =========== -->
     @include('partials.footer')

    @vite(['resources/js/purlstudios.js'])
</body>
</html>