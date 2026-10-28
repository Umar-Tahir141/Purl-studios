@php
    /*
     |------------------------------------------------------------------
     | Custom Clothes Gallery — content
     |------------------------------------------------------------------
     | One entry per category, one row per product. To add a style, drop
     | the webp into public/images/gallery/{category}/ and add a row here;
     | the tabs, counts, grid and quick-view all update from this array.
     | shape: tall = 3:4 garment packshots, square = fabrics, wide = trims.
     */
    $categories = [
        [
            'id' => 'cut-sew', 'name' => 'Cut &amp; Sew', 'shape' => 'square',
            'intro' => 'The jersey, interlock, pique and performance fabrics we cut and sew into t-shirts, hoodies and custom streetwear.',
            'items' => [
                ['img' => 'images/gallery/cut-and-sew/single-jersey-knit-fabric.webp', 'w' => 800, 'h' => 703, 'title' => 'Single Jersey', 'tag' => 'Jersey', 'desc' => 'Lightweight knit for tees and tops', 'alt' => 'Grey single jersey knit fabric used for custom t-shirts'],
                ['img' => 'images/gallery/cut-and-sew/interlock-knit-fabric.webp', 'w' => 800, 'h' => 874, 'title' => 'Interlock Knit', 'tag' => 'Knit Fabric', 'desc' => 'Smooth double knit for tees and polos', 'alt' => 'Pink interlock knit fabric with a pinked edge for cut and sew garments'],
                ['img' => 'images/gallery/cut-and-sew/pique-knit-fabric.webp', 'w' => 800, 'h' => 703, 'title' => 'Piqu&eacute; Knit', 'tag' => 'Knit Fabric', 'desc' => 'Textured knit for polo shirts', 'alt' => 'Beige pique knit fabric for custom polo shirts'],
                ['img' => 'images/gallery/cut-and-sew/jacquard-knit-fabric.webp', 'w' => 800, 'h' => 704, 'title' => 'Jacquard Knit', 'tag' => 'Knit Fabric', 'desc' => 'Patterned knit for statement pieces', 'alt' => 'Olive green jacquard knit fabric with a woven geometric pattern'],
                ['img' => 'images/gallery/cut-and-sew/athletic-mesh-fabric.webp', 'w' => 800, 'h' => 704, 'title' => 'Athletic Mesh', 'tag' => 'Performance', 'desc' => 'Breathable mesh for sportswear panels', 'alt' => 'White athletic mesh fabric for breathable sportswear'],
                ['img' => 'images/gallery/cut-and-sew/polyester-performance-fabric.webp', 'w' => 800, 'h' => 704, 'title' => 'Polyester', 'tag' => 'Performance', 'desc' => 'Durable, quick-dry synthetic', 'alt' => 'Grey polyester fabric for activewear and performance garments'],
                ['img' => 'images/gallery/cut-and-sew/polyester-cotton-blend-fabric.webp', 'w' => 800, 'h' => 704, 'title' => 'Poly-Cotton Blend', 'tag' => 'Blends', 'desc' => 'Soft, easy-care everyday fabric', 'alt' => 'Cream polyester cotton blend fabric for hoodies and sweatshirts'],
            ],
        ],
        [
            'id' => 'knitwear', 'name' => 'Knitwear', 'shape' => 'tall',
            'intro' => 'Fine gauge sweaters, cardigans, and seamless knit pieces.',
            'items' => [
                ['img' => 'images/knitwear/merino-crew-neck-sweater.webp', 'w' => 800, 'h' => 1067, 'title' => 'Merino Crewneck', 'tag' => 'Sweaters', 'desc' => 'Fine-gauge merino wool', 'alt' => 'Purple merino wool crew neck sweater, custom knitwear manufactured in Pakistan'],
                ['img' => 'images/knitwear/knit-polo-shirt.webp', 'w' => 800, 'h' => 1067, 'title' => 'Knit Polo', 'tag' => 'Polos', 'desc' => 'Textured knit, 3-button placket', 'alt' => 'Mauve textured knit polo shirt with three-button placket'],
                ['img' => 'images/knitwear/seamless-rib-knit-top.webp', 'w' => 800, 'h' => 1067, 'title' => 'Seamless Rib Top', 'tag' => 'Seamless', 'desc' => 'Whole-garment rib knit', 'alt' => 'Brown seamless rib knit long sleeve top'],
                ['img' => 'images/knitwear/Heather%20Blue%20Crew-Neck%20T-Shirt.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Crew Neck T-Shirt', 'tag' => 'T-Shirts', 'desc' => 'Heather jersey, short sleeve', 'alt' => 'Heather blue crew neck t-shirt, custom t-shirt manufacturer'],
                ['img' => 'images/knitwear/Long%20Sleeve%20Crew%20Neck%20T-Shirt.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Long Sleeve Graphic Tee', 'tag' => 'T-Shirts', 'desc' => 'Chest and sleeve prints', 'alt' => 'Black long sleeve crew neck t-shirt with custom chest and sleeve prints'],
                ['img' => 'images/knitwear/Heather%20Grey%20and%20Navy%20Henley.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Raglan Henley', 'tag' => 'Henleys', 'desc' => 'Contrast raglan sleeves', 'alt' => 'Heather grey henley t-shirt with navy raglan sleeves and button placket'],
                ['img' => 'images/knitwear/Regular%20Fit%20%20Black%20Tank%20Top.webp', 'w' => 1049, 'h' => 1500, 'title' => 'Regular Fit Tank Top', 'tag' => 'Tank Tops', 'desc' => 'Rib neck, woven label', 'alt' => 'Black regular fit tank top with custom woven brand label'],
                ['img' => 'images/knitwear/Olive%20Tera%20Core%20Hoodie.webp', 'w' => 1133, 'h' => 1388, 'title' => 'Pullover Hoodie', 'tag' => 'Hoodies', 'desc' => 'Fleece, kangaroo pocket', 'alt' => 'Olive green pullover hoodie with kangaroo pocket and custom chest print'],
                ['img' => 'images/knitwear/Terrain%20Shift%20Zip%20Hoodie.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Colour-Block Zip Hoodie', 'tag' => 'Hoodies', 'desc' => 'Full zip, contrast panels', 'alt' => 'Navy, cream and beige colour-block zip-up hoodie, custom hoodie manufacturer'],
                ['img' => 'images/knitwear/Beige%20Wide-Leg%20Trousers%20on%20Grey.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Wide-Leg Trousers', 'tag' => 'Trousers', 'desc' => 'Relaxed wide leg, knit jersey', 'alt' => 'Beige wide-leg knit trousers on a grey background, custom knitwear bottoms'],
                ['img' => 'images/knitwear/Black%20Tailored%20Sweatpants%20on%20Grey.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Tailored Sweatpants', 'tag' => 'Sweatpants', 'desc' => 'Clean tapered fit', 'alt' => 'Black tailored sweatpants on a grey background, custom sweatpants manufacturer'],
                ['img' => 'images/knitwear/Blush%20Pink%20Jogger%20Sweatpants.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Jogger Sweatpants', 'tag' => 'Joggers', 'desc' => 'Elastic waist, ribbed cuffs', 'alt' => 'Blush pink jogger sweatpants with ribbed cuffs'],
                ['img' => 'images/knitwear/High-Waisted%20Wide-Leg%20Trousers.webp', 'w' => 1096, 'h' => 1435, 'title' => 'High-Waisted Trousers', 'tag' => 'Trousers', 'desc' => 'High rise, wide leg', 'alt' => 'High-waisted wide-leg knit trousers'],
                ['img' => 'images/knitwear/High-Waisted%20Wide-Leg%20Trousers.webp', 'w' => 1096, 'h' => 1435, 'title' => 'High-Waisted Trousers', 'tag' => 'Trousers', 'desc' => 'High rise, wide leg', 'alt' => 'High-waisted wide-leg knit trousers'],
                ['img' => 'images/knitwear/striped-crewneck-sweatshirt-blue.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Striped Crewneck Sweatshirt Blue', 'tag' => 'Sweat Shirts', 'desc' => 'Striped crewneck, ribbed cuffs and hem', 'alt' => 'Navy blue striped crewneck sweatshirt with ribbed cuffs and hem'],
                ['img' => 'images/knitwear/striped-crewneck-sweatshirt-tan.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Striped Crewneck Sweatshirt Tan', 'tag' => 'Sweat Shirts', 'desc' => 'Tonal stripes, relaxed fit', 'alt' => 'Tan striped crewneck sweatshirt with a relaxed fit'],
                ['img' => 'images/knitwear/striped-crewneck-sweatshirt-yellow.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Striped Crewneck Sweatshirt Yellow', 'tag' => 'Sweat Shirts', 'desc' => 'Bold stripe, dropped shoulder', 'alt' => 'Yellow striped crewneck sweatshirt with dropped shoulder seams'],
                ['img' => 'images/knitwear/striped-crewneck-sweatshirt-navy-blue.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Striped Crewneck Sweatshirt Navy Blue', 'tag' => 'Sweat Shirts', 'desc' => 'Contrast stripe knit, crew neckline', 'alt' => 'Navy blue and yellow striped crewneck sweatshirt'],
                ['img' => 'images/knitwear/plain-crewneck-sweatshirt-cream.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Plain Crewneck Sweatshirt Cream', 'tag' => 'Sweat Shirts', 'desc' => 'Plain, Crew Neck', 'alt' => 'Yellow striped crewneck sweatshirt with dropped shoulder seams'],
                ['img' => 'images/knitwear/plain-crewneck-sweatshirt-yellow.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Plain Crewneck Sweatshirt Yellow', 'tag' => 'Sweat Shirts', 'desc' => 'Plain, Light Contrast', 'alt' => 'Navy blue and yellow striped crewneck sweatshirt'],
            ],
        ],
        [
            'id' => 'activewear', 'name' => 'Activewear', 'shape' => 'tall',
            'intro' => 'Performance fabrics, compression fits, and moisture-wicking layers.',
            'items' => [
                ['img' => 'images/activewear/seamless-leggings.webp', 'w' => 800, 'h' => 1067, 'title' => 'Seamless Leggings', 'tag' => 'Leggings', 'desc' => 'Compressive, moisture-wicking', 'alt' => 'Purple seamless compression leggings for custom activewear'],
                ['img' => 'images/activewear/training-top.webp', 'w' => 800, 'h' => 1067, 'title' => 'Training Top', 'tag' => 'Tops', 'desc' => 'Raglan sleeves, quick-dry', 'alt' => 'Beige raglan sleeve quick-dry training t-shirt'],
                ['img' => 'images/activewear/training-tee-and-shorts-set.webp', 'w' => 800, 'h' => 1067, 'title' => 'Training Set', 'tag' => 'Sets', 'desc' => 'Moisture-wicking tee and shorts', 'alt' => 'Charcoal training t-shirt and shorts set, custom gym wear manufacturing'],
                ['img' => 'images/activewear/running-shorts.webp', 'w' => 800, 'h' => 1067, 'title' => 'Running Shorts', 'tag' => 'Shorts', 'desc' => 'Drawcord waist, lightweight shell', 'alt' => 'Brown running shorts with elastic drawcord waist'],
                ['img' => 'images/activewear/track-pants.webp', 'w' => 800, 'h' => 1067, 'title' => 'Track Pants', 'tag' => 'Bottoms', 'desc' => 'Relaxed fit, drawcord waist', 'alt' => 'Beige relaxed fit track pants with drawcord waist'],
                ['img' => 'images/activewear/Charcoal%20Grey%20Track%20Pants.webp', 'w' => 1024, 'h' => 1536, 'title' => 'Straight-Leg Track Pants', 'tag' => 'Bottoms', 'desc' => 'Brushed fleece, straight leg', 'alt' => 'Charcoal grey straight leg track pants with drawcord waist'],
                ['img' => 'images/activewear/Black%20Flag%20Patch%20Jogger%20Sweatpants.webp', 'w' => 1024, 'h' => 1536, 'title' => 'Jogger Sweatpants', 'tag' => 'Joggers', 'desc' => 'Cuffed hem, woven flag patch', 'alt' => 'Black jogger sweatpants with cuffed hems and woven flag patch'],
                ['img' => 'images/activewear/Black%20and%20Cream%20Panelled.webp', 'w' => 1024, 'h' => 1536, 'title' => 'Panelled Track Pants', 'tag' => 'Bottoms', 'desc' => 'Contrast side panels', 'alt' => 'Black track pants with cream contrast side panels'],
                ['img' => 'images/activewear/Navy%20Blue%20Panelled%20Track%20Joggers.webp', 'w' => 1024, 'h' => 1536, 'title' => 'Panelled Track Joggers', 'tag' => 'Joggers', 'desc' => 'Contrast piping, zip pockets', 'alt' => 'Navy blue track joggers with light blue side panels and zip pockets'],
                ['img' => 'images/activewear/Navy%20Blue%20%20Track%20Jacket.webp', 'w' => 1141, 'h' => 1379, 'title' => 'Panelled Track Jacket', 'tag' => 'Outerwear', 'desc' => 'Full zip, contrast sleeves', 'alt' => 'Navy blue full-zip track jacket with light blue sleeve panels and chest logo'],
                ['img' => 'images/activewear/zip-up-track-jacket.webp', 'w' => 800, 'h' => 1067, 'title' => 'Zip-Up Track Jacket', 'tag' => 'Outerwear', 'desc' => 'Full zip, stand collar', 'alt' => 'Tan full-zip track jacket with a stand collar, custom activewear manufacturer'],
                ['img' => 'images/activewear/Athletic%20Hoodie.webp', 'w' => 1086, 'h' => 1449, 'title' => 'Athletic Hoodie', 'tag' => 'Hoodies', 'desc' => 'Contrast panels, kangaroo pocket', 'alt' => 'Grey athletic pullover hoodie with charcoal side panels and kangaroo pocket'],
            ],
        ],
        [
            'id' => 'workwear', 'name' => 'Workwear', 'shape' => 'tall',
            'intro' => 'Hi-vis uniforms, industrial sets and durable two-tone workwear.',
            'items' => [
                ['img' => 'images/workwear/Charcoal%20and%20Orange%20Workwear%20Set.webp', 'w' => 1312, 'h' => 1199, 'title' => 'Charcoal & Orange Set', 'tag' => 'Uniform Sets', 'desc' => 'Contrast panels, utility pockets', 'alt' => 'Charcoal and orange workwear jacket and trousers set'],
                ['img' => 'images/workwear/Hi-Vis%20Jacket%20and%20Trousers%20Set.webp', 'w' => 1312, 'h' => 1199, 'title' => 'Hi-Vis Jacket & Trousers', 'tag' => 'Hi-Vis', 'desc' => 'Reflective tape, durable twill', 'alt' => 'High-visibility workwear jacket and trousers set with reflective tape'],
                ['img' => 'images/workwear/High-Visibility%20Uniform%20Front%20and%20Back.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Hi-Vis Uniform', 'tag' => 'Hi-Vis', 'desc' => 'Front and back view', 'alt' => 'High-visibility work uniform shown front and back'],
                ['img' => 'images/workwear/High-Visibility%20Workwear%20Uniform%20Set.webp', 'w' => 1312, 'h' => 1199, 'title' => 'Hi-Vis Uniform Set', 'tag' => 'Hi-Vis', 'desc' => 'Two-piece, reflective bands', 'alt' => 'High-visibility two-piece workwear uniform set'],
                ['img' => 'images/workwear/Navy%20and%20Red%20Workwear%20Uniform%20Set.webp', 'w' => 1312, 'h' => 1199, 'title' => 'Navy & Red Uniform Set', 'tag' => 'Uniform Sets', 'desc' => 'Colour-block work uniform', 'alt' => 'Navy and red colour-block workwear uniform set'],
                ['img' => 'images/workwear/Navy%20Reflective%20Industrial%20Workwear%20Set.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Reflective Industrial Set', 'tag' => 'Industrial', 'desc' => 'Navy with reflective strips', 'alt' => 'Navy industrial workwear set with reflective strips'],
                ['img' => 'images/workwear/Two-Tone%20Blue%20and%20Grey%20Workwear%20Uniform.webp', 'w' => 1312, 'h' => 1199, 'title' => 'Blue & Grey Uniform', 'tag' => 'Uniform Sets', 'desc' => 'Two-tone work jacket and trousers', 'alt' => 'Two-tone blue and grey workwear uniform'],
                ['img' => 'images/workwear/Two-Tone%20Navy%20Workwear%20Uniform%20Set.webp', 'w' => 1096, 'h' => 1435, 'title' => 'Two-Tone Navy Uniform', 'tag' => 'Uniform Sets', 'desc' => 'Tonal navy panels', 'alt' => 'Two-tone navy workwear uniform set'],
            ],
        ],
        [
            'id' => 'accessories', 'name' => 'Accessories', 'shape' => 'wide',
            'intro' => 'Zippers, buttons, drawcords and brand badges sourced to the same standard as our apparel.',
            'items' => [
                ['img' => 'images/gallery/accessories/garment-zippers.webp', 'w' => 960, 'h' => 640, 'title' => 'Garment Zippers', 'tag' => 'Zippers', 'desc' => 'Metal, nylon and plastic teeth', 'alt' => 'Assorted metal, nylon and plastic garment zippers'],
                ['img' => 'images/gallery/accessories/zipper-pullers.webp', 'w' => 960, 'h' => 640, 'title' => 'Zipper Pullers', 'tag' => 'Trims', 'desc' => 'Rubber, cord and metal pullers', 'alt' => 'Assorted rubber, cord and metal zipper pullers'],
                ['img' => 'images/gallery/accessories/antique-metal-buttons.webp', 'w' => 960, 'h' => 640, 'title' => 'Antique Metal Buttons', 'tag' => 'Buttons', 'desc' => 'Brass and gunmetal finishes', 'alt' => 'Antique brass and gunmetal four-hole metal buttons'],
                ['img' => 'images/gallery/accessories/drawcords.webp', 'w' => 960, 'h' => 640, 'title' => 'Draw Cords', 'tag' => 'Cords', 'desc' => 'Flat and round, custom tipped', 'alt' => 'Assorted flat and round hoodie drawcords in multiple colours'],
                ['img' => 'images/gallery/accessories/drawcord-tips.webp', 'w' => 960, 'h' => 640, 'title' => 'Drawcord Tips', 'tag' => 'Trims', 'desc' => 'Metal and plastic aglets', 'alt' => 'Metal and plastic drawcord tips in assorted colours'],
                ['img' => 'images/gallery/accessories/woven-fabric-badges.webp', 'w' => 960, 'h' => 640, 'title' => 'Fabric Badges', 'tag' => 'Labels', 'desc' => 'Woven and printed brand badges', 'alt' => 'Assorted woven and printed fabric brand badges'],
                ['img' => 'images/gallery/accessories/rubber-badges.webp', 'w' => 960, 'h' => 640, 'title' => 'Rubber Badges', 'tag' => 'Labels', 'desc' => 'Raised PVC brand patches', 'alt' => 'Raised rubber PVC brand badges for apparel'],
            ],
        ],
    ];

    $factories = [
        ['icon' => 'cut',   'title' => 'Cut & Sew Unit',     'copy' => 'Jersey, fleece and woven garments cut, sewn and finished in small runs from 50 pieces per style.'],
        ['icon' => 'knit',  'title' => 'Knitwear Mill',      'copy' => 'Flat-knit and fully fashioned sweaters, cardigans and polos across fine and chunky gauges.'],
        ['icon' => 'run',   'title' => 'Activewear Lab',     'copy' => 'Stretch fabrics, flatlock seams and bonded edges for leggings, sets and training tops.'],
        ['icon' => 'drop',  'title' => 'Dye & Wash House',   'copy' => 'Garment dyeing, enzyme and acid washes, softening and custom colour matching.'],
        ['icon' => 'print', 'title' => 'Print & Embroidery', 'copy' => 'Screen print, DTG, heat transfer and high-density embroidery, matched to your artwork.'],
        ['icon' => 'box',   'title' => 'Packaging Studio',   'copy' => 'Custom polybags, hangtags, woven labels and retail-ready packing for every order.'],
    ];

    $icons = [
        'cut'   => '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.1 15.9M14.5 14.5 20 20M8.1 8.1 12 12"/>',
        'knit'  => '<path d="M12 3c-3 0-5 2-5 5v1l-3 2v7h16v-7l-3-2V8c0-3-2-5-5-5Z"/><path d="M9 14h6M9 17h6"/>',
        'run'   => '<circle cx="15" cy="4.5" r="1.8"/><path d="m5 21 4-5 3 2 2-5 4 3M9 11l3-3 4 1"/>',
        'drop'  => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z"/>',
        'print' => '<path d="M6 9V3h12v6M6 18H4v-7h16v7h-2"/><path d="M6 14h12v7H6z"/>',
        'box'   => '<path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5M12 13v8"/>',
    ];

    $totalStyles = collect($categories)->sum(fn ($c) => count($c['items']));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    {{-- Brand faces, same as every other page: Neutral Sans + Instrument Serif italic accents. --}}
    @include('partials.font-neutral')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Archivo:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/purlstudios.css', 'resources/css/gallery.css'])

    @include('partials.seo', [
        'metaTitle' => "Streetwear & Apparel Portfolio in Pakistan | Purl Studios",
        'metaDescription' => "Custom streetwear made in Pakistan for independent brands: t-shirts, hoodies, knitwear, activewear and trims, from 50 pieces.",
        'metaImage' => 'images/gallery/knitwear/cashmere-blend-sweater.webp',
    ])
