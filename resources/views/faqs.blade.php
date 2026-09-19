<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script>if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }</script>
    <link
        href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans"
        rel="stylesheet">
    {{-- purlstudios.css carries the shared container, palette and font stack;
         faqs.css only adds what this page needs on top. --}}
    @vite(['resources/css/purlstudios.css', 'resources/css/faqs.css'])
    @include('partials.seo', [
        'metaTitle' => "FAQs | Purl Studios",
        'metaDescription' => "Answers to common questions about minimum order quantities, sampling, production timelines and how Purl Studios manufactures for independent fashion brands.",
    ])
</head>

<body class="faq-page">
    {{-- Shared navbar, unchanged --}}
    @include('partials.navbar')

    {{-- ============ HERO ============ --}}
    <header class="faq-hero">
        <div class="ps-container">
            <h1 class="faq-hero-title">FAQ's</h1>
            <p class="faq-hero-sub">Frequently Asked Questions</p>
        </div>
    </header>

    {{-- ============ ACCORDION ============ --}}
    <section class="faq-list-section">
        <div class="ps-container faq-list-wrap">
            <div class="faq-acc" data-faq-acc>
                @php
                    /*
                     |----------------------------------------------------------------
                     | FAQ copy
                     |----------------------------------------------------------------
                     | Question 1's answer is the only one written in the Figma "FAQ's"
                     | frame - every other row was left closed with no answer supplied
                     | there (confirmed via the designer's own comment: the rest live
                     | "in pdf" outside the file). The answers below are written from
                     | facts already published elsewhere on this site (MOQ, lead times,
                     | sampling, quality-claim window) so nothing here contradicts the
                     | Pricing, How It Works or Terms pages. Flagged to the client for
                     | a copy pass once the real FAQ PDF is available.
                     */
                    $faqs = [
                        [
                            'q' => "What is PURL Studio?",
                            'a' => "PURL Studio is a full-service apparel manufacturing partner that helps brands and creators make high-quality clothing. PURL Studio handles everything from the idea to large-scale production, all in one place.",
                        ],
                        [
                            'q' => "Do I need experience to produce with you?",
                            'a' => "No. Our team guides you through every stage - from your first sketch or reference image to an approved tech pack and a finished production run - so no manufacturing background is required.",
                        ],
                        [
                            'q' => "What is your Minimum Order Quantity (MOQ)?",
                            'a' => "Our standard minimum is 50 pieces per style. You're welcome to order more - 100, 200 or beyond - once you're ready to scale.",
                        ],
                        [
                            'q' => "Can I create my clothes from scratch?",
                            'a' => "Yes. We offer full-range capabilities across every stage of garment production, including design and development, so a style can start as nothing more than an idea.",
                        ],
                        [
                            'q' => "What do I need to get started?",
                            'a' => "A tech pack or reference images help us understand your project fastest, but they aren't required to begin - a clear idea of the garment and quantity you want is enough to start a conversation.",
                        ],
                        [
                            'q' => "Can I start without fashion design experience?",
                            'a' => "Yes. Our team can help translate your idea into a proper tech pack and guide fabric, fit and construction decisions along the way.",
                        ],
                        [
                            'q' => "What is the timeline for sampling and production?",
                            'a' => "Digital sampling typically takes about a week, physical sampling runs 5-7 weeks, and bulk production runs a further 5-7 weeks once a sample is approved.",
                        ],
                        [
                            'q' => "How far in advance should I plan my collection or garment drop?",
                            'a' => "Given sampling and production combined, we recommend planning 10-14 weeks ahead of your target launch date, with extra time built in for design revisions.",
                        ],
                        [
                            'q' => "When does the lead time for sampling and production begin?",
                            'a' => "Lead times are calculated from the date of receipt of the advance payment or the date of written approval of the pre-production sample, whichever is later.",
                        ],
                        [
                            'q' => "Do I need to manage production myself?",
                            'a' => "No. Once your order is confirmed it moves into our Production tab, where you can track every stage of development without having to chase suppliers yourself.",
                        ],
                        [
                            'q' => "How can PURL Studio help scale my brand?",
                            'a' => "We connect you to a coordinated manufacturing network across Pakistan through one structured workflow, so growing from a small first run to repeat bulk orders doesn't mean finding and vetting new suppliers each time.",
                        ],
                        [
                            'q' => "Who is PURL Studio designed for?",
                            'a' => "Independent fashion brands and creators who want quality manufacturing without having to build an in-house sourcing team.",
                        ],
                        [
                            'q' => "Can I get help during product creation?",
                            'a' => "Yes. Our team supports you through tech pack development, fabric and trim sourcing, and sample review, so you're never working it out alone.",
                        ],
                        [
                            'q' => "Do you accept returns or exchanges?",
                            'a' => "Because every order is custom-manufactured to your specification, we don't offer general returns or exchanges once bulk production has shipped. Any quality claim raised in writing within 15 days of receipt, and supported by evidence, will be reviewed against the approved pre-production sample.",
                        ],
                    ];
                @endphp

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
                     alt="" width="900" height="900" aria-hidden="true" loading="lazy">

                <h2 class="faq-project-title">
                    Have a<span class="faq-project-chip" aria-hidden="true"><img
                        src="{{ asset('images/about-fabric-rolls.jpg') }}" alt=""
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
