<!-- =============== Css file include ============= -->
 @vite(['resources/css/capabilities.css'])

<!-- ============ NAVBAR ============ -->
 @include('partials.navbar')

 <!-- ============ PAGE HERO ============ -->
 <section class="cap-hero">
     <div class="ps-container">
         <div class="cap-hero-inner">
             <div class="cap-hero-text">
                 <!-- <p class="ps-eyebrow">Our Capabilities</p> -->
                 <h1>Capabilities of 50+ factories</h1>
             </div>
             <div class="cap-hero-illustration">
                 <!-- Factory network illustration (SVG inline) -->
                 <svg viewBox="0 0 600 450" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%; max-width:550px; font-family:'Poppins', 'Inter', sans-serif;">
  <defs>
    <filter id="shadow" x="-10%" y="-10%" width="130%" height="130%">
      <feDropShadow dx="0" dy="4" stdDeviation="6" flood-color="#550273" flood-opacity="0.08" />
    </filter>
    
    <linearGradient id="hubGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#F6F0FA" />
      <stop offset="100%" stop-color="#EFE5F7" />
    </linearGradient>
  </defs>

  <g stroke="#550273" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="6,5" opacity="0.35">
    <line x1="130" y1="120" x2="230" y2="200" />
    <line x1="470" y1="120" x2="370" y2="200" />
    <line x1="130" y1="330" x2="230" y2="250" />
    <line x1="470" y1="330" x2="370" y2="250" />
    <line x1="300" y1="95" x2="300" y2="185" />
  </g>

  <g filter="url(#shadow)">
    <rect x="220" y="185" width="160" height="80" rx="16" fill="url(#hubGrad)" stroke="#550273" stroke-width="2" />
    <text x="300" y="231" text-anchor="middle" font-size="15" font-weight="700" fill="#550273" letter-spacing="0.5">Purl Studios</text>
  </g>

  <g filter="url(#shadow)">
    <circle cx="100" cy="100" r="38" fill="#FCF9FE" stroke="#550273" stroke-width="1.75" />
    <text x="100" y="96" text-anchor="middle" font-size="10" font-weight="600" fill="#550273">
      <tspan x="100" dy="0">Cut &amp; Sew</tspan>
      <tspan x="100" dy="14" font-weight="400" font-size="9.5" opacity="0.8">Factory</tspan>
    </text>
  </g>

  <g filter="url(#shadow)">
    <circle cx="500" cy="100" r="38" fill="#FCF9FE" stroke="#550273" stroke-width="1.75" />
    <text x="500" y="96" text-anchor="middle" font-size="10" font-weight="600" fill="#550273">
      <tspan x="500" dy="0">Outerwear</tspan>
      <tspan x="500" dy="14" font-weight="400" font-size="9.5" opacity="0.8">Factory</tspan>
    </text>
  </g>

  <g filter="url(#shadow)">
    <circle cx="100" cy="350" r="38" fill="#FCF9FE" stroke="#550273" stroke-width="1.75" />
    <text x="100" y="346" text-anchor="middle" font-size="10" font-weight="600" fill="#550273">
      <tspan x="100" dy="0">Denim</tspan>
      <tspan x="100" dy="14" font-weight="400" font-size="9.5" opacity="0.8">Factory</tspan>
    </text>
  </g>

  <g filter="url(#shadow)">
    <circle cx="500" cy="350" r="38" fill="#FCF9FE" stroke="#550273" stroke-width="1.75" />
    <text x="500" y="346" text-anchor="middle" font-size="10" font-weight="600" fill="#550273">
      <tspan x="500" dy="0">Activewear</tspan>
      <tspan x="500" dy="14" font-weight="400" font-size="9.5" opacity="0.8">Factory</tspan>
    </text>
  </g>

  <g filter="url(#shadow)">
    <circle cx="300" cy="65" r="30" fill="#FFFBE6" stroke="#550273" stroke-width="1.75" />
    <text x="300" y="70" text-anchor="middle" font-size="12" font-weight="700" fill="#550273" letter-spacing="0.5">QC</text>
  </g>

  <g filter="url(#shadow)">
    <rect x="255" y="385" width="90" height="36" rx="8" fill="#01411C" />
    <rect x="263" y="395" width="4" height="16" fill="#FFFFFF" rx="0.5"/>
    <circle cx="274" cy="403" r="5" fill="#FFFFFF"/>
    <circle cx="276" cy="401" r="5" fill="#01411C"/>
    <text x="312" y="408" text-anchor="middle" font-size="12" font-weight="700" fill="#FFFFFF" letter-spacing="0.5">PK</text>
  </g>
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
         <div class="industry-head">
             <h2>Industry Leading One-Stop Solution for Custom Garments</h2>
             <p>At PURL Studio, every product begins with an idea and ends with a garment crafted to the highest standards. We combine skilled craftsmanship, modern production techniques, and reliable manufacturing processes to help brands create apparel that reflects their vision.</p>
         </div>
         <div class="pillars-grid">
             <div class="pillar-card">
                 <div class="pillar-icon">
                     <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                         <path d="M18 3L33 10V26L18 33L3 26V10L18 3Z" stroke="#550273" stroke-width="1.8"
                             fill="rgba(85,2,115,.07)" />
                         <path d="M18 3V33M3 10L33 26M33 10L3 26" stroke="#550273" stroke-width="1.2" opacity=".4" />
                     </svg>
                 </div>
                 <h3>Dedicated Manufacturing Expertise</h3>
                 <p>Every project is handled by experienced production teams who understand the specific requirements of different garment categories, ensuring the right techniques, materials, and finishes are used from start to finish.</p>
             </div>
             <div class="pillar-card">
                 <div class="pillar-icon">
                     <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                         <rect x="4" y="4" width="28" height="28" rx="6" stroke="#550273" stroke-width="1.8"
                             fill="rgba(85,2,115,.07)" />
                         <path d="M10 18H26M18 10V26" stroke="#550273" stroke-width="2" stroke-linecap="round" />
                     </svg>
                 </div>
                 <h3>End-to-End Production Solutions</h3>
                 <p>From concept development and sampling to bulk production, branding, and packaging, PRUL Studio offers a complete manufacturing solution under one roof, making the process seamless and efficient.</p>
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
                 <h3>Flexible Production for Growing Brands</h3>
                 <p>Whether you're launching your first collection or expanding an established label, our production capabilities are designed to scale with your business. We support both low-volume and large-scale manufacturing while maintaining consistency, quality, and attention to detail.</p>
             </div>
         </div>
     </div>
 </section>

 <!-- ============ PRODUCT GALLERY BAND ============ -->
 <section class="gallery-band">
     <div class="ps-container">
         <div class="gallery-band-head">
             <h2>Product Gallery</h2>
             <p>Discover a selection of garments we've proudly manufactured for brands across fashion, sportswear, streetwear, and corporate apparel. Every piece represents our commitment to quality, precision, and craftsmanship.</p>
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
             <span class="button__label" >Explore Our Work</span>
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
             <h2>Our Manufacturing Capabilities</h2>
             <h4>Fabric Sourcing</h4>
             <p>The right fabric defines the quality of every garment. PURL Studio sources premium materials from trusted suppliers, offering a broad selection of cotton, fleece, French terry, jersey, rib, polyester blends, technical performance fabrics, and sustainable textile options.</p>
