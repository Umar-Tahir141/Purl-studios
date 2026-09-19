{{--
    Shared SEO head block.

    Purely metadata - it renders nothing a visitor can see and changes no
    layout. Include it INSIDE <head>:

        @include('partials.seo', [
            'metaTitle'        => 'Page title under ~60 characters',
            'metaDescription'  => 'One or two sentences, under ~158 characters.',
            'metaImage'        => 'images/home-hero.jpg',   // optional
            'metaOrganization' => true,                     // homepage only
        ])

    Canonical and og:url use url()->current() rather than a hardcoded domain,
    so they always match whatever host the app is actually served on.
--}}
@php
    $seoTitle = $metaTitle ?? 'Purl Studios | Custom Clothing Manufacturer';
    $seoDesc  = $metaDescription ?? 'Purl Studios connects fashion brands with specialised garment manufacturers across Pakistan - custom apparel, low MOQ production, sampling, quality control and delivery.';
    $seoImage = asset($metaImage ?? 'images/home-hero.jpg');
    $seoUrl   = url()->current();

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
