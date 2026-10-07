{{--
    Shared SEO head block.

    Purely metadata - it renders nothing a visitor can see and changes no
    layout. Include it INSIDE <head>:

        @include('partials.seo', [
            'metaTitle'        => 'Page title under ~60 characters',
            'metaDescription'  => 'One or two sentences, under ~158 characters.',
            'metaImage'        => 'images/home-hero.jpg',   // optional
            'metaOrganization' => true,                     // homepage only
            'metaSchema'       => $someArrayOrJsonString,    // optional, page-specific JSON-LD
        ])

    metaSchema is for structured data that only one page can describe - an
    FAQPage, a HowTo, a ContactPage. Pass an array (encoded here) or a string
    of ready-made JSON. It renders as its own <script>, alongside rather than
    instead of the Organization block.

    Canonical and og:url use url()->current() rather than a hardcoded domain,
    so they always match whatever host the app is actually served on.

    This partial also declares the favicon, so every page that includes it
    gets the same icon from one place. When the icon artwork changes, bump
    $faviconVersion below: the ?v= string changes the URL, which is what
    makes browsers and Google's favicon crawler fetch the new file instead
    of serving the one they cached.
--}}
@php
    // asset()/url() are SUPPOSED to always return an absolute URL, but on
    // this deployment they have been observed to fall back to a host-less
    // path (e.g. "/images/foo.jpg" instead of "https://purlstudios.com/
    // images/foo.jpg") - almost certainly an APP_URL/ASSET_URL mismatch in
    // the Fly environment. og:image, og:url, twitter:image and the
    // Organization logo are all read by crawlers (Facebook, LinkedIn,
    // Google) that do NOT resolve a relative URL against the page like a
    // browser does for <img src> - per the OpenGraph/schema.org spec these
    // must be absolute, or the crawler silently drops the image/URL. So
    // every one of them is forced absolute here rather than trusted to the
    // helper, independent of whatever APP_URL is set to.
    $absolute = function (string $path) {
        if (preg_match('#^https?://#i', $path)) {
            return $path; // already absolute - leave it alone
        }
        return rtrim(request()->getSchemeAndHttpHost(), '/') . '/' . ltrim($path, '/');
    };

    $seoTitle = $metaTitle ?? 'Purl Studios | Custom Clothing Manufacturer';
    $seoDesc  = $metaDescription ?? 'Purl Studios connects fashion brands with specialised garment manufacturers across Pakistan - custom apparel, low MOQ production, sampling, quality control and delivery.';
    $seoImage = $absolute(asset($metaImage ?? 'images/home-hero.jpg'));
    // metaCanonical lets a paginated page (/blogs?page=2) keep its query
    // string in the canonical; everything else uses the bare current URL.
    $seoUrl   = $absolute($metaCanonical ?? url()->current());
    $seoType  = $metaType ?? 'website';   // 'article' on blog posts

    // Bump this when the favicon artwork changes - see the note above.
    $faviconVersion = '3';

    // Built here rather than inline: Blade's @json directive cannot parse a
    // multi-line array literal - it truncates at the first ")".
    $seoOrganization = empty($metaOrganization) ? null : json_encode([
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        'name'        => 'Purl Studios',
        'url'         => $absolute(url('/')),
        'logo'        => $absolute(asset('images/purl-studios-final.png')),
        'description' => 'Custom garment manufacturing and apparel sourcing for independent fashion brands, connecting them with specialised production partners across Pakistan.',
        'address'     => ['@type' => 'PostalAddress', 'addressCountry' => 'PK'],
        // Exactly the profiles the footer already links to.
        'sameAs'      => [
            'https://www.instagram.com/purlstudios',
            'https://www.linkedin.com/company/purl-studios/',
            'https://youtube.com/@purlstudiosofficial',
            'https://www.tiktok.com/@purlstudios',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

    // Fallback structured data for every page that does not pass its own
    // (metaSchema) or the Organization block (homepage): a WebPage plus a
    // Home > Page breadcrumb, built from the page's own title, description
    // and URL - so no page ships without schema.
    $seoPageName = trim(explode('|', $seoTitle)[0]);
    $seoAutoSchema = (!empty($metaSchema) || !empty($metaOrganization)) ? null : json_encode([
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'       => 'WebPage',
                'name'        => $seoPageName,
                'url'         => $seoUrl,
                'description' => $seoDesc,
                'inLanguage'  => 'en',
                'isPartOf'    => ['@type' => 'WebSite', 'name' => 'Purl Studios', 'url' => $absolute(url('/'))],
                'publisher'   => [
                    '@type' => 'Organization',
                    'name'  => 'Purl Studios',
                    'url'   => $absolute(url('/')),
                    'logo'  => $absolute(asset('images/purl-studios-final.png')),
                ],
                'primaryImageOfPage' => $seoImage,
            ],
            [
                '@type'           => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $absolute(url('/'))],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $seoPageName, 'item' => $seoUrl],
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
    {{-- Favicon. /favicon.ico covers the bare root request browsers and
         crawlers make on their own; the 192x192 PNG is the one Google picks
         up, and it is square and a multiple of 48 as Google requires. --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}?v={{ $faviconVersion }}" sizes="any">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon.png') }}?v={{ $faviconVersion }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}?v={{ $faviconVersion }}">

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $seoUrl }}">
@if (!empty($metaPrev))
    <link rel="prev" href="{{ $absolute($metaPrev) }}">
@endif
@if (!empty($metaNext))
    <link rel="next" href="{{ $absolute($metaNext) }}">
@endif
    {{-- Single-language site: self-referencing hreflang + x-default. --}}
    <link rel="alternate" hreflang="en" href="{{ $seoUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $seoUrl }}">

    <meta property="og:type" content="{{ $seoType }}">
@if (!empty($metaPublished))
    <meta property="article:published_time" content="{{ $metaPublished }}">
    <meta property="article:modified_time" content="{{ $metaUpdated ?? $metaPublished }}">
@endif
    <meta property="og:site_name" content="Purl Studios">
    <meta property="og:locale" content="en_US">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
@if (($gaId = config('services.ga4.id')) && str_ends_with(request()->getHost(), 'purlstudios.com'))

    {{-- Google Analytics 4 (G-C1TVEQN6QQ, set in config/services.php).
         Only on the live domain, so localhost visits never pollute the data. --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}');
        // The 175 KB gtag library is fetched on the first interaction, or 5s
        // after load, so it never competes with the page's first render.
        (function () {
            var done = false, evs = ['pointerdown', 'keydown', 'touchstart', 'scroll', 'mousemove'];
            function load() {
                if (done) return; done = true;
                evs.forEach(function (e) { window.removeEventListener(e, load); });
                var s = document.createElement('script');
                s.async = true;
                s.src = 'https://www.googletagmanager.com/gtag/js?id={{ $gaId }}';
                document.head.appendChild(s);
            }
            evs.forEach(function (e) { window.addEventListener(e, load, { passive: true, once: true }); });
            window.addEventListener('load', function () { setTimeout(load, 5000); });
            // Leaving early still records the visit.
            document.addEventListener('visibilitychange', function () { if (document.hidden) load(); });
        })();
    </script>
@endif
@if ($seoOrganization)

    {{-- Tells Google what the company is, so the brand can earn a knowledge panel. --}}
    <script type="application/ld+json">
{!! $seoOrganization !!}
    </script>
@endif
@if ($seoAutoSchema)

    {{-- Default WebPage + breadcrumb schema (page passed none of its own). --}}
    <script type="application/ld+json">
{!! $seoAutoSchema !!}
    </script>
@endif
@if (!empty($metaSchema))

    {{-- Page-specific structured data (FAQPage, HowTo, ContactPage, ...). --}}
    <script type="application/ld+json">
{!! is_string($metaSchema) ? $metaSchema : json_encode($metaSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endif
