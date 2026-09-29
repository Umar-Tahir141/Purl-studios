@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator $posts */
    $page      = $posts->currentPage();
    $pageTitle = $page > 1 ? "Blog - Page {$page} | Purl Studios" : 'Apparel Manufacturing Blog & Guides | Purl Studios';
    $canonical = $page > 1 ? route('blogs', ['page' => $page]) : route('blogs');

    // CollectionPage + the posts on this page + breadcrumb.
    $blogSchema = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'       => 'CollectionPage',
                'name'        => 'Purl Studios Blog',
                'url'         => $canonical,
                'description' => 'Guides on tech packs, sampling and apparel manufacturing for independent fashion brands, from the Purl Studios team.',
                'mainEntity'  => [
                    '@type'           => 'ItemList',
                    'itemListElement' => $posts->getCollection()->values()->map(fn ($p, $i) => [
                        '@type'    => 'ListItem',
                        'position' => ($posts->firstItem() ?? 1) + $i,
                        'url'      => route('blog.show', $p['slug']),
                        'name'     => $p['title'],
                    ])->all(),
                ],
            ],
            [
                '@type'           => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blogs')],
                ],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/purlstudios.css', 'resources/css/blog.css'])
    @include('partials.seo', [
        'metaTitle'       => $pageTitle,
        'metaDescription' => 'Guides on tech packs, sampling and apparel manufacturing for independent fashion brands, from the Purl Studios team.',
        'metaImage'       => $posts->first()['image'] ?? 'images/whatis-techpack-image.webp',
        'metaCanonical'   => $canonical,
        'metaPrev'        => $posts->previousPageUrl(),
        'metaNext'        => $posts->nextPageUrl(),
        'metaSchema'      => $blogSchema,
    ])
</head>

<body class="blog-page">
    @include('partials.navbar')

    <header class="blog-hero">
        <div class="ps-container">
            <div role="navigation" class="blog-crumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Blog</span>
            </div>
            <h1 class="blog-hero-title">The Purl Studios <em>Blog</em></h1>
            <p class="blog-hero-sub">
                Practical guides on tech packs, sampling and apparel manufacturing for
                independent fashion brands.
            </p>
        </div>
    </header>

    <main class="blog-list-section">
        <div class="ps-container">
            @if ($posts->isEmpty())
                <p class="blog-empty">New articles are on the way. Check back soon.</p>
            @else
                <ul class="blog-grid">
                    @foreach ($posts as $i => $post)
                        <li>
                            <article class="blog-card">
                                <a class="blog-card-link" href="{{ route('blog.show', $post['slug']) }}">
                                    <figure class="blog-card-thumb">
                                        <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] }}"
                                             width="{{ $post['image_width'] }}" height="{{ $post['image_height'] }}"
                                             @if ($loop->first && $page === 1) fetchpriority="high" @else loading="lazy" @endif
                                             decoding="async">
                                    </figure>
                                    <div class="blog-card-body">
                                        <p class="blog-card-meta">
                                            <span class="blog-card-cat">{{ $post['category'] }}</span>
                                            <span>{{ $post['read_minutes'] }} min read</span>
                                        </p>
                                        <h2 class="blog-card-title">{{ $post['title'] }}</h2>
                                        <p class="blog-card-excerpt">{{ $post['excerpt'] }}</p>
                                        <p class="blog-card-foot">
                                            <time datetime="{{ $post['published'] }}">{{ \Carbon\Carbon::parse($post['published'])->format('M j, Y') }}</time>
                                            <span class="blog-card-more">Read article <span aria-hidden="true">&rarr;</span></span>
                                        </p>
                                    </div>
                                </a>
                            </article>
                        </li>
                    @endforeach
                </ul>

                @if ($posts->hasPages())
                    <div role="navigation" class="blog-pager" aria-label="Blog pages">
                        @if ($posts->onFirstPage())
                            <span class="blog-pager-btn is-disabled" aria-disabled="true">&larr; Prev</span>
                        @else
                            <a class="blog-pager-btn" href="{{ $posts->previousPageUrl() }}" rel="prev">&larr; Prev</a>
                        @endif

                        <ol class="blog-pager-pages">
                            @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $n => $url)
                                <li>
                                    @if ($n === $page)
                                        <span class="blog-pager-num is-current" aria-current="page">{{ $n }}</span>
                                    @else
                                        <a class="blog-pager-num" href="{{ $n === 1 ? route('blogs') : $url }}">{{ $n }}</a>
                                    @endif
                                </li>
                            @endforeach
                        </ol>

                        @if ($posts->hasMorePages())
                            <a class="blog-pager-btn" href="{{ $posts->nextPageUrl() }}" rel="next">Next &rarr;</a>
                        @else
                            <span class="blog-pager-btn is-disabled" aria-disabled="true">Next &rarr;</span>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </main>

    @include('partials.footer')

    @vite(['resources/js/purlstudios.js'])
</body>
</html>
