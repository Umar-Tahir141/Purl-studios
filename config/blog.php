<?php

/*
|--------------------------------------------------------------------------
| Blog posts
|--------------------------------------------------------------------------
| One entry per post, NEWEST FIRST. To publish a post:
|   1. add an entry here (slug = the URL: /blog/{slug})
|   2. put its body in resources/views/blog/posts/{slug}.blade.php
|   3. add /blog/{slug} to public/sitemap.xml
| Images live in public/images. 'faqs' (optional) renders at the end of the
| post AND becomes FAQPage structured data, so they can never drift apart.
*/

return [
    'per_page' => 9,

    'posts' => [
        [
            'slug'             => 'ultimate-guide-find-reliable-clothing-manufacturer',
            'title'            => 'The Ultimate Guide to Find a Reliable Clothing Manufacturer',
            'meta_title'       => 'The Ultimate Guide to Find a Reliable Clothing Manufacturer',
            'meta_description' => "Learn how to find a clothing manufacturer who matches your brand's vision and goals, with tips for choosing reliable suppliers and ensuring quality production.",
            'excerpt'          => 'How to vet a clothing manufacturer: write a clear brief, verify capabilities, review samples, compare quotes, and spot the red flags early.',
            'category'         => 'Manufacturing',
            'keywords'         => ['red flags', 'manufacturers', 'apparel factory', 'timeline', 'location'],
            'published'        => '2026-10-02',
            'updated'          => '2026-10-02',
            'read_minutes'     => 7,
            'image'            => 'images/find-reliable-clothing-manufacturer.webp',
            'image_width'      => 1600,
            'image_height'     => 900,
            'image_alt'        => 'Checklist comparing reliable and unreliable clothing manufacturers.',
        ],
        [
            'slug'             => 'fashion-tech-pack-guide',
            'title'            => 'The Ultimate Guide to Fashion Tech Pack (2026)',
            'meta_title'       => 'Fashion Tech Pack Guide: What Goes In and How to Make One',
            'meta_description' => 'What a fashion tech pack is, why it matters and what goes in one: sketches, measurements, materials, construction, plus a template.',
            'excerpt'          => 'What a tech pack is, what goes inside, how to build one step by step, and a ready-to-use template for your next style.',
            'category'         => 'Tech Packs',
            'keywords'         => ['tech pack', 'fashion tech pack', 'tech pack template', 'ultimate guide'],
            'published'        => '2026-09-29',
            'updated'          => '2026-09-29',
            'read_minutes'     => 8,
            'image'            => 'images/whatis-techpack-image.webp',
            'image_width'      => 1360,
            'image_height'     => 768,
            'image_alt'        => 'Fashion tech pack with flat sketch, measurements, and fabric swatches next to a finished knit garment.',
            'faqs' => [
                ['q' => 'What is a tech pack in fashion?',
                 'a' => "A tech pack is the technical document that tells a manufacturer exactly how to make your garment. It brings together flat sketches, measurements, materials, construction details, and labeling in one place, so the factory builds what you designed instead of guessing. At Purl Studios, it's the first thing we look at when we start a new style."],
                ['q' => 'What should a tech pack include?',
                 'a' => "A complete tech pack has a cover page, flat sketches, a bill of materials, a spec sheet with tolerances, construction notes, colorways and artwork, labeling and packaging details, and a revision log. Our Purl Studios tech pack template covers all these sections, so you can fill it in, style by style, without wondering what's missing."],
                ['q' => 'Who creates a tech pack?',
                 'a' => "Usually, the designer or brand owner, sometimes with help from a technical designer or pattern maker. If you're new to production, you don't have to do it alone. Our team can help you turn a sketch or reference garment into a clear set of specs."],
                ['q' => 'Is there a free tech pack template?',
                 'a' => "Yes. Use the Purl Studios tech pack template. It's built for the categories we make: activewear, workwear, and knitwear. It asks for details like stretch and seam comfort. It also asks about durable stitching and reinforcement. It covers gauge and yarn type too. Copy it into a spreadsheet or document and adapt it to each style."],
                ['q' => 'How long does it take to make a tech pack?',
                 'a' => "A simple garment can take a few hours, and a complex one may take several days, depending on how much detail you already have. Starting with our template usually speeds things up, since the structure is already in place."],
                ['q' => 'Can Purl Studios review my tech pack before I place an order?',
                 'a' => "Absolutely! Just send us what you have, and our team will carefully review it for any missing measurements, unclear construction notes, or material gaps that might slow down sampling or production. Once everything is clear, we'll provide you with a straightforward quote tailored to your specifications."],
                ['q' => 'What if I only have a sketch?',
                 'a' => "That's fine. Many brands start with a sketch or a garment they want to replicate. We'll help you build it out into a full tech pack, so you can move to sampling with confidence."],
            ],
        ],
    ],
];