<p>For brands seeking something unique, we also support custom fabric sourcing and development based on specific product requirements.
</p>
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
                 <h3>Dyeing, Washing & Finishing</h3>
                 <p>From clean contemporary finishes to vintage-inspired treatments, we offer a variety of dyeing and garment finishing techniques that enhance both appearance and performance.</p>
                 <p>Our capabilities include:</p>
                 <ul class="industry-list">
                    <li>Reactive Dyeing</li>
                    <li>Pigment & Garment Dyeing</li>
                    <li>Enzyme Washing</li>
                    <li>Silicone Washing</li>
                    <li>Acid Wash</li>
                    <li>Stone Wash</li> 
                    <li>Softening Treatments</li>
                    <li>Custom Color Matching</li>
                 </ul>
                 <p>Every finish is carefully selected to complement the garment while maintaining durability and consistency throughout production.</p>
                 
             </div>
         </div>

         <!-- 2. Text LEFT, image RIGHT -->
         <div class="industry-section">
             <div class="industry-text">
                 <p class="ps-eyebrow">Raw Materials</p>
                 <h3>Custom Branding & Packaging</h3>
                 <p>Strong brands are built through thoughtful details.</p>
                 <p>PRUL Studio provides complete branding solutions including:</p>

                 <ul class="industry-list">
                    <li>Woven Labels</li>
                    <li>Printed Neck Labels</li>
                    <li>Hang Tags</li>
                    <li>Custom Packaging</li>
                    <li>Poly Bags</li>
                    <li>Size Stickers</li>
                    <li>Barcode Labels</li>
                    <li>Custom Accessories & Trims</li>
                 </ul>
                 <p>Every branding element is designed to create a premium customer experience from production to retail.</p>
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
                 <div class="industry-image-badge">Branding</div>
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
                 <h3>Dyeing &amp; Washes</h3>
                 <p>We offer a wide range of decoration techniques to help brands create products that stand out.
                 </p>
                 <p>Our embellishment capabilities include:</p>
                 <ul class="industry-list">
                    <li>Screen Printing</li>
                    <li>Puff Printing</li>
                    <li>High Density Printing</li>
                    <li>Heat Transfer</li>
                    <li>DTF Printing</li>
                    <li>Sublimation</li>
                    <li>Embroidery</li>
                    <li>Appliqué</li>
                    <li>Silicone Badges</li>
                    <li>Rubber Patches</li>
                    <li>Woven Patches</li>
                    <li>Reflective Printing</li>
                 </ul>
                <p>Whether your design is bold, minimal, or highly detailed, we help select the most suitable technique to achieve the desired finish.</p>
             </div>
         </div>

         <!-- 4. Text LEFT, image RIGHT -->
         <div class="industry-section">
             <div class="industry-text">
                 <h3>Complete Apparel Manufacturing Under One Roof</h3>
                 <p>PURL Studio simplifies the apparel production journey by managing every stage of manufacturing through a streamlined process.</p>
                 <p>Our services include:</p>
                 <ul class="industry-list">
                    <li>Product Development</li>
                    <li>Pattern Making</li>
                    <li>Tech Pack Support</li>
                    <li>Sampling</li>
                    <li>Material Sourcing</li>
                    <li>Bulk Manufacturing</li>
                    <li>Quality Control</li>
                    <li>Private Label Production</li>
                    <li>Packaging</li>
                    <li>Global Shipping Support</li>
                 </ul>
                <p>By bringing every step together, we help brands reduce production challenges, improve communication, and deliver products to market with confidence.</p>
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
                 <div class="industry-image-badge">Apparel</div>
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
                 <div class="industry-image-badge">Quality</div>
             </div>
             <div class="industry-text">
                 <h3>Quality is Our Standard</h3>
                 <p>Quality isn't inspected at the end—it's built into every stage of production.</p>
                 <p>
