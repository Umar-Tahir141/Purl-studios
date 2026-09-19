<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @include('partials.seo', [
        'metaTitle' => "Manufacturing Capabilities | Purl Studios",
        'metaDescription' => "Fabric sourcing, cut and sew, knitwear, denim, embroidery, printing, washing, finishing, branding and packaging — all through one coordinated manufacturing partner.",
        'metaImage' => 'images/capabilities-img1.png',
    ])
    @vite(['resources/css/purlstudios.css', 'resources/css/capabilities.css'])
</head>

<body>
<!-- =============== Css file include ============= -->
{{-- purlstudios.css holds the shared navbar/footer/testimonial/container/heading styles used site-wide --}}

<!-- ============ NAVBAR ============ -->
@include('partials.navbar')

<!-- ============ PAGE HERO ============ -->
<section class="hiw-hero">
    <div class="ps-container">
        <h1>
            Our Manufacturing<br>
            <span class="hiw-highlight-wrap">
                <span class="hiw-highlight">Capabilities</span>
                <img class="hiw-underline-img" src="{{ asset('images/Vector.png') }}" alt="">
            </span>
        </h1>
    </div>
</section>

<!-- ============ FABRIC SOURCING ============ -->
<section class="hiw-process">
    <div class="ps-container">

        <div class="hiw-row">
            <div class="hiw-text">
                <h2 class="ps-h2">Fabric Sourcing</h2>
                <p>The selection of fabric is fundamental to determining the overall quality of every garment. PURL Studio sources superior materials from trusted suppliers, offering a broad selection of cotton, fleece, French terry, jersey, rib, polyester blends, technical performance fabrics, and sustainable textile options. For brands seeking something unique, we also support custom fabric sourcing and development based on specific product requirements.</p>
                <a href="#contact" class="button button--solid">
                    <span class="button__flair"></span>
                    <span class="button__label">Start Your Project</span>
                    <span class="button__arrow">&#8599;</span>
                </a>
            </div>
            <div class="hiw-visual">
                <img src="{{ asset('images/capabilities-img1.png') }}" style="object-fit: cover" alt="Fabric sourcing — rolls of fabric and swatches">
            </div>
        </div>

        <!-- ============ FULL RANGE ============ -->
        <div class="hiw-row">
            <div class="hiw-text">
                <h2 class="ps-h2">Full Range</h2>
                <p>From concept to completion, we offer full-range capabilities across every stage of garment production. Our services span design and development, fabric sourcing, manufacturing, embellishment, washing and finishing, branding, and packaging — everything your collection needs to move forward.</p>
            </div>
            <div class="hiw-visual">
                <!-- TODO: swap for a dedicated "Full Range" image once available -->
                <img src="{{ asset('images/capabilities-vector.png') }}" alt="Full range of garment production capabilities">
            </div>
        </div>

        <!-- ============ DYEING, WASHING & FINISHING ============ -->
        <div class="hiw-row">
            <div class="hiw-text">
                <h2 class="ps-h2">Dyeing, Washing &amp; Finishing</h2>
                <p>We provide a range of dyeing and garment finishing processes that improve both appearance and performance, from simple modern finishes to treatments inspired by the past.</p>
                <blockquote class="hiw-quote">Whether your design is vibrant, clean, or elaborate, we help select the best fit of technique to achieve the desired finish.</blockquote>
            </div>
            <div class="hiw-visual">
                <img src="{{ asset('images/capabilities-img2.png') }}" alt="Dyeing, washing and finishing techniques">
            </div>
        </div>

        <!-- ============ CUSTOM BRANDING & PACKAGING ============ -->
        <div class="hiw-row">
            <div class="hiw-text">
                <h2 class="ps-h2">Custom Branding &amp; Packaging</h2>
                <p class="hiw-subline">Strong brands are built through thoughtful details.</p>
                <p>PURL Studio provides complete branding solutions including:</p>
                <ul class="hiw-checklist">
                    <li><span class="hiw-check">✓</span> Woven Labels</li>
                    <li><span class="hiw-check">✓</span> Printed Neck Labels</li>
                    <li><span class="hiw-check">✓</span> Hang Tags</li>
                    <li><span class="hiw-check">✓</span> Poly Bags</li>
                    <li><span class="hiw-check">✓</span> Size Stickers</li>
                    <li><span class="hiw-check">✓</span> Barcode Labels</li>
                    <li class="hiw-checklist-full"><span class="hiw-check">✓</span> Custom Accessories &amp; Trims</li>
                </ul>
            </div>
            <div class="hiw-visual">
                <img src="{{ asset('images/capabilities-img3.png') }}" style="object-fit: cover" alt="Custom branding and packaging flatlay">
            </div>
        </div>

        <!-- ============ BILLING ============ -->
        <div class="hiw-row">
            <div class="hiw-text">
                <h2 class="ps-h2">Billing</h2>
                <p>The invoice is placed in the Billing &rarr; Unpaid Invoices section once our team has issued the customer with the corresponding pricing for the product sample. The billing document is then opened by the client, who selects "Pay Now." The customer can securely pay with a credit or debit card via Stripe Checkout. Once payment is completed, the invoice status is updated to "Paid" and sample fabrication can start as soon as payment has been confirmed. The customer can request a quotation for the intended quantity after receiving and signing off on the sample.</p>
            </div>
            <div class="hiw-visual">
                <img src="{{ asset('images/capabilities-img4.png') }}" alt="Billing and invoice screen">
            </div>
        </div>

        <!-- ============ DELIVERY ============ -->
        <div class="hiw-row">
            <div class="hiw-text">
                <h2 class="ps-h2">Delivery</h2>
                <p>The purchase order is packed and ready for delivery after the entire production order has been finished and passed quality inspections.</p>
                <p><strong>The client will be notified</strong> that the status has changed to: <strong>you can follow the package</strong> until it arrives at their <strong>delivery location</strong> by checking the available shipping and <strong>tracking information</strong> once the purchase is dispatched.</p>
            </div>
            <div class="hiw-visual">
                <!-- TODO: swap for a dedicated "Delivery" image once available -->
                <img src="{{ asset('images/hiw-img6.png') }}" alt="Delivery and shipment tracking">
            </div>
        </div>

        <!-- ============ UPLOAD YOUR TECH PACK ============ -->
        <div class="hiw-row">
            <div class="hiw-text">
                <h2 class="ps-h2">Upload Your Tech Pack (PDF)</h2>
                <p>Have a ready-made clothing tech pack? Let our team handle it after you upload it here.</p>
                <p>Our product development team will go over every detail, including garment specs, construction notes, measurements and materials — whether it's a completely detailed garment tech pack or one that's still under development.</p>
                <p>A fundamental part of our approach to product development is a thorough tech pack review. Whether you're working on a single style or an entire collection, our team treats development as a collaborative process: we'll flag any gaps in construction details, confirm specifications with you directly, and make sure your file is production-ready before development starts.</p>
            </div>
            <div class="hiw-visual">
                <img src="{{ asset('images/capabilities-img5.png') }}" alt="Upload your tech pack screen">
            </div>
        </div>

    </div>
