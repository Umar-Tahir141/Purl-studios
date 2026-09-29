@php
    $url       = route('blog.show', $post['slug']);
    $published = \Carbon\Carbon::parse($post['published']);
    $updated   = \Carbon\Carbon::parse($post['updated'] ?? $post['published']);
    $imageUrl  = url($post['image']);
    $faqs      = $post['faqs'] ?? [];

    $graph = [
        [
            '@type'            => 'BlogPosting',
            'headline'         => $post['title'],
            'description'      => $post['meta_description'],
            'image'            => [
                '@type'  => 'ImageObject',
                'url'    => $imageUrl,
                'width'  => $post['image_width'],
                'height' => $post['image_height'],
            ],
            'datePublished'    => $published->toAtomString(),
            'dateModified'     => $updated->toAtomString(),
            'author'           => ['@type' => 'Organization', 'name' => 'Purl Studios', 'url' => url('/')],
            'publisher'        => [
                '@type' => 'Organization',
                'name'  => 'Purl Studios',
                'logo'  => ['@type' => 'ImageObject', 'url' => url('images/purl-studios-final.png')],
            ],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'keywords'         => implode(', ', $post['keywords'] ?? []),
            'articleSection'   => $post['category'],
            'inLanguage'       => 'en',
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blogs')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $url],
            ],
        ],
    ];

    if ($faqs) {
        $graph[] = [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $faqs),
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset($post['image']) }}" fetchpriority="high">
    @vite(['resources/css/purlstudios.css', 'resources/css/blog.css'])
    @include('partials.seo', [
        'metaTitle'       => $post['meta_title'],
        'metaDescription' => $post['meta_description'],
        'metaImage'       => $post['image'],
        'metaType'        => 'article',
        'metaPublished'   => $published->toAtomString(),
        'metaUpdated'     => $updated->toAtomString(),
        'metaSchema'      => ['@context' => 'https://schema.org', '@graph' => $graph],
    ])
</head>

<body class="blog-page blog-post-page">
    @include('partials.navbar')

    <article class="post">
        <header class="post-hero">
            <div class="post-wrap">
                <div role="navigation" class="blog-crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
                    <a href="{{ route('blogs') }}">Blog</a><span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $post['category'] }}</span>
                </div>

                <p class="post-cat">{{ $post['category'] }}</p>
                <h1 class="post-title">{{ $post['title'] }}</h1>

                <p class="post-meta">
                    <span>By Purl Studios</span>
                    <span aria-hidden="true">&middot;</span>
                    <time datetime="{{ $published->toDateString() }}">{{ $published->format('F j, Y') }}</time>
                    <span aria-hidden="true">&middot;</span>
                    <span>{{ $post['read_minutes'] }} min read</span>
                </p>
            </div>

            <figure class="post-cover">
                <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] }}"
                     width="{{ $post['image_width'] }}" height="{{ $post['image_height'] }}"
                     fetchpriority="high" decoding="async">
            </figure>
        </header>

        <div class="post-wrap post-body">
            @include('blog.posts.' . $post['slug'])

            @if ($faqs)
                <section class="post-faq" aria-labelledby="faq">
                    <h2 id="faq">Tech Pack FAQ: Answers From Purl Studios</h2>
                    @foreach ($faqs as $faq)
                        <details class="post-faq-item" @if ($loop->first) open @endif>
                            <summary><h3>{{ $faq['q'] }}</h3></summary>
                            <p>{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </section>
            @endif
        </div>

        <aside class="post-wrap">
            <div class="post-cta">
                <p class="post-cta-kicker">Let's stitch your idea together.</p>
                <h2 class="post-cta-title">From first sketch to finished garment, Purl Studios is here to help.</h2>
                <p class="post-cta-text">
                    Your design deserves a great start. Whether it's activewear, workwear, or knitwear,
                    our team at Purl Studios will read every detail and help you get it right.
                </p>
                <div class="post-cta-actions">
                    <a href="{{ Auth::check() ? route('dashboard') : route('login') }}" class="post-btn post-btn--solid" data-turbo="false">Start Your Project</a>
                    <a href="{{ route('contact') }}" class="post-btn post-btn--ghost">Talk to Our Team</a>
                </div>
            </div>
        </aside>
    </article>

    @if ($related->isNotEmpty())
        <section class="blog-list-section blog-related" aria-labelledby="keep-reading">
            <div class="ps-container">
                <h2 id="keep-reading" class="blog-related-title">Keep reading</h2>
                <ul class="blog-grid">
                    @foreach ($related as $r)
                        <li>
                            <article class="blog-card">
                                <a class="blog-card-link" href="{{ route('blog.show', $r['slug']) }}">
                                    <figure class="blog-card-thumb">
                                        <img src="{{ asset($r['image']) }}" alt="{{ $r['image_alt'] }}"
                                             width="{{ $r['image_width'] }}" height="{{ $r['image_height'] }}" loading="lazy" decoding="async">
                                    </figure>
                                    <div class="blog-card-body">
                                        <p class="blog-card-meta"><span class="blog-card-cat">{{ $r['category'] }}</span><span>{{ $r['read_minutes'] }} min read</span></p>
                                        <h3 class="blog-card-title">{{ $r['title'] }}</h3>
                                    </div>
                                </a>
                            </article>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @include('partials.footer')

    @vite(['resources/js/purlstudios.js'])
</body>
</html>
