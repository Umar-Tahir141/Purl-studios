@php
    /*
     | Example manufacturing costs (EUR, Pakistan). One row per garment;
     | the cards below render from this list. Prices are estimates.
     */
    $examples = [
        ['name' => 'T-Shirts', 'from' => 11, 'to' => 18, 'viewBox' => '0 0 473.691 422.201', 'icon' => '<g> <path d="m160.49 0 151.46.28c33.71 15.42 82.81 25.36 109.23 52.07 19.24 19.45 42.6 84.46 50.6 112.16 2.66 9.21 3.96 17.02-5.92 22.08l-87.32 27.06-.64 172.4c-2.39 19.86-32.45 24.4-48.41 27.84-61 13.14-139.32 10.27-199.75-5.58-16.4-4.3-28.79-6.99-30.55-26.64l-.14-167.03-3.33-2.53-85.94-24.04C3.71 185.23.1 180.4 0 173.58c12.53-29.24 22.52-61.19 35.94-89.9C60.54 31.05 111.63 21.66 160.49 0m127.92 17.21H182.83c-.35 2.95 2.48 4.85 4.38 6.62 34.28 31.88 71.7 29.83 101.2-6.62M99.25 193.18v-56.46c0-6.12 12.67-10.93 18.31-5.11l2.25 6.55 1.32 247.61c2.77 4.31 55.55 12.88 64.12 13.96 43.59 5.48 86.5 6.1 129.84-1.72 7.01-1.27 39.02-7.48 41.53-12.73l.76-248.52c2.16-11.54 20.49-8.12 20.49-1.5v57.92l73.33-20.53c.37-4.47-1.6-8.41-2.92-12.48-6.78-20.96-16.58-48.49-25.3-68.55-20.73-47.7-67.65-51.68-110.22-71.35-21.55 26.82-51.63 49.2-87.9 43.65-28.29-4.33-49.43-22.83-67.66-43.36-32.72 17.63-76.83 25.26-96.85 59.67-15.4 26.46-24.28 63.4-37.44 91.56l76.35 21.4Z"></path> </g>'],
        ['name' => 'Hoodies', 'from' => 19, 'to' => 29, 'viewBox' => '-0.007 -0.012 398.34 497.942', 'icon' => '<g> <path d="M326.91 461.94c-2.76 16.46-16.92 34.18-34.29 35.91l-185.66.08c-17.71-1.57-32.08-19.22-34.94-35.99-4.88 2.25-9.21 5.2-14.76 5.75-29.47 2.92-51.55-20.28-55.6-48.07-1.37-9.42-.25-17.36-.38-26.41C.67 349.39.63 305.16.7 261.44c.06-31.71-1.62-65.91 0-97.27 1-19.23 12.09-28.63 26.33-39.91 24.9-19.73 55.44-34.97 83.54-49.66 1.32-1.95-.26-32.91.29-38.59s8.02-11.27 12.77-14.59C162.01-5.43 224.68-6.61 265.46 15.4c5.11 2.76 20.84 12.81 22.22 18.1l.67 41.09c24.34 12.38 49.5 25.47 71.9 41.14 11.31 7.92 35.95 26.14 37.24 40.52 2.88 32.03-2.84 67.82.74 100.11-1.49 44.02-.62 88.37-.79 132.52-.08 22.29 2.67 40.13-11.92 59.3-10.28 13.51-25.97 21.02-43.17 19.53-6.05-.53-10.23-3.23-15.45-5.79ZM255.18 57.57c5.53-6.15 11.2-12.78 14.53-20.44-25.13-19-59.13-24.2-89.95-20.04-18.01 2.43-36.67 8.96-50.81 20.51 10.43 17.4 24.72 33.56 43.61 41.93 31.65 14.01 60.71 2.4 82.62-21.95Zm-128.43 5.49v18.36c0 .33-1.9 3.45-2.61 3.87-26.54 13.76-53.83 27.57-78.25 44.87-7.39 5.24-25.88 18.71-28.39 27.09l-.21 260.44c3 18.72 17.93 36.81 38.48 34.11 12.5-1.64 12.59-17.94 14.13-27.63l-.03-221.79c1.08-9.46 12.23-10.23 15.5-1.82l.31 250.25c1.16 13.31 7.95 28.02 21.99 31.29l181.47.03c15.11-1.06 22.43-17.35 24.08-30.64l-.02-248.42c.11-10.55 14.63-11.11 15.88-.71l-.05 221.09c1.56 10.23 1.29 26.87 14.79 28.41 23.7 2.71 38.89-21.58 38.55-42.81V162.03c-.97-11.24-15.7-21.86-24.28-28.28-25.82-19.32-55.66-33.72-83.94-49.06-.43-.41-1.97-3.08-1.97-3.27V63.06c-7.48 7.85-14.88 15.81-23.77 22.11l.04 50.28c.2 6.32-5.96 11.19-11.82 8.16-.59-.3-4.05-3.59-4.05-3.87v-45c-3.53-.05-6.07 2.07-9.53 3.07-19.7 5.66-37.67 4.07-56.71-3.07l-.02 44.27c-3.67 8.17-14.51 7-15.76-2.21l-.05-51.63c-8.71-5.76-15.28-13.52-22.13-21.19-.43-.48.05-1.38-1.65-.92Z"></path> </g>'],
        ['name' => 'Caps', 'from' => 6, 'to' => 8, 'viewBox' => '0.001 0.003 468.069 349.198', 'icon' => '<g> <path d="M328.25 292.48c-16.61 15.12-39.96 41.03-59.88 49.78-38.8 17.04-67.85-.71-102.44-16.64-18.36-8.46-36.39-17.65-54.72-26.18-1.76-.26-5.73 4.75-7.28 6.17-23 21.03-48.96 44.55-82.62 30.89C.5 328.05-7.52 305.22 8.43 287.68l94-85.8C97.69 100.01 181.1 11.73 283.03 10.99c10.01-16.24 32.57-14.11 39.03 3.96C388.89 28.37 443.94 80 461.69 145.77c12.08 44.77 6.93 92.83-14.8 133.7-32.82 4.9-66.12 2.1-98.35-5.07-6.86 5.73-13.61 12.01-20.29 18.09Zm14.52-37.18c5.64-10.27 9.17-21.69 11.8-33.09 11.31-49.1 12.45-131.54-19.53-173.28-2.8-3.65-11.97-13.59-15.98-14.98-1.28-.44-4.4 3.15-5.97 4.13-11.32 7.11-24.56 2.4-30.53-8.99-12.8 3.17-25.55 7.35-36.98 13.99-50.57 29.38-61.21 97.4-67.96 150.48 57.86 12.66 107.83 47.33 165.15 61.74m6.63-214.49c12.87 17.7 20.09 39.1 24.18 60.51 6.46 33.83 6.06 72.12.69 106.11-2.81 17.78-7.44 35.38-14.76 51.79.36.69.92.67 1.51.88 2.94 1.02 9.71 1.77 13.15 2.31 14.69 2.28 29.61 3.23 44.5 3.1l17.14-1.29c19.19-39.43 20.69-86.66 5.57-127.86C425.8 93.9 391.4 57.7 349.4 40.82Zm-129.57.59c-55.97 22.82-96.39 79.44-100.45 139.98-.28 4.21.66 8.78-.6 12.77 14.07-2.85 28.45-4.79 42.8-2.96 5.89-53.32 16.53-112.38 58.25-149.78Zm109.36 227.06c-17.16-4.6-33.93-11.43-50.33-18.32-50.77-21.34-108.86-57.58-165.14-36.37L52.2 270.54c15.38-1.1 29.2-.66 43.85 4.3 22.12 7.48 46.16 21.57 67.68 31.58 37.79 17.57 74.67 42.46 113.15 11.09 16.09-13.12 34.55-30.9 49.64-45.46.56-.54 3.3-2.97 2.66-3.58ZM93.81 291.64c-12.83-5.21-26.4-6.07-40.11-4.76-11.68 1.12-39.81 6.86-37.01 23.33 2.38 13.98 28.44 15.74 38.9 11.24 13.69-5.88 27.79-19.4 38.23-29.82Z"></path> </g>'],
        ['name' => 'Denim Pants', 'from' => 25, 'to' => 35, 'viewBox' => '0.01 0 440.57 672.962', 'icon' => '<g> <path d="M316.46 0c.71 1.14 2.61.69 3.77.7 8.86.09 18.68-.55 27.39.76 8.08 1.22 8.14 3.39 8.69 11.22 1.34 19.11-1.12 39.72.04 58.99l22.49 90.1 61.74 479.08c-.29 10.93-15.81 13.51-24.42 15.94-37.12 10.47-80.04 14.81-118.58 15.29-1.16.01-3.05-.44-3.77.7-5.74-.42-12.21.57-17.85 0-1.52-.15-5.41-1.08-6.87-1.71-5.42-2.36-5.17-10.07-6.06-15.22-4.59-26.46-7.52-54.27-11-80.99-9.59-73.57-17.78-147.33-27.65-220.85-1.06-7.86-1.92-16.41-3.33-24.13-.2-1.11.24-2.27-1.04-3.08-15.12 110.86-26.88 222.26-42.43 333.07-1.86 8.82-1.99 10.91-11.76 11.58-18.14 1.25-42.05.23-60.47-.69-28.85-1.44-61.34-7.13-88.71-16.32C11.63 652.76.69 649.6.01 643.55c18.7-159.46 41.6-318.37 61.87-477.63l22.48-94.91c1.16-19.05-1.28-39.42.04-58.31.96-13.63 4.96-10.58 16.15-11.31C125.32-.23 151.63.21 176.42 0zM105.02 21.28v41.19h32.95l-1.37-40.51zm175.74 0H157.88v41.19h122.88zm54.92 0h-32.95v41.19h32.95zM131.79 84.44h-29.5l-8.93 37.75c1.19.31 1.37-.49 2.06-1.02 8.27-6.36 29.08-26.54 35.35-34.67.53-.69 1.33-.87 1.02-2.06m149.06 565.57c.72 1.19 21.08.9 24.31.81 31.78-.95 65.65-5.36 96.43-13.41 3.61-.94 16.52-3.84 17.16-7.59L357.6 164.46l-79.38-79.88-115.17-.13-80.5 80.14-60.44 466.56c.5 2.71 17.65 7.08 20.83 7.92 35.88 9.44 68.18 10.7 105.01 11.69 1.88.05 9.02 1.75 10 .32 13.01-95.66 23.68-191.68 35.71-287.5 5.3-42.26 9.31-87.35 16.49-129.05.49-2.84.82-6.94 2.33-9.34 3.65-5.79 13.6-4.67 16.46 1.33 18.43 140.98 35.6 282.21 51.91 423.48Zm57.53-565.56-29.47 1.01c9.39 8.87 17.97 18.71 27.44 27.48 1.2 1.11 10.1 9.44 10.99 8.57l-8.97-37.05Z"></path> <path d="M227.67 35.93c9.41 9.41-5.76 24.99-15.56 13.16-8.21-9.9 6.93-21.8 15.56-13.16"></path> </g>'],
        ['name' => 'Workwear Jacket', 'from' => 30, 'to' => 40, 'viewBox' => '0 -0.002 546.494 528.452', 'icon' => '<g> <path d="M467.12 519.08c-3.83-3.82-.14-21.87-1.94-28.1-.65-2.24-7.44-9.81-9.3-13.4-4.04-7.79-7.84-18.2-10.8-26.57-12.08-34.13-19.45-70.13-28.34-105.16-3.08 37.38-2.95 75.21-10.67 112.15-1.71 8.18-6.27 18.81-7.24 26.13-1.21 9.15 3.86 41.35-6.4 44.32l-239.31-.41c-9.02-4.04-4.21-34.38-5.48-43.91-.97-7.32-5.53-17.95-7.24-26.13-7.7-36.82-8.2-74.66-10.01-112.13l-27.97 102.15c-3.95 9.06-6.65 18.76-11.12 27.59-1.93 3.83-9.45 13.43-10.01 15.36-1.97 6.84 1.92 22.11-1.51 27.52-1.31 2.07-5.15 2.09-7.39 2.28-12.02 1-40.74 1.52-52.19.01-2.59-.34-5.43-1.51-6.57-4.1-2.53-5.74.12-25.66-.84-33.86-1.28-10.89-6.87-24.62-8.81-36.57-15.76-97.08 17.66-209.74 58.54-297.08 22.69-48.5 50.81-104.4 98.18-132.75 9.72-5.8 34.21-17.29 45.14-16.37 3.66.31 28.19 15.62 34.89 18.61 27.57 12.29 36.38 12.64 64.12.42C316.49 13.95 327.56 7.2 338.32.47c76.42 8.62 116.42 86.23 145.66 148.71 40.86 87.32 74.29 200.04 58.54 297.08-1.94 11.95-7.53 25.68-8.81 36.57-.96 8.2 1.69 28.13-.84 33.86-1.15 2.59-3.98 3.76-6.57 4.1-11.41 1.5-40.22.99-52.19-.01-2.44-.21-4.89-.2-6.97-1.71ZM247.88 78.9l-43.33-56.17-2.49-1.03c-24.59 15.47-9.33 30.59 8.88 41.42 11.42 6.79 24.46 11.37 36.94 15.78m50.72 0c21.51-7.24 84.61-30.57 46.05-57.44l-2.75 1.29-43.3 56.14ZM162.44 474.02h101.45V103.61c-22.54-9.2-47.02-14.92-67.45-28.66-14.6-9.82-29.86-24.78-23.33-44.07-1.34-1.11-10.58 5.6-12.43 6.91-44.96 31.84-78.59 106.79-98.99 157.3-34.45 85.35-57.86 184.9-33.82 276.01l40.45 5.59c4.04-.36 6.81-8.07 8.51-11.55 30.33-62.15 37.23-150.09 55.29-217.02.44-1.65 1.89-5.63 3.2-6.46 3.83-1.76 8.5-1.9 12.12.45 5.16 6.33 1.67 11.39 1.62 17.61-.45 56.03-2.85 112.22 4.25 168.05 1.99 15.61 5.32 31.02 9.15 46.24Zm120.14-370.41v370.41h101.45c17.94-69.85 13.98-142.84 13.41-214.29-.05-6.22-3.54-11.29 1.62-17.61 3.62-2.35 8.28-2.21 12.12-.45 1.31.83 2.75 4.81 3.2 6.46 18.06 66.95 24.93 154.84 55.29 217.02 1.7 3.48 4.47 11.19 8.51 11.55l40.45-5.59c23.93-91.05.66-190.74-33.83-276.02-20.34-50.28-56.87-131.4-103.53-160.77-1.33-.84-6.73-4.34-7.89-3.44 5.99 18.76-7.58 33.18-21.72 43-20.77 14.43-45.91 20.34-69.05 29.73Zm25.37-66.06c-13.65 4.52-24.58 9.03-39.44 8.05-10.89-.72-19.64-5.63-29.98-8.05l35.36 44.04 34.05-44.04ZM63.66 503.38l-1.25-10.1-32.13-3.25v13.35zm419.16 0h33.37v-13.35l-32.13 3.25-1.25 10.1ZM263.9 491.37h-97.45v20.02h97.45zm116.13 0h-97.45v20.02h97.45z"></path> </g>'],
        ['name' => 'Activewear Shirt', 'from' => 15, 'to' => 20, 'viewBox' => '0 0 473.691 422.201', 'icon' => '<g> <path d="m160.49 0 151.46.28c33.71 15.42 82.81 25.36 109.23 52.07 19.24 19.45 42.6 84.46 50.6 112.16 2.66 9.21 3.96 17.02-5.92 22.08l-87.32 27.06-.64 172.4c-2.39 19.86-32.45 24.4-48.41 27.84-61 13.14-139.32 10.27-199.75-5.58-16.4-4.3-28.79-6.99-30.55-26.64l-.14-167.03-3.33-2.53-85.94-24.04C3.71 185.23.1 180.4 0 173.58c12.53-29.24 22.52-61.19 35.94-89.9C60.54 31.05 111.63 21.66 160.49 0m127.92 17.21H182.83c-.35 2.95 2.48 4.85 4.38 6.62 34.28 31.88 71.7 29.83 101.2-6.62M99.25 193.18v-56.46c0-6.12 12.67-10.93 18.31-5.11l2.25 6.55 1.32 247.61c2.77 4.31 55.55 12.88 64.12 13.96 43.59 5.48 86.5 6.1 129.84-1.72 7.01-1.27 39.02-7.48 41.53-12.73l.76-248.52c2.16-11.54 20.49-8.12 20.49-1.5v57.92l73.33-20.53c.37-4.47-1.6-8.41-2.92-12.48-6.78-20.96-16.58-48.49-25.3-68.55-20.73-47.7-67.65-51.68-110.22-71.35-21.55 26.82-51.63 49.2-87.9 43.65-28.29-4.33-49.43-22.83-67.66-43.36-32.72 17.63-76.83 25.26-96.85 59.67-15.4 26.46-24.28 63.4-37.44 91.56l76.35 21.4Z"></path> </g>'],
    ];

    $savings = [
        [
            'title' => 'Pooled Volume = Lower Cost',
            'copy'  => 'We combine demand across every brand on our platform, unlocking:',
            'list'  => [
                'Enterprise-level pricing typically reserved for large companies',
                'Better minimums and more competitive rates',
                'Stronger, longer-term factory relationships',
            ],
        ],
        [
            'title' => 'Factory Efficiency',
            'copy'  => 'Our platform removes much of the manual pre-production work factories normally carry. Structured tech packs, automated workflows, and standardized processes cut overhead on the factory side.',
        ],
        [
            'title' => 'Lower Operational Costs',
            'copy'  => 'Automated workflows reduce the need for manual supplier outreach, price negotiation, production coordination, and expensive sourcing infrastructure.',
        ],
    ];

    $startUrl = Auth::check() ? route('dashboard') : route('login');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Brand faces, same as every other page. --}}
    <link href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Archivo:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.seo', [
        'metaTitle' => "Clothing Manufacturing Pricing & MOQ | Purl Studios",
        'metaDescription' => "Transparent pricing for custom apparel manufacturing. See how sampling, production and finishing are quoted before you commit.",
        'metaImage' => 'images/request-sampling-production-quote.webp',
    ])
    @vite(['resources/css/purlstudios.css', 'resources/css/pricing.css'])
