@php
    /*
     |----------------------------------------------------------------
     | FAQ copy
     |----------------------------------------------------------------
     | Client-supplied copy, reproduced verbatim. These are the real
     | answers - do not paraphrase them, and do not "correct" figures
     | here against other pages. If a number changes, it changes here
     | first and the other pages follow.
     |
     | Defined at the top of the file, not inside the accordion, because
     | the <head> builds the FAQPage structured data from this same array.
     | One source, so the schema can never drift from the rendered answers.
     */
    $faqs = [
        [
            'q' => "What is PURL Studio?",
            'a' => "PURL Studio is a full-service apparel manufacturing partner that helps brands and creators make high-quality clothing. PURL Studio handles everything from the idea to large-scale production, all in one place.",
        ],
        [
            'q' => "Do I need experience to produce with you?",
            'a' => "Not at all. PURL Studio's process is simple for beginners. Gives expert help at every step. You only need an idea – no manufacturing background is required.",
        ],
        [
            'q' => "What is your Minimum Order Quantity (MOQ)?",
            'a' => "PURL Studio takes orders that start at 50 units per style. The exact minimum may change if the fabric or design is more complex.",
        ],
        [
            'q' => "Can I create my clothes from scratch?",
            'a' => "Yes. You can design clothes from the ground up. Choose the material, fit, color, wash, decorations, construction details and labels. PURL Studio's trusted network lets you make a range of clothing making PURL Studio your one-stop production partner.",
        ],
        [
            'q' => "What do I need to get started?",
            'a' => "To begin you only need a product idea and a finished tech pack. You can build the tech pack with PURL Studio's templates. Help or you can send your own mockups and specs. PURL Studio reviews everything to make sure it is ready for production.",
        ],
        [
            'q' => "Can I start without fashion design experience?",
            'a' => "Yes. PURL Studio will guide you through the process. You will also get templates and tools that are made for people who're not designers.",
        ],
        [
            'q' => "What is the timeline for sampling and production?",
            'a' => "Sampling usually takes 5–7 weeks. After that bulk production takes another 5–7 weeks.",
        ],
        [
            'q' => "How far in advance should I plan my collection or garment drop?",
            'a' => "Good planning is essential. The design and prototype phase can take time. Normally working with suppliers needs 9–18 months. PURL Studio reduces that time. PURL Studio recommends you start planning 4–6 months before you want to launch.",
        ],
        [
            'q' => "When does the lead time for sampling and production begin?",
            'a' => "After you pay the invoice PURL Studio prepares your files for production. Sends them to you for approval. Production only starts after you confirm. PURL Studio also needs 1–2 weeks to plan production, secure trims and fabrics before manufacturing starts. If there are any delays PURL Studio will let you know away with a new delivery date.",
        ],
        [
            'q' => "Do I need to manage production myself?",
            'a' => "No. PURL Studio takes care of all production logistics so you can focus on designing, branding and creative direction.",
        ],
        [
            'q' => "How can PURL Studio help scale my brand?",
            'a' => "PURL Studio links your brand to a network that works for on-demand production. This makes it easy to offer products without stretching your resources. PURL Studio's system lets you do small drops so you can grow your range without losing design or quality and stay flexible as you expand.",
        ],
        [
            'q' => "Who is PURL Studio designed for?",
            'a' => "PURL Studio is for fashion brands and small teams that want to launch strong products, grow their line, focus on brand building and scale efficiently without the hassle of running manufacturing in-house.",
        ],
        [
            'q' => "Can I get help during product creation?",
            'a' => "Absolutely. PURL Studio gives you access to a team that supports you all the way. PURL Studio does not offer design services but PURL Studio is here to help you bring your vision to life – you bring the idea and PURL Studio helps you execute it.",
        ],
        [
            'q' => "Do you accept returns or exchanges?",
            'a' => "All sales are final. Because every garment is custom-made for your order PURL Studio cannot accept returns or exchanges.",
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
         faqs.css only adds what this page needs on top. --}}
    @vite(['resources/css/purlstudios.css', 'resources/css/faqs.css'])
    @php
        // Google reads this to know each block is a question and its answer,
        // which is what gets an FAQ page understood rather than skimmed.
        $faqSchema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type'          => 'Question',
                'name'           => $faq['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
            ], $faqs),
        ];
    @endphp
    @include('partials.seo', [
        'metaTitle' => "Apparel Manufacturing FAQs - MOQ, Sampling & Lead Times | Purl Studios",
        'metaDescription' => "Answers to common questions about minimum order quantities, sampling, production timelines and how Purl Studios manufactures for independent fashion brands.",
        'metaSchema' => $faqSchema,
    ])
