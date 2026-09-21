<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script>if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }</script>
    <link
    href="https://db.onlinewebfonts.com/c/bf015bb4130c2f06c7a3060579578f0c?family=Neutral+Sans"
    rel="stylesheet">
    @vite(['resources/css/purlstudios.css', 'resources/css/how-it-works.css'])
    @php
        // HowTo describes a process as an ordered set of steps, which is
        // exactly what this page is. Each name/text pair matches a rendered
        // <h2> and its opening paragraph below.
        $processSchema = [
            '@context' => 'https://schema.org',
            '@type'    => 'HowTo',
            'name'     => 'How apparel manufacturing works with Purl Studios',
            'description' => 'The seven stages Purl Studios runs between a brand\'s first idea and a delivered production order.',
            'totalTime'   => 'P12W',
            'step' => [
                ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Our Strategy',
                 'text' => 'Build your product in the Tech Pack Builder - fabric sourcing, measurements, trims, assembly, finishing, labelling and packing - or choose Build From Scratch and upload a tech pack you already have.'],
                ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Price Quoting',
                 'text' => 'Request a quote on the product. Purl Studios issues a sampling invoice under Billing, payable by card through Stripe Checkout.'],
                ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Product Development and Sampling',
                 'text' => 'The sample goes into production once payment clears, and its status is tracked in real time until it is delivered to you for evaluation.'],
                ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Request Quote',
                 'text' => 'After approving the sample, request a production quote for your order quantity - the minimum is 50 pieces per style.'],
                ['@type' => 'HowToStep', 'position' => 5, 'name' => 'Billing',
                 'text' => 'Production invoices appear under Billing, Unpaid Invoices. Pay securely by credit or debit card via Stripe Checkout and the order moves into the Production tab.'],
                ['@type' => 'HowToStep', 'position' => 6, 'name' => 'Delivery',
                 'text' => 'Once the full run is finished and has passed quality inspection, the order is packed, dispatched, and tracked to your delivery address.'],
                ['@type' => 'HowToStep', 'position' => 7, 'name' => 'Upload Your Tech Pack',
                 'text' => 'Already have a tech pack? Upload the PDF and our product development team reviews specs, construction notes, measurements and materials before development begins.'],
            ],
        ];
    @endphp
    @include('partials.seo', [
        'metaTitle' => "How It Works - Tech Pack to Delivery | Purl Studios",
        'metaDescription' => "See how Purl Studios turns an idea into finished garments: share your vision, build a tech pack, approve samples, then production, quality control and delivery.",
        'metaImage' => 'images/purl-studios-manufacturing-process-overview.png',
        'metaSchema' => $processSchema,
    ])
</head>