</section>

<!-- ============ ONGOING SUPPORT (dark band) ============ -->
<section class="hiw-support">
    <div class="ps-container">
        <div class="hiw-support-inner">
            <div class="hiw-support-text">
                <h2 class="ps-h2">Ongoing <span class="grad-text">Support</span></h2>
                <p>You can use 24/7 chat assistance at any point in the process, from initial concept to finished product. This lets clients discuss their order with the Purl Studios team at any stage. Chat support is available throughout — for questions and product-specific queries, from initial concept through delivery.</p>
                <a href="#contact" class="button">
                    <span class="button__flair"></span>
                    <span class="button__label button-label-white">Start Your Project</span>
                    <span class="button__arrow">&#8599;</span>
                </a>
            </div>
            <div class="hiw-support-visual">
                <img src="{{ asset('images/capabilities-img6.png') }}" alt="Ongoing chat support illustration">
            </div>
        </div>
    </div>
</section>

<!-- ============= Cta rows / testimonials ============ -->
@include('partials.cta-row')

<!-- ============ FOOTER ============ -->
@include('partials.footer')

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script>
/* NAVBAR scroll hide/show */
(function() {
    const nav = document.getElementById('psNavbar');
    if (!nav) return;
    let lastY = window.scrollY;
    window.addEventListener('scroll', function() {
        const y = window.scrollY;
        if (y > 80) {
            nav.style.transform = y > lastY ? 'translateX(-50%) translateY(-120%)' : 'translateX(-50%) translateY(0)';
            nav.style.opacity = y > lastY ? '0' : '1';
        } else {
            nav.style.transform = 'translateX(-50%) translateY(0)';
            nav.style.opacity = '1';
        }
        nav.classList.toggle('scrolled', y > 30);
        lastY = y;
    }, { passive: true });
})();

/* GSAP button flair */
document.querySelectorAll(".button").forEach(button => {
    const flair = button.querySelector(".button__flair");
    if (!flair) return;
    button.addEventListener("mousemove", (e) => {
        const rect = button.getBoundingClientRect();
        gsap.set(flair, { x: e.clientX - rect.left, y: e.clientY - rect.top });
    });
    button.addEventListener("mouseenter", () => gsap.to(flair, { scale: 1, duration: 0.4, ease: "power2.out" }));
    button.addEventListener("mouseleave", () => gsap.to(flair, { scale: 0, duration: 0.4, ease: "power2.out" }));
});
</script>




<!-- ============== js of landing page ============ -->
@vite(['resources/js/purlstudios.js'])
</body>
</html>