</head>

<body class="pr-page">

    @include('partials.navbar')

    {{-- ============================ HERO ============================ --}}
    <header class="pr-hero">
        <div class="ps-container pr-hero-grid">
            <div>
                <p class="pr-eyebrow">Pricing</p>
                <h1 class="pr-hero-title">Transparent Pricing, <em>Built to Scale.</em></h1>
                <div class="pr-hero-actions">
                    <a href="{{ $startUrl }}" class="pr-btn" data-turbo="false">Start Your Project <span aria-hidden="true">&nearr;</span></a>
                    <a href="#examples" class="pr-btn pr-btn--ghost">See example costs</a>
                </div>
            </div>

            <ul class="pr-facts">
                @foreach (['Purl Studios is completely free to use.', 'No subscriptions. No hidden fees.', 'You only pay for what you produce.'] as $i => $fact)
                    <li>
                        <span class="pr-facts-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                        </span>
                        <span>{{ $fact }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </header>

    {{-- ============================ SAVINGS ============================ --}}
    <section class="pr-section" aria-labelledby="pr-save">
        <div class="ps-container">
            <div class="pr-head">
                <p class="pr-index">01 <span>/ How you save</span></p>
                <h2 class="pr-h2" id="pr-save">How You Save With <em>Purl Studios</em></h2>
                <p class="pr-lead">Get better apparel manufacturing pricing by pooling demand across our entire network.</p>
            </div>

            <ul class="pr-save-grid">
                @foreach ($savings as $i => $s)
                    <li class="pr-save-card {{ $i === 0 ? 'is-feature' : '' }}">
                        <span class="pr-save-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $s['title'] }}</h3>
                        <p>{{ $s['copy'] }}</p>
                        @if (!empty($s['list']))
                            <ul>
                                @foreach ($s['list'] as $li)
                                    <li>{{ $li }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================== REAL-TIME PRICE BAND ===================== --}}
    <section class="pr-band" aria-labelledby="pr-live">
        <div class="ps-container pr-band-grid">
            <div class="pr-band-copy">
                <p class="pr-index pr-index--light">02 <span>/ Live pricing</span></p>
                <h2 class="pr-h2" id="pr-live">Real-Time Manufacturing Prices, <em>Instantly</em></h2>
                <p class="pr-band-intro">As you build your product, we show you:</p>
                <ul class="pr-band-list">
                    <li>Live production costs across our global factory network</li>
                    <li>Country-by-country pricing comparisons</li>
                    <li>Full landed cost visibility, including shipping</li>
                </ul>
                <a href="{{ $startUrl }}" class="pr-btn pr-btn--light" data-turbo="false">Build your product <span aria-hidden="true">&nearr;</span></a>
            </div>

            <figure class="pr-band-shot">
                <img src="{{ asset('images/request-sampling-production-quote.webp') }}"
                     alt="Purl Studios dashboard showing products with request-quote and billing status"
                     width="1262" height="873" loading="lazy" decoding="async">
            </figure>
        </div>
    </section>

    {{-- ========================= EXAMPLE COSTS ========================= --}}
    <section class="pr-section" id="examples" aria-labelledby="pr-examples">
        <div class="ps-container">
            <div class="pr-head">
                <p class="pr-index">03 <span>/ Example costs</span></p>
                <h2 class="pr-h2" id="pr-examples">Example Manufacturing <em>Costs</em></h2>
                <p class="pr-lead">Estimated production costs for some of our most popular garments, sourced through our factory network in Pakistan.</p>
            </div>

            <ul class="pr-cost-grid">
                @foreach ($examples as $e)
                    <li class="pr-cost-card">
                        <span class="pr-cost-ico" aria-hidden="true">
                            <svg viewBox="{{ $e['viewBox'] }}" preserveAspectRatio="xMidYMid meet" fill="currentColor">{!! $e['icon'] !!}</svg>
                        </span>
                        <h3>{{ $e['name'] }}</h3>
                        <p class="pr-cost-price">
                            <span class="pr-cost-num">{{ $e['from'] }}&ndash;{{ $e['to'] }}</span><span class="pr-cost-cur">&euro;</span>
                        </p>
                        <p class="pr-cost-origin">Pakistan &middot; estimate</p>
                    </li>
                @endforeach
            </ul>

            <div class="pr-cost-foot">
                <p>Final quotes depend on fabric, quantity and finishing. Build your product to see your exact price.</p>
                <a href="{{ $startUrl }}" class="pr-btn" data-turbo="false">Get your quote <span aria-hidden="true">&nearr;</span></a>
            </div>
        </div>
    </section>

    @include('partials.cta-row')
    @include('partials.footer')

    @vite(['resources/js/purlstudios.js'])
</body>
</html>
