<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }</script>
    <link
        href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans"
        rel="stylesheet">
    {{-- purlstudios.css carries the shared container, palette and font stack;
         contact.css only adds what this page needs on top. --}}
    @vite(['resources/css/purlstudios.css', 'resources/css/contact.css'])
    @include('partials.seo', [
        'metaTitle' => "Contact Us | Purl Studios",
        'metaDescription' => "Talk to Purl Studios about pricing, sampling or production timelines for your next apparel run - our team replies within one business day.",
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
                        <img src="{{ asset('images/contact-logo.png') }}" alt="Purl Studios">
                    </a>

                    <h2 class="ct-info-title">Whether you're refining an idea or ready to place an order, our team is here to help guide you through every step.</h2>

                    <p class="ct-info-body">Have a question about pricing, sampling, or production timelines? Reach out and a member of our team will get back to you shortly. If you already have a tech pack or reference images ready, feel free to attach them so we can better understand your project from the start.</p>

                    <div class="ct-info-divider" aria-hidden="true"></div>

                    <a href="#contactForm" class="ct-info-link" id="ctGetInTouch">
                        Get in Touch
                        <img src="{{ asset('images/contact-arrow.png') }}" alt="" class="ct-info-link-arrow">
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

    {{-- Shared footer, unchanged --}}
    @include('partials.footer')

    @vite(['resources/js/purlstudios.js', 'resources/js/contact.js'])
</body>
</html>