</head>
<body class="gx-page">

    @include('partials.navbar')

    {{-- ============================ HERO ============================ --}}
    <header class="gx-hero">
        <div class="ps-container gx-hero-grid">
            <div class="gx-hero-copy">
                <p class="gx-eyebrow">Made in Pakistan &middot; Made for your brand</p>
                <h1 class="gx-hero-title">Custom Clothes <em>Gallery</em></h1>
            </div>
            <div class="gx-hero-side">
                <p class="gx-hero-sub">
                    Explore the Purl Studios gallery to see garments we've produced for brands worldwide.
                    Use these references as inspiration to create your own custom clothing collections.
                </p>
                <dl class="gx-stats">
                    <div><dt>Styles</dt><dd>{{ $totalStyles }}</dd></div>
                    <div><dt>Categories</dt><dd>{{ count($categories) }}</dd></div>
                    <div><dt>MOQ from</dt><dd>50<span>pcs</span></dd></div>
                </dl>
            </div>
        </div>
    </header>

    {{-- ===================== STICKY CATEGORY BAR ===================== --}}
    <div class="gx-tabs" id="gxTabs">
        <div class="ps-container">
            <div class="gx-tabs-row" role="navigation" aria-label="Gallery categories">
                @foreach ($categories as $cat)
                    <a href="#{{ $cat['id'] }}" class="gx-tab" data-target="{{ $cat['id'] }}">
                        {!! $cat['name'] !!}<span class="gx-tab-count">{{ str_pad(count($cat['items']), 2, '0', STR_PAD_LEFT) }}</span>
                    </a>
                @endforeach
                <a href="#factories" class="gx-tab" data-target="factories">Factories</a>
            </div>
        </div>
    </div>

    <main>
        {{-- ========================== CATEGORIES ========================== --}}
        @foreach ($categories as $ci => $cat)
            <section class="gx-cat" id="{{ $cat['id'] }}" aria-labelledby="{{ $cat['id'] }}-title">
                <div class="ps-container">
                    <div class="gx-cat-head">
                        <p class="gx-cat-index">{{ str_pad($ci + 1, 2, '0', STR_PAD_LEFT) }} <span>/ {{ str_pad(count($categories), 2, '0', STR_PAD_LEFT) }}</span></p>
                        <h2 class="gx-cat-title" id="{{ $cat['id'] }}-title">{!! $cat['name'] !!}</h2>
                        <p class="gx-cat-intro">{{ $cat['intro'] }}</p>
                        <a class="gx-cat-link" href="{{ Auth::check() ? route('dashboard') : route('login') }}" data-turbo="false">
                            Start a {!! $cat['name'] !!} project <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <ul class="gx-grid gx-grid--{{ $cat['shape'] }}">
                        @foreach ($cat['items'] as $item)
                            <li>
                                <button type="button" class="gx-item" data-gx-open
                                        data-img="{{ asset($item['img']) }}"
                                        data-cat="{!! $cat['name'] !!}"
                                        data-tag="{{ $item['tag'] }}"
                                        data-desc="{{ $item['desc'] }}"
                                        aria-label="Quick view: {!! strip_tags($item['title']) !!}">
                                    <span class="gx-item-media">
                                        <img src="{{ asset($item['img']) }}" alt="{{ $item['alt'] }}"
                                             width="{{ $item['w'] }}" height="{{ $item['h'] }}"
                                             loading="lazy" decoding="async">
                                        <span class="gx-item-view" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                        </span>
                                    </span>
                                    <span class="gx-item-meta">
                                        <span class="gx-item-title">{!! $item['title'] !!}</span>
                                        <span class="gx-item-sub">{{ $item['desc'] }}</span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endforeach

        {{-- =========================== FACTORIES =========================== --}}
        <section class="gx-fact" id="factories" aria-labelledby="factories-title">
            <div class="ps-container">
                <div class="gx-cat-head gx-cat-head--light">
                    <p class="gx-cat-index">Our network</p>
                    <h2 class="gx-cat-title" id="factories-title">Factories <em>behind</em> every piece</h2>
                    <p class="gx-cat-intro">Our vetted manufacturing network across Pakistan, built on transparency, capacity, and craft.</p>
                </div>

                <ul class="gx-fact-grid">
                    @foreach ($factories as $i => $f)
                        <li class="gx-fact-card">
                            <span class="gx-fact-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="gx-fact-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$f['icon']] !!}</svg>
                            </span>
                            <h3>{{ $f['title'] }}</h3>
                            <p>{{ $f['copy'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    </main>

    @include('partials.cta-row')
    @include('partials.footer')

    {{-- ========================= QUICK VIEW ========================= --}}
    <div class="gx-qv" id="gxQuickView" role="dialog" aria-modal="true" aria-labelledby="gxQvTitle" hidden>
        <div class="gx-qv-backdrop" data-gx-close></div>
        <div class="gx-qv-panel">
            <button type="button" class="gx-qv-close" data-gx-close aria-label="Close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
            <div class="gx-qv-media">
                <img id="gxQvImg" src="" alt="">
                <button type="button" class="gx-qv-nav gx-qv-prev" data-gx-step="-1" aria-label="Previous style">&larr;</button>
                <button type="button" class="gx-qv-nav gx-qv-next" data-gx-step="1" aria-label="Next style">&rarr;</button>
            </div>
            <div class="gx-qv-info">
                <p class="gx-qv-cat" id="gxQvCat"></p>
                <p class="gx-qv-title" id="gxQvTitle"></p>
                <p class="gx-qv-tag" id="gxQvTag"></p>
                <p class="gx-qv-desc" id="gxQvDesc"></p>
                <ul class="gx-qv-points">
                    <li>Made to your spec, from 50 pieces per style</li>
                    <li>Sampling before bulk production</li>
                    <li>Your labels, trims and packaging</li>
                </ul>
                <a class="gx-btn" href="{{ Auth::check() ? route('dashboard') : route('login') }}" data-turbo="false">Start Your Project <span aria-hidden="true">&nearr;</span></a>
                <a class="gx-btn gx-btn--ghost" href="{{ route('contact') }}">Ask about this style</a>
            </div>
        </div>
    </div>

    @vite(['resources/js/gallery.js'])
</body>
</html>
