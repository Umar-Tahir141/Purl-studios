<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    {{-- reload should start at the top of the page, not the last-scrolled section --}}
    <script>if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }</script>
    <title>Purl Studios — Custom Garment Manufacturing</title>
    <link
    href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans"
    rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Manrope:wght@200..800&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <link
    href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans"
    rel="stylesheet">
    @vite(['resources/css/purlstudios.css'])
</head>

<body>
    <!--=========== NAVBAR ===========-->
    @include('partials.navbar')

    <!--============ HERO ============-->
    <section class="hero" id="hero">
        <div class="hero-video-wrap">
            <video autoplay muted loop playsinline poster="{{ asset('images/vid-poster.jpg') }}">
                <source src="{{ asset('images/hero-video-main.mp4') }}" type="video/mp4">
            </video>
        </div>
        <div class="hero-overlay"></div>

        <div class="hero-inner">
            <div class="hero-top">
                <h1><span class="hero-underline">Build
                <img src="/images/Vector.png" class="hiw-underline" alt=""></span> the fashion brand you believe in</h1>
                <p class="hero-sub">Connect With Specialized Manufacturers and Scale With Confidence</p>
            </div>


        <!-- ============ STATS BLOCK — drop inside hero section ============ -->
<div class="stats-block">
    <div class="stat-card">
        <h3 class="stat-number">50 PCS+</h3>
        <p class="stat-label">Minimum Orders Quantity</p>
    </div>
    <div class="stat-card">
        <h3 class="stat-number">4-8 Weeks</h3>
        <p class="stat-label">Production Lead Time&nbsp; (After Sampling)</p>
    </div>
    <div class="stat-card">
        <h3 class="stat-number">50+</h3>
        <p class="stat-label">Verified Manufacturing Partners</p>
    </div>
    <div class="stat-card">
        <h3 class="stat-number">100%</h3>
        <p class="stat-label">Transparent Pricing &amp; Production Workflow</p>
    </div>
