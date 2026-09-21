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
    $seoTitle = $metaTitle ?? 'Purl Studios | Custom Clothing Manufacturer';
    $seoDesc  = $metaDescription ?? 'Purl Studios connects fashion brands with specialised garment manufacturers across Pakistan - custom apparel, low MOQ production, sampling, quality control and delivery.';
    $seoImage = asset($metaImage ?? 'images/home-hero.jpg');
    $seoUrl   = url()->current();

    // Bump this when the favicon artwork changes - see the note above.
    $faviconVersion = '2';

    // Built here rather than inline: Blade's @json directive cannot parse a
    // multi-line array literal - it truncates at the first ")".
    $seoOrganization = empty($metaOrganization) ? null : json_encode([
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        'name'        => 'Purl Studios',
        'url'         => url('/'),
        'logo'        => asset('images/purl-studios-final.png'),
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
@endphp
    {{-- Favicon. /favicon.ico covers the bare root request browsers and
         crawlers make on their own; the 192x192 PNG is the one Google picks
         up, and it is square and a multiple of 48 as Google requires. --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}?v={{ $faviconVersion }}" sizes="any">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon.png') }}?v={{ $faviconVersion }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}?v={{ $faviconVersion }}">

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ $seoUrl }}">

    <meta property="og:type" content="website">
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
@if ($seoOrganization)

    {{-- Tells Google what the company is, so the brand can earn a knowledge panel. --}}
    <script type="application/ld+json">
{!! $seoOrganization !!}
    </script>
@endif
@if (!empty($metaSchema))

    {{-- Page-specific structured data (FAQPage, HowTo, ContactPage, ...). --}}
    <script type="application/ld+json">
{!! is_string($metaSchema) ? $metaSchema : json_encode($metaSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endif
