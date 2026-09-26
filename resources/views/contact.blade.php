<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
         contact.css only adds what this page needs on top. --}}
    @vite(['resources/css/purlstudios.css', 'resources/css/contact.css'])
    @php
        // A ContactPage with a reachable contactPoint: it tells Google this
        // page exists to start a conversation, and which channels are real.
        $contactSchema = [
            '@context' => 'https://schema.org',
            '@type'    => 'ContactPage',
            'url'      => url()->current(),
            'name'     => 'Contact Purl Studios',
            'description' => 'Start an apparel manufacturing enquiry with Purl Studios - pricing, sampling, tech pack review and production timelines.',
            'mainEntity' => [
                '@type' => 'Organization',
                'name'  => 'Purl Studios',
                'url'   => url('/'),
                'email' => 'info@purlstudios.com',
                'telephone' => '+1-346-805-8224',
                'address'   => ['@type' => 'PostalAddress', 'addressCountry' => 'PK'],
                'contactPoint' => [[
                    '@type'             => 'ContactPoint',
                    'contactType'       => 'sales',
                    'email'             => 'info@purlstudios.com',
                    'telephone'         => '+1-346-805-8224',
                    'availableLanguage' => ['English', 'Urdu'],
                    'areaServed'        => 'Worldwide',
                ]],
            ],
        ];
    @endphp
    @include('partials.seo', [
        'metaTitle' => "Contact Purl Studios - Apparel Manufacturing Enquiries",
        'metaDescription' => "Talk to Purl Studios about pricing, sampling or production timelines for your next apparel run - our team replies within one business day.",
        'metaSchema' => $contactSchema,
    ])
</head>

<body class="ct-page">
    {{-- Shared navbar, unchanged --}}
    @include('partials.navbar')

    {{-- ============ HERO ============ --}}
    <header class="ct-hero">
        <div class="ps-container">
            <h1 class="ct-hero-title">Contact Us</h1>
            <p class="ct-hero-sub">Let's Talk About Your Project</p>
        </div>
    </header>

    {{-- ============ INFO + FORM ============ --}}
    <section class="ct-body">
        <div class="ps-container">
            <div class="ct-grid">

                {{-- Info panel --}}
                <div class="ct-info">
                    <a href="{{ route('home') }}" class="ct-info-logo" data-turbo="false">
                        <img src="{{ asset('images/contact-logo.webp') }}" alt="Purl Studios">
                    </a>

                    <h2 class="ct-info-title">Whether you're refining an idea or ready to place an order, our team is here to help guide you through every step.</h2>

                    <p class="ct-info-body">Have a question about pricing, sampling, or production timelines? Reach out and a member of our team will get back to you shortly. If you already have a tech pack or reference images ready, feel free to attach them so we can better understand your project from the start.</p>

                    <div class="ct-info-divider" aria-hidden="true"></div>

                    <a href="#contactForm" class="ct-info-link" id="ctGetInTouch">
                        Get in Touch
                        <img loading="lazy" decoding="async" src="{{ asset('images/contact-arrow.png') }}" alt="Arrow icon" class="ct-info-link-arrow">
                    </a>
                </div>

                {{-- Form panel --}}
                <div class="ct-form-card">
                    @if (session('success'))
                        <div class="ct-alert ct-alert-success">{{ session('success') }}</div>
                    @elseif ($errors->any())
                        <div class="ct-alert ct-alert-error">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" id="contactForm" data-turbo="false">
                        @csrf

                        {{-- Honeypot - hidden from real visitors, catches simple bots. --}}
                        <div class="ct-hp" aria-hidden="true">
                            <label for="company_site">Leave this field empty</label>
                            <input type="text" name="company_site" id="company_site" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="ct-field">
                            <label for="full_name">Full Name</label>
                            <input type="text" name="full_name" id="full_name" placeholder="Full Name here"
                                   value="{{ old('full_name') }}" required maxlength="120" autocomplete="name">
                        </div>

                        <div class="ct-field">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" id="email" placeholder="Enter email"
                                   value="{{ old('email') }}" required maxlength="190" autocomplete="email">
                        </div>

                        <div class="ct-field">
                            <label for="company_name">Company Name</label>
                            <input type="text" name="company_name" id="company_name" placeholder="Enter Company Name"
                                   value="{{ old('company_name') }}" maxlength="150" autocomplete="organization">
                        </div>

                        <div class="ct-field">
                            <label for="message">Description</label>
                            <textarea name="message" id="message" placeholder="Type your message here"
                                      required maxlength="5000">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="button button--solid ct-submit" id="ctSubmit">
                            <span class="button__flair"></span>
                            <span class="button__label">Contact Us</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    {{-- ============ WHAT HAPPENS NEXT ============
         A contact page that is only a form reads as thin content to a
         crawler, and leaves a first-time brand guessing about what it has
         just signed up for. This section answers both: it is the actual
         intake process, written as text. --}}
    <section class="ct-next">
        <div class="ps-container">
            <h2 class="ct-next-title">What happens after you get in touch</h2>

            <p class="ct-next-lead">
                Every enquiry is read by our sourcing team in Pakistan rather than routed
                through a ticket queue. Here is the sequence from your first message to a
                costed quote, so you know what to expect and roughly when.
            </p>

            <ol class="ct-next-steps">
                <li class="ct-next-step">
                    <span class="ct-next-num">01</span>
                    <h3>We review your brief within one business day</h3>
                    <p>
                        If you attached a tech pack, our product development team reads it
                        against garment specs, measurements, construction notes and trims,
                        and comes back with anything that is missing before costing starts.
                        No tech pack yet? You can build one using our templates, and a
                        reference image plus a rough quantity is enough to start the conversation.
                    </p>
                </li>
                <li class="ct-next-step">
                    <span class="ct-next-num">02</span>
                    <h3>We match your style to the right production partner</h3>
                    <p>
                        Knitwear, denim, embroidery and embellishment each go to a partner
                        that specialises in it rather than a single general factory. That
                        matching step is why quoting takes a conversation and not a
                        calculator. Our full range of fabrics, washes, printing and
                        finishing is on the
                        <a href="{{ route('capabilities') }}">Capabilities</a> page.
                    </p>
                </li>
                <li class="ct-next-step">
                    <span class="ct-next-num">03</span>
                    <h3>You get a sampling quote, then a production quote</h3>
                    <p>
                        Sampling is invoiced first and paid securely by card through Stripe
                        Checkout. Sampling usually takes five to seven weeks. Once you approve
                        the sample you request a production quote for your order quantity -
                        orders start at 50 units per style - and bulk production takes another
                        five to seven weeks. The full sequence is broken down on
                        <a href="{{ route('how-works') }}">How It Works</a>.
                    </p>
                </li>
            </ol>

            <div class="ct-next-direct">
                <h3>Prefer to reach us directly?</h3>
                <p>
                    Email <a href="mailto:info@purlstudios.com">info@purlstudios.com</a> or
                    call <a href="tel:+13468058224">+1 (346) 805-8224</a>. For quick questions
                    about minimum order quantities, lead times or what belongs in a tech pack,
                    most answers are already on our
                    <a href="{{ route('faqs') }}">FAQs</a> page, and indicative costs are on
                    <a href="{{ route('pricing') }}">Pricing</a>.
                </p>
            </div>
        </div>
    </section>

    {{-- Shared footer, unchanged --}}
    @include('partials.footer')

    @vite(['resources/js/purlstudios.js', 'resources/js/contact.js'])
</body>
</html>
