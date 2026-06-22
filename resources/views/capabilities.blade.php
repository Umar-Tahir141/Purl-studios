<!-- =============== Css file include ============= -->
 @vite(['resources/css/capabilities.css'])

<!-- ============ NAVBAR ============ -->
 @include('partials.navbar')

 <!-- ============ PAGE HERO ============ -->
 <section class="cap-hero">
     <div class="ps-container">
         <div class="cap-hero-inner">
             <div class="cap-hero-text">
                 <p class="ps-eyebrow">Our Capabilities</p>
                 <h1>Purl Studios Combines Capabilities of 30+ Factories</h1>
             </div>
             <div class="cap-hero-illustration">
                 <!-- Factory network illustration (SVG inline) -->
                 <svg viewBox="0 0 420 320" fill="none" xmlns="http://www.w3.org/2000/svg"
                     style="width:100%;max-width:380px">
                     <!-- Central hub -->
                     <rect x="160" y="120" width="100" height="80" rx="12" fill="#550273" opacity=".1" stroke="#550273"
                         stroke-width="1.5" />
                     <text x="210" y="166" text-anchor="middle" font-family="Poppins,sans-serif" font-size="11"
                         font-weight="600" fill="#550273">Purl Studios</text>
                     <!-- Nodes -->
                     <circle cx="60" cy="70" r="28" fill="#f3edf8" stroke="#550273" stroke-width="1.5" />
                     <text x="60" y="75" text-anchor="middle" font-family="Inter,sans-serif" font-size="9"
                         fill="#550273">Factory</text>
                     <circle cx="350" cy="80" r="28" fill="#f3edf8" stroke="#550273" stroke-width="1.5" />
                     <text x="350" y="85" text-anchor="middle" font-family="Inter,sans-serif" font-size="9"
                         fill="#550273">Factory</text>
                     <circle cx="60" cy="240" r="28" fill="#f3edf8" stroke="#550273" stroke-width="1.5" />
                     <text x="60" y="245" text-anchor="middle" font-family="Inter,sans-serif" font-size="9"
                         fill="#550273">Factory</text>
                     <circle cx="350" cy="240" r="28" fill="#f3edf8" stroke="#550273" stroke-width="1.5" />
                     <text x="350" y="245" text-anchor="middle" font-family="Inter,sans-serif" font-size="9"
                         fill="#550273">Factory</text>
                     <circle cx="210" cy="40" r="22" fill="#E9E2B1" stroke="#550273" stroke-width="1.5" />
                     <text x="210" y="45" text-anchor="middle" font-family="Inter,sans-serif" font-size="9"
                         fill="#550273">QC</text>
                     <!-- Lines -->
                     <line x1="88" y1="85" x2="160" y2="140" stroke="#550273" stroke-width="1" stroke-dasharray="5,4"
                         opacity=".4" />
                     <line x1="322" y1="95" x2="260" y2="140" stroke="#550273" stroke-width="1" stroke-dasharray="5,4"
                         opacity=".4" />
                     <line x1="88" y1="225" x2="160" y2="185" stroke="#550273" stroke-width="1" stroke-dasharray="5,4"
                         opacity=".4" />
                     <line x1="322" y1="225" x2="260" y2="185" stroke="#550273" stroke-width="1" stroke-dasharray="5,4"
                         opacity=".4" />
                     <line x1="210" y1="62" x2="210" y2="120" stroke="#550273" stroke-width="1" stroke-dasharray="5,4"
                         opacity=".4" />
                     <!-- Labels -->
                     <text x="60" y="62" text-anchor="middle" font-family="Poppins,sans-serif" font-size="8"
                         font-weight="600" fill="#550273">Cut &amp; Sew</text>
                     <text x="350" y="72" text-anchor="middle" font-family="Poppins,sans-serif" font-size="8"
                         font-weight="600" fill="#550273">Outerwear</text>
                     <text x="60" y="232" text-anchor="middle" font-family="Poppins,sans-serif" font-size="8"
                         font-weight="600" fill="#550273">Denim</text>
                     <text x="350" y="232" text-anchor="middle" font-family="Poppins,sans-serif" font-size="8"
                         font-weight="600" fill="#550273">Activewear</text>
                     <!-- Pakitsan flag small badge -->
                     <rect x="182" y="272" width="56" height="32" rx="6" fill="#01411C" />
                     <text x="210" y="293" text-anchor="middle" font-family="Poppins,sans-serif" font-size="10"
                         font-weight="600" fill="white">🇵🇰 PK</text>
                 </svg>
             </div>
         </div>
     </div>
 </section>

 <!-- ============ TICKER ============ -->
 <div class="ticker-wrap">
     <div class="ticker-track">
         <span class="ti">Cut &amp; Sew</span><span class="ti">Woven Fabrics</span>
         <span class="ti">Jersey &amp; Fleece</span><span class="ti">Activewear</span>
         <span class="ti">Outerwear</span><span class="ti">Custom Embroidery</span>
         <span class="ti">Low MOQ</span><span class="ti">Screen Printing</span>
         <span class="ti">Tech Pack Support</span><span class="ti">Cut &amp; Sew</span>
         <span class="ti">Woven Fabrics</span><span class="ti">Jersey &amp; Fleece</span>
         <span class="ti">Activewear</span><span class="ti">Outerwear</span>
         <span class="ti">Custom Embroidery</span><span class="ti">Low MOQ</span>
         <span class="ti">Screen Printing</span><span class="ti">Tech Pack Support</span>
     </div>
 </div>

 <!-- ============ THREE PILLARS ============ -->
 <section class="pillars">
     <div class="ps-container" style="padding-top:60px">
         <div class="pillars-grid">
             <div class="pillar-card">
                 <div class="pillar-icon">
                     <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                         <path d="M18 3L33 10V26L18 33L3 26V10L18 3Z" stroke="#550273" stroke-width="1.8"
                             fill="rgba(85,2,115,.07)" />
                         <path d="M18 3V33M3 10L33 26M33 10L3 26" stroke="#550273" stroke-width="1.2" opacity=".4" />
                     </svg>
                 </div>
                 <h3>Access THE BEST Factories</h3>
                 <p>Each product is matched to the factory that can best produce it, ensuring peak quality and
                     craftsmanship for every garment.</p>
             </div>
             <div class="pillar-card">
                 <div class="pillar-icon">
                     <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                         <rect x="4" y="4" width="28" height="28" rx="6" stroke="#550273" stroke-width="1.8"
                             fill="rgba(85,2,115,.07)" />
                         <path d="M10 18H26M18 10V26" stroke="#550273" stroke-width="2" stroke-linecap="round" />
                     </svg>
                 </div>
                 <h3>Unlimited Capabilities</h3>
                 <p>Work with a network of manufacturers each focused on specific product types and capabilities, so no
                     brief is too complex.</p>
             </div>
             <div class="pillar-card">
                 <div class="pillar-icon">
                     <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                         <circle cx="18" cy="18" r="14" stroke="#550273" stroke-width="1.8" fill="rgba(85,2,115,.07)" />
                         <path d="M10 18A8 8 0 0118 10M26 18A8 8 0 0118 26" stroke="#550273" stroke-width="1.5"
                             stroke-linecap="round" opacity=".5" />
                         <circle cx="18" cy="18" r="4" fill="#550273" opacity=".3" />
                         <path d="M18 8V6M18 30V28M8 18H6M30 18H28" stroke="#550273" stroke-width="1.5"
                             stroke-linecap="round" opacity=".5" />
                     </svg>
                 </div>
                 <h3>No More Searching Factories</h3>
                 <p>Produce different products in different factories without having to manage a single new
                     relationship.</p>
             </div>
         </div>
     </div>
 </section>

 <!-- ============ PRODUCT GALLERY BAND ============ -->
 <section class="gallery-band">
     <div class="ps-container">
         <div class="gallery-band-head">
             <h2>Product Gallery</h2>
             <p>Browse examples of garments we've manufactured for our clients from around the globe.</p>
         </div>
     </div>
     <div style="padding: 0 40px;">
         <div class="gallery-row" id="galleryRow">
             <div class="gallery-item dummy-img">
                 <svg width="60" height="60" viewBox="0 0 60 60">
                     <rect width="60" height="60" fill="none" />
                     <path d="M15 45L30 15L45 45" stroke="#550273" stroke-width="2" fill="none" />
                 </svg>
             </div>
             <div class="gallery-item dummy-img">
                 <svg width="60" height="60" viewBox="0 0 60 60">
                     <circle cx="30" cy="30" r="18" stroke="#550273" stroke-width="2" fill="none" />
                 </svg>
             </div>
             <div class="gallery-item dummy-img">
                 <svg width="60" height="60" viewBox="0 0 60 60">
                     <rect x="12" y="12" width="36" height="36" rx="4" stroke="#550273" stroke-width="2" fill="none" />
                 </svg>
             </div>
             <div class="gallery-item dummy-img">
                 <svg width="60" height="60" viewBox="0 0 60 60">
                     <path d="M10 50L30 10L50 50" stroke="#550273" stroke-width="2" fill="none" />
                     <line x1="16" y1="38" x2="44" y2="38" stroke="#550273" stroke-width="2" />
                 </svg>
             </div>
             <div class="gallery-item dummy-img">
                 <svg width="60" height="60" viewBox="0 0 60 60">
                     <path d="M30 10C20 10 12 18 12 28C12 40 30 50 30 50C30 50 48 40 48 28C48 18 40 10 30 10Z"
                         stroke="#550273" stroke-width="2" fill="none" />
                 </svg>
             </div>
             <div class="gallery-item dummy-img">
                 <svg width="60" height="60" viewBox="0 0 60 60">
                     <rect x="8" y="20" width="44" height="28" rx="4" stroke="#550273" stroke-width="2" fill="none" />
                     <path d="M20 20V14H40V20" stroke="#550273" stroke-width="2" />
                 </svg>
             </div>
             <div class="gallery-item dummy-img">
                 <svg width="60" height="60" viewBox="0 0 60 60">
                     <polygon points="30,10 50,48 10,48" stroke="#550273" stroke-width="2" fill="none" />
                 </svg>
             </div>
         </div>
     </div>
     <!-- <div class="gallery-cta">
         <a href="#" class="button button-white">
             <span class="button__flair" style="background:white"></span>
             <span class="button__label" >Open Our Gallery</span>
         </a>
     </div> -->
 </section>

 <!-- ============ PAKISTAN COUNTRY SECTION ============ -->
 <section class="countries">
     <div class="ps-container">

         <!-- Pakistan — image LEFT, text RIGHT -->
         <div class="country-block">
             <!-- LEFT: Map -->
             <div class="pak-map-wrap">
                 <img src={{ asset('images/pakistan-map.webp') }} alt="Country">
             </div>

             <!-- RIGHT: Content -->
             <div class="country-content">
                 <h2>Pakistan</h2>
                 <p>Pakistan is renowned for its deep-rooted textile heritage, a thriving fabric industry, and the
                     highest concentration of garment factories in South Asia. Sialkot, Faisalabad, and Lahore are
                     global hubs for cut &amp; sew, denim, knitwear, and sporting goods — giving Purl Studios clients
                     access to world-class manufacturing at competitive prices.</p>

                 <div class="country-specs">
                     <div class="spec-row">
                         <div class="spec-label">Product Categories</div>
                         <div class="spec-value tags">
                             <span class="tag">Cut &amp; Sew</span>
                             <span class="tag">Denim</span>
                             <span class="tag">Knitwear</span>
                             <span class="tag">Activewear</span>
                             <span class="tag">Outerwear</span>
                             <span class="tag">Caps</span>
                         </div>
                     </div>
                     <div class="spec-row">
                         <div class="spec-label">MOQ</div>
                         <div class="spec-value">50 – 100 pcs per style</div>
                     </div>
                     <div class="spec-row">
                         <div class="spec-label">Production Costs</div>
                         <div class="spec-value">$$</div>
                     </div>
                     <div class="spec-row">
                         <div class="spec-label">Shipping (Air)</div>
                         <div class="spec-value">5 – 7 days</div>
                     </div>
                     <div class="spec-row">
                         <div class="spec-label">Lead Time</div>
                         <div class="spec-value">5 – 8 Weeks</div>
                     </div>
                     <div class="spec-row">
                         <div class="spec-label">Tier 1+ Factories</div>
                         <div class="spec-value">12</div>
                     </div>
                     <div class="spec-row">
                         <div class="spec-label">Tier 2 Factories</div>
                         <div class="spec-value">20+</div>
                     </div>
                 </div>

                 <a href="#" class="button">
                     <span class="button__flair"></span>
                     <span class="button__label">Visit Our Pakistan Factories →</span>
                 </a>
             </div>
         </div>

     </div>
 </section>

 <!-- ============ INDUSTRY LEADING ALTERNATING SECTIONS ============ -->
 <section class="industry">
     <div class="ps-container">
         <div class="industry-head">
             <p class="ps-eyebrow">What We Offer</p>
             <h2>Industry Leading One-Stop Solution for Custom Garments</h2>
         </div>

         <!-- 1. Image LEFT, text RIGHT -->
         <div class="industry-section">
             <div class="industry-image">
                 <div
                     style="width:100%;aspect-ratio:4/3;background:linear-gradient(135deg,#e8ddf0,#c9b8d9);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                     <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                         <rect x="8" y="20" width="64" height="44" rx="6" stroke="#550273" stroke-width="2"
                             opacity=".3" />
                         <path d="M20 36h40M20 46h28" stroke="#550273" stroke-width="2" stroke-linecap="round"
                             opacity=".3" />
                     </svg>
                 </div>
                 <div class="industry-image-badge">Product Categories</div>
             </div>
             <div class="industry-text">
                 <p class="ps-eyebrow">Full Range</p>
                 <h3>Product Categories</h3>
                 <p>With a large vetted network of factories, Purl Studios offers a wide range of custom apparel across
                     categories including <mark>Cut &amp; Sew, Denim, Knitwear, Activewear</mark>, Outerwear, Headwear,
                     and Embellishments. From basics to high-end fashion, we match your product to the right production
                     partner.</p>
                 <ul class="industry-list">
                     <li>Cut &amp; Sew — jerseys, fleece, woven garments</li>
                     <li>Denim — raw, washed, distressed finishes</li>
                     <li>Activewear — performance fabrics, moisture-wicking</li>
                     <li>Custom Caps — structured, unstructured, 5-panel</li>
                 </ul>
                 <a href="#" class="button"><span class="button__flair"></span><span class="button__label">Explore
                         Categories</span></a>
             </div>
         </div>

         <!-- 2. Text LEFT, image RIGHT -->
         <div class="industry-section">
             <div class="industry-text">
                 <p class="ps-eyebrow">Raw Materials</p>
                 <h3>Fabrics</h3>
                 <p>Access a <mark>comprehensive fabric library</mark> ranging from cotton jersey, twill, and canvas to
                     technical performance fabrics. Our custom sourcing in China and the world's largest fabric market,
                     Zhungze, gives your brand a competitive edge with quality and pricing.</p>
                 <ul class="industry-list">
                     <li>100% cotton, poly-cotton, recycled blends</li>
                     <li>Performance tech fabrics (DWR, 4-way stretch)</li>
                     <li>Woven & knit fabrics from certified mills</li>
                     <li>Sustainable & organic certified options</li>
                 </ul>
                 <a href="#" class="button"><span class="button__flair"></span><span class="button__label">View Fabric
                         Library</span></a>
             </div>
             <div class="industry-image">
                 <div
                     style="width:100%;aspect-ratio:4/3;background:linear-gradient(135deg,#d4c4e0,#e8ddf0);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                     <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                         <path d="M10 40 Q20 20 30 40 Q40 60 50 40 Q60 20 70 40" stroke="#550273" stroke-width="2.5"
                             fill="none" opacity=".35" stroke-linecap="round" />
                         <path d="M10 50 Q20 30 30 50 Q40 70 50 50 Q60 30 70 50" stroke="#550273" stroke-width="2"
                             fill="none" opacity=".2" stroke-linecap="round" />
                     </svg>
                 </div>
                 <div class="industry-image-badge">Fabrics</div>
             </div>
         </div>

         <!-- 3. Image LEFT, text RIGHT -->
         <div class="industry-section">
             <div class="industry-image">
                 <div
                     style="width:100%;aspect-ratio:4/3;background:linear-gradient(135deg,#c9b8d9,#ddd0ec);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                     <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                         <circle cx="40" cy="40" r="22" stroke="#550273" stroke-width="2" opacity=".3" />
                         <path d="M28 40 Q35 28 40 40 Q45 52 52 40" stroke="#550273" stroke-width="2" fill="none"
                             opacity=".4" stroke-linecap="round" />
                     </svg>
                 </div>
                 <div class="industry-image-badge">Dyeing & Washes</div>
             </div>
             <div class="industry-text">
                 <p class="ps-eyebrow">Finishing</p>
                 <h3>Dyeing &amp; Washes</h3>
                 <p>Any of the <mark>2000+ dyeing options</mark> available on the Pantone TCX range for your garment at
                     low MOQs with our guaranteed garment dyeing of fabric placed in Pakistan. We also offer different
                     garment washes applied by specialised washing facilities to match your specifications precisely.
                 </p>
                 <ul class="industry-list">
                     <li>Pantone TCX matched garment dyeing</li>
                     <li>Enzyme wash, stonewash, sandblast finishes</li>
                     <li>Acid wash, overdye, tie-dye effects</li>
                     <li>Ozone, laser, and bleach treatments</li>
                 </ul>
                 <a href="#" class="button"><span class="button__flair"></span><span class="button__label">View Wash
                         Options</span></a>
             </div>
         </div>

         <!-- 4. Text LEFT, image RIGHT -->
         <div class="industry-section">
             <div class="industry-text">
                 <p class="ps-eyebrow">Premium Finishing</p>
                 <h3>Custom Metal Trims &amp; Packaging</h3>
                 <p>Purl Studios partners with <mark>specialist trim &amp; packaging suppliers</mark> through our
                     production network in Pakistan. We supply fully customised packaging and trim solutions to give
                     your products a premium and distinctive finish that stands out on shelf.</p>
                 <ul class="industry-list">
                     <li>Custom metal hardware: buttons, rivets, buckles, zips</li>
                     <li>Woven & printed labels, hangtags, patches</li>
                     <li>Retail-ready polybags, boxes, tissue, and inserts</li>
                     <li>Bespoke packaging design support available</li>
                 </ul>
                 <a href="#" class="button"><span class="button__flair"></span><span class="button__label">Explore Trims
                         & Packaging</span></a>
             </div>
             <div class="industry-image">
                 <div
                     style="width:100%;aspect-ratio:4/3;background:linear-gradient(135deg,#e8ddf0,#c9b8d9);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                     <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                         <rect x="20" y="28" width="40" height="30" rx="4" stroke="#550273" stroke-width="2"
                             opacity=".3" />
                         <circle cx="40" cy="20" r="8" stroke="#550273" stroke-width="2" opacity=".3" />
                         <path d="M32 28V20M48 28V20" stroke="#550273" stroke-width="1.5" opacity=".2" />
                     </svg>
                 </div>
                 <div class="industry-image-badge">Trims</div>
             </div>
         </div>

         <!-- 5. Image LEFT, text RIGHT -->
         <div class="industry-section">
             <div class="industry-image">
                 <div
                     style="width:100%;aspect-ratio:4/3;background:linear-gradient(135deg,#d4c4e0,#e8ddf0);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                     <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                         <path d="M15 60 L25 40 L35 50 L45 30 L55 45 L65 25" stroke="#550273" stroke-width="2.5"
                             fill="none" opacity=".35" stroke-linecap="round" stroke-linejoin="round" />
                         <circle cx="25" cy="40" r="4" fill="#550273" opacity=".25" />
                         <circle cx="45" cy="30" r="4" fill="#550273" opacity=".25" />
                         <circle cx="65" cy="25" r="4" fill="#550273" opacity=".25" />
                     </svg>
                 </div>
                 <div class="industry-image-badge">Embellishments</div>
             </div>
             <div class="industry-text">
                 <p class="ps-eyebrow">Decoration</p>
                 <h3>Embellishments</h3>
                 <p>Purl Studios specialises in embroidery, printing, and <mark>decorative embellishments</mark> applied
                     at our partner facilities. We offer screen printing, sublimation, heat transfer, embroidery, and
                     direct-to-garment printing — all benchmarked to match the product category and desired finish
                     level.</p>
                 <ul class="industry-list">
                     <li>Flatbed & 3D embroidery, chenille patches</li>
                     <li>Screen print, discharge, plastisol, puff prints</li>
                     <li>Sublimation & heat transfer for all-over prints</li>
                     <li>Woven patches, rubber labels, silicone prints</li>
                 </ul>
                 <a href="#" class="button"><span class="button__flair"></span><span class="button__label">See
                         Embellishment Options</span></a>
             </div>
         </div>

     </div>
 </section>

 <!-- ============ PLATFORM CTA BAND ============ -->
 <section class="platform-cta-band">
     <div class="ps-container">
         <div class="platform-cta-inner">
             <div class="platform-cta-text">
                 <h2>One Platform.<br>Endless Possibilities.</h2>
                 <p>Manage every factory, fabric, trim, and production milestone from one seamless workspace — no
                     spreadsheets, no chasing emails.</p>
                 <!-- <a href="#" class="button button-white">
                     <span class="button__flair" style="background:white"></span>
                     <span class="button__label">Launch OS →</span>
                 </a> -->
             </div>
             <div class="platform-cta-image">
                 <div
                     style="width:100%;height:300px;background:linear-gradient(135deg,rgba(233,226,177,.15),rgba(255,255,255,.05));display:flex;align-items:center;justify-content:center;border-radius:12px;">
                     <svg width="200" height="160" viewBox="0 0 200 160" fill="none">
                         <rect x="10" y="10" width="180" height="140" rx="8" fill="rgba(255,255,255,.07)"
                             stroke="rgba(255,255,255,.2)" stroke-width="1" />
                         <rect x="20" y="22" width="60" height="8" rx="3" fill="rgba(233,226,177,.3)" />
                         <rect x="20" y="38" width="160" height="60" rx="4" fill="rgba(255,255,255,.05)"
                             stroke="rgba(255,255,255,.1)" stroke-width="1" />
                         <rect x="28" y="46" width="40" height="44" rx="3" fill="rgba(233,226,177,.15)" />
                         <rect x="76" y="46" width="96" height="6" rx="2" fill="rgba(255,255,255,.2)" />
                         <rect x="76" y="58" width="70" height="4" rx="2" fill="rgba(255,255,255,.1)" />
                         <rect x="76" y="70" width="80" height="4" rx="2" fill="rgba(255,255,255,.1)" />
                         <rect x="20" y="110" width="50" height="28" rx="4" fill="rgba(85,2,115,.4)"
                             stroke="rgba(233,226,177,.3)" stroke-width="1" />
                         <rect x="78" y="110" width="50" height="28" rx="4" fill="rgba(255,255,255,.08)" />
                         <rect x="136" y="110" width="44" height="28" rx="4" fill="rgba(255,255,255,.08)" />
                     </svg>
                 </div>
             </div>
         </div>
     </div>
 </section>



 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
 <script>