</head>

<body class="faq-page">
    {{-- Shared navbar, unchanged --}}
    @include('partials.navbar')

    {{-- ============ HERO ============ --}}
    <header class="faq-hero">
        <div class="ps-container">
            <h1 class="faq-hero-title">FAQs</h1>
            <p class="faq-hero-sub">Frequently Asked Questions</p>

            <p class="faq-hero-intro">
                Everything brands ask us before their first production run - minimum order
                quantities, how sampling works, what a tech pack needs to contain, and how
                long a garment drop really takes from approval to delivery. If you want the
                process itself rather than the short answers, the
                <a href="{{ route('how-works') }}">How It Works</a> page walks through all
                seven stages, and <a href="{{ route('capabilities') }}">Capabilities</a>
                covers the fabrics, washes, printing and finishing we produce in-house.
                Still stuck on something? <a href="{{ route('contact') }}">Talk to our team</a>.
            </p>
        </div>
    </header>

    {{-- ============ ACCORDION ============ --}}
    <section class="faq-list-section">
        <div class="ps-container faq-list-wrap">
            <div class="faq-acc" data-faq-acc>

                @foreach ($faqs as $i => $faq)
                    <div class="faq-item @if($i === 0) is-open @endif">
                        <button type="button" class="faq-item-head" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faq-panel-{{ $i }}">
                            <span class="faq-item-title">{{ $i + 1 }}. {{ $faq['q'] }}</span>
                            <span class="faq-item-chevron" aria-hidden="true">
                                <svg viewBox="0 0 16 16"><path d="M4 6l4 4 4-4" /></svg>
                            </span>
                        </button>
                        <div class="faq-item-panel" id="faq-panel-{{ $i }}">
                            <div>
                                <div class="faq-item-body">
                                    <p>{{ $faq['a'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ HAVE A PROJECT IN MIND / NEXT MOVE? ============
         Same section as on the homepage (purlstudios.blade.php), placed
         here directly before the footer in place of the old purple
         "Ready to Make Your Next Move?" banner. --}}
    <section class="faq-project">
        <div class="ps-container">
            <div class="faq-project-panel">
                <img class="faq-project-bloom" src="{{ asset('images/flower.png') }}"
                     alt="Decorative purple flower graphic" width="900" height="900" aria-hidden="true" loading="lazy">

                <h2 class="faq-project-title">
                    Have a<span class="faq-project-chip" aria-hidden="true"><img
                        src="{{ asset('images/about-fabric-rolls.jpg') }}" alt="Rolls of fabric ready for garment production"
                        width="510" height="315" loading="lazy"></span>Project in Mind
                    <br>Next Move?
                </h2>

                <p class="faq-project-sub">Let us help you build something better.</p>
                <p class="faq-project-line">Purl Studios Garment Manufacturing, Reimagined.</p>

                <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                   class="faq-project-btn" data-turbo="false">Start Your Project</a>
            </div>
        </div>
    </section>

    {{-- Shared footer, unchanged --}}
    @include('partials.footer')

    @vite(['resources/js/purlstudios.js', 'resources/js/faqs.js'])
</body>
</html>