<body>
    <!--=========== NAVBAR (shared) ===========-->
    @include('partials.navbar')

    <!-- ============ PAGE HEADER ============ -->
    <header class="hiw-header">
        <div class="ps-container">
            <h1 class="hiw-title">
                <span class="hiw-title-hl">
                    How
                    <img src="{{ asset('images/Vector.png') }}" class="hiw-underline" alt="">
                </span>
                it works
            </h1>

            <p class="hiw-intro">
                Purl Studios runs seven stages between a brand's first idea and a delivered
                production order: tech pack, sampling quote, physical sample, production
                quote, billing, manufacturing and delivery. Every stage happens inside one
                dashboard, so you approve the work and track it rather than chase separate
                suppliers for updates. Sampling invoices and production invoices are both
                paid by card through Stripe Checkout, and our minimum order is 50 pieces
                per style. See what we can make on
                <a href="{{ route('capabilities') }}">Capabilities</a>, indicative costs on
                <a href="{{ route('pricing') }}">Pricing</a>, or the short answers on
                <a href="{{ route('faqs') }}">FAQs</a>.
            </p>
        </div>
    </header>

    <!-- ============ HERO PROCESS DIAGRAM ============ -->
    <section class="hiw-diagram-wrap">
        <div class="ps-container">
            <div class="hiw-diagram">
                <img src="{{ asset('images/purl-studios-manufacturing-process-overview.png') }}" alt="Purl Studios process overview: Share Your Vision, Price Quoting, Product Development & Sampling, Request Quote, Billing, Delivery">
            </div>

            <div class="hiw-diagram-cta">
                <a href="{{ route('contact') }}" class="button button--solid">
                    <span class="button__flair"></span>
                    <span class="button__label">Start Your Project</span>
                    <span class="button__arrow">&#8599;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============ STEPS ============ -->
    <section class="hiw-steps" id="steps">
        <h2 class="sr-only">Our seven-stage manufacturing process</h2>
        <div class="ps-container">

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <h2>Our Strategy</h2>
                    <p>Using the Tech Pack Builder, an in-depth guide covering fabric sourcing, measurement, trims and accessories, assembly, finishing, labelling, and packing, you can create your product. Choose Build From Scratch to upload your own tech pack.</p>
                    <p>The product will show up in the Products tab after it has been created.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="{{ asset('images/pre-developed-fits-build-from-scratch-cards.png') }}" alt="Pre Developed Fits and Build from Scratch product creation cards">
                </div>
            </div>

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <h2>Price Quoting</h2>
                    <p>Put in a request quote for the product. The request goes through by Purl Studios.</p>
                    <p>A sampling invoice from Purl Studios can be perused under Billing (Unpaid Invoices). Use a credit or debit card to pay the invoice via Stripe Checkout.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="{{ asset('images/all-products-dashboard-preview.png') }}" alt="All Products dashboard preview">
                </div>
            </div>

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <h2>Product Development &amp; Sampling Production</h2>
                    <p>The sample is placed into production after payment, appears under the tab for sampling. From the initial phase of the procedure to the final product, you may monitor the sample status in real time.</p>
                    <p>After satisfactory completion, the sample is delivered to the client for standard evaluation.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="{{ asset('images/manufacturing-timeline-dashboard-preview.png') }}" alt="Manufacturing timeline dashboard preview">
                </div>
            </div>

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <h2>Request Quote</h2>
                    <p>When a user selects the request quotation button for his freshly generated product, we get his request and provide him with a quote for the sample product invoice.</p>
                    <p>After approving the sample, submit a Request for Production Quote for an order quantity, such as 50, which is our Minimum Order Quantity, or you can order 100 or 200 pieces.</p>
                    <p>A production invoice is issued by Purl Studios under Billing. Following payment, the order is moved to the Production tab, where you can keep track of its development at every turn.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="{{ asset('images/request-quote-product-cards-preview.png') }}" alt="Request Quote product cards preview">
                </div>
            </div>

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <h2>Billing</h2>
                    <p>The invoice is placed in the Billings &rarr; Unpaid Invoices section once the Faculty/Team has issued the customer with the corresponding pricing for the product sample. The billing document is subsequently opened by the client, who selects "<strong>Pay Now</strong>." The customer can securely pay with a credit or debit card at Stripe Checkout after accomplishing this procedure. The invoice status is updated to "Paid" and sample fabrication can start as soon as the payment has been completed successfully. The customer can request a quotation for the intended quantity after receiving and signing off on the sample.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="{{ asset('images/invoice-preview-dashboard.png') }}" alt="Invoice preview">
                </div>
            </div>

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <h2>Delivery</h2>
                    <p>The purchase order is packed and ready for delivery after the entire production order has been finished and passed quality inspections.</p>
                    <p>The client will be notified that the status has changed to: <strong>you can follow the package</strong> until it arrives at their delivery location by inspecting the available <strong>shipping and tracking information</strong> after the purchase is dispatched.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="{{ asset('images/quality-verification-packing-shipping-delivery.png') }}" alt="Quality verification, packing, shipping, delivery flow">
                </div>
            </div>

            <div class="hiw-step">
                <div class="hiw-step-content">
                    <h2>Upload Your Tech Pack (PDF)</h2>
                    <p>Have a ready-made clothing tech pack? Let our team handle it after you upload it here.</p>
                    <p>Our product development team will go over every detail, including garment specs, clothing specifications, construction notes, measurements, and materials, whether it's a completely detailed garment tech pack or a fashion tech pack that's still under development.</p>
                    <p>A fundamental component of our approach to both garment product development and apparel product development is our tech pack evaluation process. Our team approaches clothing product development as a collaborative process, whether you're working on a single style or an entire collection. We'll identify any gaps in garment construction details, verify product specifications with you directly, and ensure your file is production-ready before development starts.</p>
                </div>
                <div class="hiw-step-visual">
                    <img src="{{ asset('images/new-product-creation-preview.png') }}" alt="New Product creation preview">
                </div>
            </div>

        </div>
    </section>

    <!-- ============ ONGOING SUPPORT (dark) ============ -->
    <section class="hiw-support">
        <div class="ps-container">
            <div class="hiw-support-grid">
                <div class="hiw-support-content">
                    <h2>Ongoing <span class="grad-text">Support</span></h2>
                    <p>You can still use 24/7 chat assistance at any stage of the process, from the initial concept to the finished product. This includes discussions on the product in chat. This enables clients to discuss their order with the Purl Studios staff at any point throughout the procedure. Chat support is available at every step. For questions and product-specific queries, from the initial concept through delivery.</p>
                    <a href="{{ route('contact') }}" class="button button--solid">
                        <span class="button__flair"></span>
                        <span class="button__label">Start Your Project</span>
                        <span class="button__arrow">&#8599;</span>
                    </a>
                </div>
                <div class="hiw-support-visual">
                    <img src="{{ asset('images/ongoing-support-illustration.png') }}" alt="Ongoing support illustration">
                </div>
            </div>
        </div>
    </section>

    <!-- ============ CTA ROW / TESTIMONIALS (shared) ============ -->
    @include('partials.cta-row')

    <!-- ============ FOOTER (shared) ============ -->
    @include('partials.footer')

    @vite(['resources/js/purlstudios.js'])

    <script>
    /* Reveal each step on scroll */
    document.addEventListener('DOMContentLoaded', function () {
        const steps = document.querySelectorAll('.hiw-step');
        if ('IntersectionObserver' in window && steps.length) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.18 });
            steps.forEach(step => io.observe(step));
        } else {
            steps.forEach(step => step.classList.add('in-view'));
        }
    });
    </script>
</body>
</html>