From sourcing premium materials to final quality inspections, every garment is carefully evaluated for construction, fit, durability, and finishing. Our commitment to precision ensures that every product leaving PURL Studio reflects the quality your customers expect.</p>
                 
                 <a href="#" class="button"><span class="button__flair"></span><span class="button__label">See
                         Quality Assurance</span></a>
             </div>
         </div>

     </div>
 </section>

 <!-- ============ PLATFORM CTA BAND ============ -->
 <section class="platform-cta-band">
     <div class="ps-container">
         <div class="platform-cta-inner">
             <div class="platform-cta-text">
                 <h2>Manufacturing with Responsibility</h2>
                 <p>At PURL Studio, we believe responsible manufacturing creates better products and stronger partnerships. We focus on efficient production practices, minimizing material waste, maintaining ethical working environments, and producing garments built for long-term use.</p>
                 <p>Our goal is simple: to help brands create apparel that is not only beautifully made but responsibly produced for the future.</p>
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
<script>
(function() {
    const row = document.getElementById('galleryRow');
    if (!row) return;

    // --- 1. Get measurements ---
    const firstItem = row.querySelector('.gallery-item');
    if (!firstItem) return;
    
    const itemStyle = getComputedStyle(firstItem);
    const itemWidth = firstItem.offsetWidth;
    const itemMarginRight = parseInt(itemStyle.marginRight) || 0;
    const itemMarginLeft = parseInt(itemStyle.marginLeft) || 0;
    const gap = parseInt(getComputedStyle(row).gap) || 24;
    const itemTotalWidth = itemWidth + itemMarginLeft + itemMarginRight + gap;
    
    const viewportWidth = window.innerWidth;
    
    // --- 2. Calculate how many clones we need ---
    // We need at least 2 full viewport widths worth of items for seamless loop
    const minItemsNeeded = Math.ceil((viewportWidth * 2) / itemTotalWidth);
    const originalItems = Array.from(row.children);
    const originalCount = originalItems.length;
    
    // Clone enough times to fill at least 2x viewport
    let cloneCount = 0;
    while (row.children.length < minItemsNeeded) {
        const source = originalItems[cloneCount % originalCount];
        row.appendChild(source.cloneNode(true));
        cloneCount++;
    }
    
    // --- 3. Set up CSS animation for smooth infinite scroll ---
    const totalSetWidth = itemTotalWidth * originalCount;
    
    // Inject keyframes dynamically
    const styleId = 'gallery-marquee-keyframes';
    let styleEl = document.getElementById(styleId);
    if (!styleEl) {
        styleEl = document.createElement('style');
        styleEl.id = styleId;
        document.head.appendChild(styleEl);
    }
    
    // Calculate duration based on speed (pixels per second)
    const speed = 60; // pixels per second — adjust for faster/slower
    const duration = totalSetWidth / speed;
    
    styleEl.textContent = `
        @keyframes galleryMarquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-${totalSetWidth}px); }
        }
        #galleryRow {
            animation: galleryMarquee ${duration}s linear infinite;
            will-change: transform;
        }
        #galleryRow:hover {
            animation-play-state: paused;
        }
    `;
    
    // --- 4. Handle resize (debounced) ---
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            location.reload(); // Simplest way to recalculate on resize
        }, 300);
    });
    
})();
</script>

 <!-- ============= Cta rows ============ -->
 @include('partials.cta-row')

 <!-- ============ FOOTER ============ -->
 <!-- ========= Php partials footer =========== -->
 @include('partials.footer')



 <!-- ============== js of landing page ============ -->
 @vite(['resources/js/purlstudios.js'])