</div>


            <div class="hero-bottom">
                <p>Building a successful fashion brand requires the right manufacturing partner. We help
                    budding and establishing brands to transform their concepts into top-tier, market-ready
                    apparel through reliable product development and manufacturing solutions.</p>
                <a href="#contact" class="button button--ghost">
                    <span class="button__flair"></span>
                    <span class="button__label">Contact Us</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============ PROBLEM SECTION ============ -->
    <section class="problem-section">
        <div class="ps-container">
            <div class="prob-body">
                <div class="prob-left">
                    <h2 class="ps-h2">Every Brand Starts With an Idea.</h2>
                    <p style="font-weight:600; margin-bottom: 30px;">Launching a fashion brand should be exciting.</p>
                    <p>Many founders spend weeks searching for suppliers, comparing quotes, waiting for
                        replies, chasing production updates, and hoping the final product matches the
                        original vision. What should be the beginning of growth often becomes months of
                        uncertainty.</p>
                </div>
                <div class="prob-right">
                    <div class="prob-diamond"><img src={{ asset('images/diamond-icon.png') }} alt="Diamond icon"></div>
                    <h2 class="ps-h2 highlight">Then Manufacturing Gets in the Way?</h2>
                    <div class="prob-foot">
                        <span class="prob-rule"></span>
                        <a href="{{ route('how-works') }}" class="button">
                            <span class="button__flair"></span>
                            <span class="button__label ">See How it Works</span>
                            <span class="button__arrow">&#8599;</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="prob-images">
                <img class="prob-img-a" src={{ asset('images/product12.png') }} alt="Design desk with fabric swatches">
                <img class="prob-img-b" src={{ asset('images/product13.png') }} alt="Founder reviewing samples">
            </div>
        </div>
    </section>

    <!-- ============ DARK "HANDLE YOUR PROBLEMS" SECTION ============ -->
    <section class="handle-section">
        <div class="ps-container">
            <div class="handle-head">
                <h2 class="ps-h2">Here we <span class="grad-text">handle your</span><br>problems</h2>
                <svg class="handle-mark" viewBox="0 0 90 90" fill="none">
                    <rect x="8" y="8" width="34" height="34" rx="6" stroke="#6D20EC" stroke-width="3" />
                    <rect x="48" y="48" width="34" height="34" rx="6" stroke="#6D20EC" stroke-width="3" opacity="0.5" />
                    <rect x="48" y="8" width="34" height="34" rx="6" fill="#6D20EC" opacity="0.15" />
                </svg>
            </div>

            <div class="handle-grid">
                <div class="handle-col">
                    <p class="handle-col-heading">We work with fashion founders who are ready to build — not spend another quarter
                        untangling suppliers.</p>
                    <p>You bring the vision. We make sure it survives the journey. Ready to see what your
                        production could actually look like?</p>
                    <a href="{{ route('how-works') }}" class="button">
                        <span class="button__flair"></span>
                        <span class="button__label button-label-white">See How it Works</span>
                        <span class="button__arrow">&#8599;</span>
                    </a>
                </div>
                <div class="handle-col">
                    <p>From first sample to final shipment, we manage the manufacturing process end to end:
                        sourcing, production, quality control, and communication that doesn't leave you
                        guessing.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ MANUFACTURING PARTNER GRID ============ -->
    <section class="partner-section" id="capabilities">
        <div class="ps-container">
            <div class="partner-head">
                <h2 class="ps-h2">The Right Manufacturing <span class="highlight">Partner</span> for Every
                    Product You Create.</h2>
                <p class="ps-lead">Rather than coordinating across multiple suppliers, manufacturers, and
                    agents, gain access to a connected manufacturing ecosystem through a single, experienced
                    team.</p>
            </div>
            <p class="partner-top">Streamline your sourcing from Start to Finish</p>
            <div class="partner-grid">
                <div class="partner-card">
                    <h3>One partner full purpose</h3>
                    <p>From development to final production, all under one roof.</p>
                </div>
                <div class="partner-card ">
                    <h3>Materials, Handled</h3>
                    <p>We source the right fabrics, trims, and packaging — no vendor-hunting required.</p>
                </div>
                <div class="partner-card">
                    <h3>Idea Made Real</h3>
                    <p>Turn concepts, references, or designs into production-ready products.</p>
                </div>
                <div class="partner-card">
                    <h3>Quality Checked, Every Step</h3>
                    <p>Materials, sampling, production, inspection — all monitored.</p>
                </div>
                <div class="partner-card">
                    <h3>MOQ</h3>
                    <p>Low MOQs for testing, bulk runs for scaling.</p>
                </div>
                <div class="partner-card">
                    <h3>Grows With You</h3>
                    <p>Start small, scale up whenever you're ready.</p>
                </div>
            </div>
        </div>
    </section>

    <!--================== WHY PAKISTAN =================-->
    <section class="pakistan-section">
        <div class="ps-container">
            <div class="pakistan-head">
                <p class="ps-eyebrow">Why Pakistan?</p>
                <h2 class="ps-h2">Six Sigma Production Finally Made Accessible.</h2>
            </div>

            <div class="pakistan-card">
                <div class="pakistan-text">
                    <p><strong>Pakistan</strong> has become one of the world's strongest apparel
                        manufacturing hubs.</p>
                    <p>Its factories produce garments for internationally recognized brands, combining
                        skilled craftsmanship, modern production capabilities and competitive pricing.</p>
                    <p>The manufacturing capability has always been here. The challenge has been navigating
                        it.</p>
                    <p><strong>Purl Studios</strong> bridges that gap by connecting global brands with
                        Pakistan's trusted manufacturing ecosystem through one structured, transparent
                        workflow.</p>
                    <a href="{{ route('how-works') }}" class="button">
                        <span class="button__flair"></span>
                        <span class="button__label">See How it Works</span>
                        <span class="button__arrow">&#8599;</span>
                    </a>
                </div>
                <div class="pakistan-map">
                    <img alt="Pakistan Manufacturing Hubs" src={{ asset('images/pakistan-home.png') }} />
                </div>
            </div>
        </div>
    </section>

    <!-- ============ COLLECTION GRID ============ -->
    <section class="collection-section" id="sourcing">
        <div class="ps-container">
            <div class="collection-head">
                <h2 class="ps-h2">Everything your collection needs to move forward</h2>
            </div>

            <div class="collection-grid">
                <div class="collection-card">
                    <div class="collection-icon">
                        <img src={{ asset('images/prod-dev.png') }} style="max-width: 24px; width:100%;" alt="production-development" />
                    </div>
                    <h3>Product Development</h3>
                    <p>From an idea to a production-ready product.</p>
                </div>
                <div class="collection-card">
                    <div class="collection-icon">
                        <img src={{ asset('images/pricing-icon.png') }}  style="max-width: 24px; width:100%;" alt="pricing" />
                    </div>
                    <h3>Pricing proposal</h3>
                    <p>Competitive &amp; transparent pricing tailored to your production needs.</p>
                </div>
                <div class="collection-card">
                    <div class="collection-icon">
                       <img src={{ asset('images/quality-a.png') }}  style="max-width: 24px; width:100%;" alt="quality-assurance" />
                    </div>
                    <h3>Quality Assurance</h3>
                    <p>Quality isn't inspected at the end, it is monitored throughout production.</p>
                </div>
                <div class="collection-card">
                    <div class="collection-icon">
                        <img src={{ asset('images/delievery.png') }}  style="max-width: 24px; width:100%;" alt="delivery-support" />
                    </div>
                    <h3>Delivery Support</h3>
                    <p>Helping you move from production to launch.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ COMPARISON TABLE ============ -->
    <section class="cmp-section">
        <div class="ps-container">
            <div class="cmp-heading-wrap">
                <h2 class="ps-h2">Traditional Manufacturing</h2>
                <span class="cmp-vs-badge">VS</span>
                <h2 class="ps-h2">Purl Studios</h2>
            </div>

            <div class="cmp-wrap">
                <table class="cmp-table">
                    <thead>
                        <tr>
                            <th>Features</th>
                            <th>Purl Studio</th>
                            <th>Traditional</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Supplier Management</td>
                            <td><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" /></svg></span></td>
                        </tr>
                        <tr>
                            <td>Single Point of Contact</td>
                            <td><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" /></svg></span></td>
                        </tr>
                        <tr>
                            <td>Production Scheduling &amp; Planning</td>
                            <td><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" /></svg></span></td>
                        </tr>
                        <tr>
                            <td>Live Production Tracking</td>
                            <td><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" /></svg></span></td>
                        </tr>
                        <tr>
                            <td>Transparent Pricing</td>
                            <td><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" /></svg></span></td>
                        </tr>
                        <tr>
                            <td>End to End Project Management</td>
                            <td><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" /></svg></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="cmp-cta">
                <a href="#contact" class="button button--solid">
                    <span class="button__flair"></span>
                    <span class="button__label">Start Your Project</span>
                    <span class="button__arrow">&#8599;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============ FAQ ============ -->
    <section class="faq" id="faq">
        <div class="ps-container">
            <div class="faq-head">
                <h2 class="ps-h2">Frequently Asked Questions</h2>
            </div>

            <div class="faq-list">
                <div class="faq-item open">
                    <button class="faq-q">What is your Minimum Order Quantity (MOQ)?
                        <svg viewBox="0 0 14 14"><path d="M2 5l5 5 5-5" /></svg>
                    </button>
                    <div class="faq-a">
                        <p>Purl Studios accepts orders starting from 50 units per style, with variations
                            depending on fabric type and complexity.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">Can I create my own clothes from scratch?
                        <svg viewBox="0 0 14 14"><path d="M2 5l5 5 5-5" /></svg>
                    </button>
                    <div class="faq-a">
                        <p>Yes — Purl Studios lets you design garments from a blank canvas, choosing your own
                            fabrics, trims, and constructions, or start from a template and customize from
                            there.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">What do I need to get started?
                        <svg viewBox="0 0 14 14"><path d="M2 5l5 5 5-5" /></svg>
                    </button>
                    <div class="faq-a">
                        <p>A rough idea of your product is enough. Our team will help translate sketches,
                            references, or existing samples into a production-ready tech pack.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">How much does it cost?
                        <svg viewBox="0 0 14 14"><path d="M2 5l5 5 5-5" /></svg>
                    </button>
                    <div class="faq-a">
                        <p>Creating an account and receiving quotes is free. You only pay once you confirm
                            and enter production with a supplier.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">What is the timeline for sampling and production?
                        <svg viewBox="0 0 14 14"><path d="M2 5l5 5 5-5" /></svg>
                    </button>
                    <div class="faq-a">
                        <p>Sampling typically takes 1-2 weeks and full production runs between 5-8 weeks
                            depending on order size and complexity.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ CONTACT SECTION ============ -->
    <section class="contact-section" id="contact">
        <div class="contact-bg">
            <video autoplay muted loop playsinline poster="{{ asset('images/vid-poster.jpg') }}">
                <source src="{{ asset('images/video-end.mp4') }}" type="video/mp4">
            </video>
        </div>
        <div class="ps-container">
            <div class="contact-inner">
                <div class="contact-title-row">
                    <img src={{ asset('images/purl-studios-final.png') }} alt="Purl Studios">
                    <span class="contact-badge">Contact</span>
                </div>

                {{-- Front-end only — wire action/route to your controller --}}
                <form class="contact-form" action="#" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email ID" required>
                    <textarea name="message" placeholder="Your Message" required></textarea>
                    <button type="submit" class="button button--solid">
                        <span class="button__flair"></span>
                        <span class="button__label">Send</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- ============ CTA ROW / TESTIMONIALS ============ -->
    @include('partials.cta-row')

    <!-- ============ FOOTER ============ -->
    @include('partials.footer')

    <!-- ============== js of landing page ============ -->
    @vite(['resources/js/purlstudios.js'])

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
</body>
</html>