/* NAVBAR scroll hide/show */
(function() {
    const nav = document.getElementById('psNavbar');
    let lastY = window.scrollY;
    window.addEventListener('scroll', function() {
        const y = window.scrollY;
        if (y > 80) {
            nav.style.transform = y > lastY ?
                'translateX(-50%) translateY(-120%)' :
                'translateX(-50%) translateY(0)';
            nav.style.opacity = y > lastY ? '0' : '1';
        } else {
            nav.style.transform = 'translateX(-50%) translateY(0)';
            nav.style.opacity = '1';
        }
        nav.classList.toggle('scrolled', y > 30);
        lastY = y;
    }, {
        passive: true
    });
})();

/* GSAP button flair */
document.querySelectorAll(".button").forEach(button => {
    const flair = button.querySelector(".button__flair");
    if (!flair) return;
    button.addEventListener("mousemove", (e) => {
        const rect = button.getBoundingClientRect();
        gsap.set(flair, {
            x: e.clientX - rect.left,
            y: e.clientY - rect.top
        });
    });
    button.addEventListener("mouseenter", () => gsap.to(flair, {
        scale: 1,
        duration: 0.4,
        ease: "power2.out"
    }));
    button.addEventListener("mouseleave", () => gsap.to(flair, {
        scale: 0,
        duration: 0.4,
        ease: "power2.out"
    }));
});
 </script>


 <!-- ============= Cta rows ============ -->
 @include('partials.cta-row')

 <!-- ============ FOOTER ============ -->
 <!-- ========= Php partials footer =========== -->
 @include('partials.footer')



 <!-- ============== js of landing page ============ -->
 @vite(['resources/js/purlstudios.js'])