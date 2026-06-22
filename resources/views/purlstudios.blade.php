<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Purl Studios — Custom Garment Manufacturing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
     @vite(['resources/css/purlstudios.css'])
</head>

<body>

    <!-- ============ NAVBAR ============ -->
     @include('partials.navbar')

    
    <!-- ============ HERO ============ -->
    <section class="hero" id="hero">
        <div class="hero-video-wrap">
            <video autoplay muted loop playsinline poster="{{ asset('images/vid-poster.jpg') }}">
                <source src="{{ asset('images/hero-video-main.mp4') }}" type="video/mp4">
            </video>
        </div>
        <div class="hero-overlay"></div>

        <div class="hero-inner">
            <h1>Focus on Building the Fashion <br>Brand You Believe In.</h1>
            <p>Behind every successful brand is a reliable production process. We'll handle the suppliers, sampling,
                production coordination, and manufacturing complexity. You stay focused on creating products, growing
                your community, and building a brand that lasts.</p>

            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-val">50-100</div>
                    <div class="hero-stat-label">MOQ's</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-val">5-8 Weeks</div>
                    <div class="hero-stat-label">Lead Time</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-val">30+</div>
                    <div class="hero-stat-label">Vetted Factories</div>
                </div>
            </div>
        </div>

        <div class="hero-expand d-none">
            <svg viewBox="0 0 24 24">
                <path d="M9 3H3v6M15 3h6v6M9 21H3v-6M15 21h6v-6" />
            </svg>
        </div>
    </section>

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

    <!-- ============ CAPABILITIES ============ -->
    <section class="capabilities" id="capabilities">
        <div class="ps-container">
            <div class="capabilities-head">
                <h2 class="ps-h2">More Than Manufacturing—A Full Customization Experience</h2>
                <p class="ps-lead">Whether you need a limited batch or bulk production, Purl Studios provides flexible
                    manufacturing solutions with complete design customization, ensuring every garment is crafted to
                    match your vision.</p>
            </div>

            <div class="capabilities-grid">
                <div class="capability-card">
                    <img src={{ asset('images/cutandsewing.webp') }} alt="Cut & Sew">
                    <div class="capability-card-body">
                        <h3>Precision Cut & Sew Production</h3>
                        <p>Our cut-and-sew process allows complete design flexibility, enabling you to create unique
                            apparel with custom fits, fabrics, colors, and finishing details that reflect your brand
                            identity.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/durableoutwear.webp') }} alt="Outerwear">
                    <div class="capability-card-body">
                        <h3>Durable Outerwear Solutions</h3>
                        <p>Designed to withstand daily wear while maintaining a premium look, our outerwear collection
                            offers versatile customization options for brands seeking quality and distinction.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/highperformance.jpg') }} alt="Activewear">
                    <div class="capability-card-body">
                        <h3>High-Performance Apparel</h3>
                        <p>Manufactured using advanced performance fabrics, our activewear delivers the perfect balance
                            of mobility, durability, and style for athletes and fitness enthusiasts alike.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/customcaps.avif') }} alt="Caps">
                    <div class="capability-card-body">
                        <h3>Custom Caps Manufacturing</h3>
                        <p>Create unique headwear tailored to your brand with a variety of styles, fabrics, colors,
                            embroidery, and branding options designed to make a lasting impression.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/premiumdenim.jpg') }} alt="Denim">
                    <div class="capability-card-body">
                        <h3>Premium Denim Solutions</h3>
                        <p>From raw and rigid denim to vintage-inspired faded and distressed finishes, we offer complete
                            customization for every aspect of your denim collection.</p>
                    </div>
                </div>
            </div>

            <div class="capabilities-cta">
                <a href="#" class="button button-dark">
                    <span class="button__flair"></span>
                    <span class="button__label">Explore Everything We Can Do</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============ SWATCH STRIP ============ -->
    <section class="swatch-strip">
        <div class="swatch-track">
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/dummy-image.png') }} alt="Garment swatch"></div>
        </div>
    </section>

    <!-- ============ BRANDS ============ -->
    <section class="brands">
        <div class="brands-row">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
            <img src={{ asset('images/dummy-image.png') }} alt="Brand logo">
        </div>
        <p class="brands-caption">Trusted by <strong>400+ Brands</strong></p>
    </section>

    <!-- ============ SOURCING BAND ============ -->
    <section class="sourcing-band" id="sourcing">
        <div class="ps-container">
            <h2>Bring Your Garment Ideas <br>to Life with Purl Studios</h2>
            <a href="/login" class="button">
                <span class="button__flair"></span>
                <span class="button__label">Purl Studios</span>
            </a>

            <div class="sourcing-grid">
                <div class="sourcing-card">
                    <svg preserveAspectRatio="xMidYMid meet" data-bbox="-0.014 -0.003 438.67 256.457"
                        viewBox="-0.014 -0.003 438.67 256.457" xmlns="http://www.w3.org/2000/svg" data-type="color"
                        role="presentation" aria-hidden="true" aria-label="">
                        <g>
                            <path
                                d="M203.78.49C265.81-3.8 334.62 20 375.19 67.74L338.66 96.4c-29.79-22.91-63.27-43.48-101.9-46.33-97.36-7.18-173.18 56.05-186.87 151.61-2.38 16.58 2.61 40.46-23.22 41.93-31.57 1.79-27.6-31.56-24.91-52.87C14.68 88.4 100.82 7.61 203.78.49"
                                fill="#ffffff" data-color="1"></path>
                            <path
                                d="M378.94 72.45c3.66-.62 5.26 2.44 7.34 4.69 19.92 21.67 38.47 60.07 45.28 88.57 3.37 14.13 8.65 42.42 6.66 56.22-4.22 29.24-45.63 29.74-49.86-1.87-.81-6.05.64-12.59-.19-18.4-4.82-33.69-16.13-62.52-36.77-89.59l27.54-39.63Z"
                                fill="#ffffff" data-color="1"></path>
                            <path
                                d="M369.59 78.02 238.61 247.25c-26.24 25.7-62.54-7.62-40.05-36.34zM216.66 219.57c-10.91 2.96-7.96 20.78 3.01 19.79 13.87-1.25 9.38-23.15-3.01-19.79"
                                fill="#ffffff" data-color="1"></path>
                        </g>
                    </svg>
                    <h3>Faster Production</h3>
                    <p>We instantly direct open factory capacity to our network, so you get more production faster and
                        avoid long wait times.</p>
                </div>
                <div class="sourcing-card">
                    <svg preserveAspectRatio="xMidYMid meet" data-bbox="-0.001 -0.002 485.918 388.759"
                        viewBox="-0.001 -0.002 485.918 388.759" xmlns="http://www.w3.org/2000/svg" data-type="color"
                        role="presentation" aria-hidden="true" aria-label="">
                        <g>
                            <path
                                d="M192.62 108.43V48.82c0-12.74 20.73-25.23 30.83-29.75 56.52-25.32 172.81-25.32 229.54-.65 12.82 5.57 28.58 14.64 31.94 29.3 1.99 95.76.25 191.88.87 287.78-1.91 27.38-39.57 38.91-61.91 44.28-35.4 8.5-72.24 9.9-108.48 8.14-32.82-1.59-66.23-6.46-96.31-20.07-67.59 40.94-155.34 19.86-197.18-46.7-31.61-50.29-28.72-115.27 6.64-162.77 37.76-50.73 103.97-70.32 164.06-49.94Zm122.99-89.05c-26.66 1.24-73.17 7.57-95.32 22.59-9.27 6.29-13 11.64-2.86 19.83 22 17.76 78.52 24.11 106.46 25.13 34.36 1.25 107.6-3.15 135.38-24.21 10.36-7.85 9.46-13.15-.92-20.35-31.92-22.12-104.64-24.77-142.74-22.99m151.27 61.04c-4.44 2.16-8.7 4.64-13.24 6.63-56.8 24.96-172.75 25.09-229.54 0-4.22-1.86-8.38-4.12-12.27-6.61-.6.4-.67.63-.8 1.29-2.96 14.87 8.71 21 20.24 26.17 51.26 22.99 156.92 22.39 209.24 2.5 7.06-2.68 19.95-8.65 24.42-14.67.36-.49 1.95-3.07 1.95-3.26zM132.56 119.7c-74.7 5.46-126.81 79.58-110.82 152.13 19.93 90.45 129.83 129.16 201.81 69.81 95.15-78.46 32.96-230.99-90.99-221.94m334.32 1.76c-6.54 3.22-13 6.56-19.86 9.13-45.53 17.08-111.52 18.85-159.53 12.93-18.02-2.22-35.91-6.16-53.18-11.64 9.39 7.66 17.57 16.53 25.23 25.9 43.32 9.08 90.1 10.81 133.95 4.62 18.5-2.61 55.18-10.14 68.83-23.03 1.1-1.04 4.55-5.35 4.55-6.52v-11.4Zm0 41.04c-4.17 1.17-8.08 3.98-12.14 5.77-44.65 19.67-111.36 21.66-159.51 17.03-1.65-.16-20.54-3.31-20.53-2.27l7.26 19.77c36.17 4.98 73.36 5.51 109.59.65 18.63-2.5 61.89-10.84 73.38-26.29.36-.49 1.95-3.07 1.95-3.26zm0 40.39c-3.11 1.06-5.74 3.27-8.67 4.68-38.99 18.73-101.26 22.55-144.09 20.07-9.01-.52-18.07-1.81-27.04-2.6l1.3 19.54c42.53 4.49 86.44 4.67 128.35-4.88 13.07-2.98 38.05-10 46.91-20.19.83-.95 3.24-4.22 3.24-5.22zm0 41.05c-44.81 23.33-97.19 25.4-146.93 24.79l-33.52-2.64-2.98 18.28c37.14 5.36 76.72 5.55 113.95-.15 18.03-2.76 44.46-8.42 59.66-18.52 2.36-1.56 9.83-7.66 9.83-10.37v-11.4Zm0 41.04c-4.35 1.26-8.35 4.14-12.59 5.98-39.55 17.18-91.05 19.93-133.67 18.13-5.86-.25-11.73-.12-17.58-.66l-27.91-3.28c-.98 4.09-8.5 13.47-8.92 16.64-.19 1.46.22.77.98.97 7.01 1.78 16.88 2.97 24.19 3.84 44.31 5.26 122.25 4.07 161.81-17.82 3.05-1.69 13.67-8.92 13.67-12.39v-11.4h.02Zm0 40.39-16.95 8.13c-46.14 18.57-114.75 20.09-163.75 13.93-11.44-1.44-22.8-3.76-34-6.39l-14.62 13.95c17.93 6.84 37.26 10.54 56.36 12.7 42.88 4.87 123.06 3.36 160.78-19.01 2.6-1.54 12.18-8.37 12.18-11.27v-12.05Z"
                                fill="#ffffff" data-color="1"></path>
                            <path
                                d="m68.85 237.42 2.58-12.77.98-.65c2.17.32 9.14 1.1 10.47-.24.61-.62 3.45-12.14 4.37-14.52 14.57-37.62 61.25-52.29 96.29-34.02l.51 1.15-3.8 17.41c-7.27-3.82-12.84-7.68-21.26-9.03-26.82-4.3-51.26 12.76-54.95 39.65h69.05l-2.61 13.03h-68.4v13.68h65.8l-3.58 13.68h-59.61c2.66 35.74 47.1 52.32 74.27 30.94l1.3.66v18.89c-3.07 2.3-7.46 3.55-11.19 4.45-16.4 3.96-37.68 2.26-52.67-5.73-18.3-9.76-28.92-29.13-31.91-49.2H68.86l2.61-13.68h10.42v-13.68H68.86v-.02Z"
                                fill="#ffffff" data-color="1"></path>
                        </g>
                    </svg>
                    <h3>Better Pricing</h3>
                    <p>Quotes are benchmarked against 1,000+ similar orders and multiple supplier bids, so you know
                        you're getting fair market pricing.</p>
                </div>
                <div class="sourcing-card">
                    <svg preserveAspectRatio="xMidYMid meet" data-bbox="6.812 7.5 269.727 268.668"
                        viewBox="6.812 7.5 269.727 268.668" xmlns="http://www.w3.org/2000/svg" data-type="color"
                        role="presentation" aria-hidden="true" aria-label="">
                        <g>
                            <path
                                d="m177.8 203.9-2.4 31.3h20.4c.5 0 4.2 2.5 4.8 3.2 1.1 1.5 1.1 2.6 1.3 4.4.5 5.3.8 25.1-.2 29.5s-3.1 3.9-5.8 3.8l-111.1-.4c-1.9-.7-2.8-2.1-3.1-4.1-.9-5.4-.7-24 0-29.6s3.5-6.8 6-6.8h19.6c-.1-6.5-7.6-27.2 5.9-23.1 4.9 1.5 2.7 17.8 5.8 21.5h45.3l2.4-29.7H37.9C21 203.9 9 186 7.8 170.6c-3.1-41.9 2.3-87.6 0-129.8C8.3 23.9 20 9.7 37 7.5h207.7c19.7 1.9 29.7 15.9 30.9 34.9 2.7 43.7-1.3 91.4-1.1 135.3-1.6 12.4-16.6 26.3-29 26.3h-67.7ZM19.1 37.5v115.4l1.2 1.2h242.9l1.2-1.2V37.5c0-9.8-13.1-20.2-22.9-19.6h-198c-11.6-.4-22.8 7.9-24.4 19.6m1.3 127.2c-3.1 1-.6 12 .5 14.5 2.9 7.2 10.9 12.8 18.6 13.4h205.2c13.1-2 21.3-13.7 19.5-26.8l-.6-1-243.2-.2Zm72.8 81.6-1.2 1.2v16.8l1.2 1.2h97l1.2-1.2v-16.8l-1.2-1.2z"
                                fill="#ffffff" data-color="1"></path>
                            <path d="M124.5 174.2H159c2.7 2.5 2.7 6.3 0 8.8h-34.5c-2.7-2.5-2.7-6.3 0-8.8" fill="#ffffff"
                                data-color="1"></path>
                        </g>
                    </svg>
                    <h3>Everything In One Place</h3>
                    <p>Access a huge range of manufacturing capabilities through one platform, from cut &amp; sew basics
                        to denim, outerwear, caps, and more.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ PLATFORM ============ -->
    <section class="platform" id="platform">
        <div class="ps-container">
            <h2 class="ps-h2">From Design to Delivery — <br> Managed in One Place</h2>
            <p class="ps-lead">Experience a smarter way to manufacture apparel. From custom designs to large-scale
                production, Purl Studios provides the expertise, resources, and flexibility needed to turn concepts into
                high-quality garments.</p>
            <a href="#" class="button button-dark">
                <span class="button__flair"></span>
                <span class="button__label">Purl Studios</span>
            </a>

            <div class="platform-grid">
                <div class="platform-col">
                    <div class="platform-feature">
                        <h4>Unlimited Customization, Endless Possibilities</h4>
                        <p>From unique concepts to ready-to-customize options, Purl Studios gives you complete creative
                            control over every detail of your garment.</p>
                    </div>
                    <div class="platform-feature">
                        <h4>Stay Connected Throughout Production</h4>
                        <p>From initial concepts to final approvals, Purl Studios keeps every conversation, update, and
                            design change connected to your custom garments.</p>
                    </div>
                </div>

                <div class="platform-mockup">
                    <img src={{ asset('images/dummy-image.png') }} alt="Purl Studios platform preview">
                </div>

                <div class="platform-col">
                    <div class="platform-feature">
                        <h4>Smart Pricing at Your Fingertips</h4>
                        <p>Generate instant garment quotes with pricing comparisons based on designs, quantities,
                            materials, and production options—all in one seamless experience.</p>
                    </div>
                    <div class="platform-feature">
                        <h4>Real-Time Production Estimates</h4>
                        <p>Plan your garment production with confidence using instant pricing insights that help you
                            understand costs before placing your order.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ STEPS ============ -->
    <section class="steps" id="how-it-works">
        <div class="ps-container">
            <h2 class="ps-h2">From Idea to Finished Garment in 4 Easy Steps</h2>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-num">1.</div>
                    <h3>PROJECT ASSESSMENT</h3>
                    <p>Review your garment requirements with our team and get insights into production options, costs,
                        and expected timelines.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">2.</div>
                    <h3>CUSTOM TECH PACK CREATION</h3>
                    <p>Develop complete garment specifications with flexibility to customize every detail according to
                        your brand’s requirements.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">3.</div>
                    <h3>PRICING & ORDER CONFIRMATION</h3>
                    <p>Review your garment costs, finalize production details, and prepare your order for manufacturing.
                    </p>
                </div>
                <div class="step-card">
                    <div class="step-num">4.</div>
                    <h3>CREATE & DELIVER</h3>
                    <p>Follow your garment's journey from production to final delivery while ensuring every detail meets
                        your expectations.</p>
                </div>
            </div>

            <a href="#" class="button button-dark">
                <span class="button__flair"></span>
                <span class="button__label">How It Works</span>
            </a>
        </div>
    </section>

    <!-- ============ SAMPLING ============ -->
    <section class="sampling">
        <div class="ps-container sampling-text">
            <h2 class="ps-h2">Precision From First Sample to Final Product.</h2>
            <p class="ps-lead">Our quality management process ensures every garment meets your specifications and
                quality expectations. Review production updates, inspection details, and final checks before your order
                is shipped.</p>
            <ul class="sampling-list">
                <li>Complete quality tracking with documented checks, approvals, and production records</li>
                <li>Standardized manufacturing processes across our trusted production partners</li>
                <li>Reliable supplier network with ongoing quality and performance evaluation</li>
            </ul>
        </div>
        <div class="ps-container sampling-images">
            <img src={{ asset('images/dummy-image.png') }} alt="Sampling review">
            <img src={{ asset('images/dummy-image.png') }} alt="Sampling review">
            <img src={{ asset('images/dummy-image.png') }} alt="Sampling review">
            <img src={{ asset('images/dummy-image.png') }} alt="Sampling review">
        </div>
    </section>

    <!-- ============= Youtube video ============== -->
    <section class="youtube-video">
        <div class="ps-container">
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/v=YD9QLw5vBZQ" title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </section>

    <!-- ============ FACTORY NETWORK BAND ============ -->
    <section class="factory-band" id="factories">
        <div class="ps-container">
            <div class="factory-grid">
                <!-- Left: Text Content -->
                <div class="factory-content">
                    <h2 class="factory-title">Purl Studios<br>Network</h2>
                    <p class="factory-sub">With Purl Studios, you gain access to a network of skilled garment
                        manufacturers specializing in custom apparel production. Our production capabilities support a
                        wide range of designs, fabrics, and order requirements, giving you complete creative freedom and
                        a reliable manufacturing experience.</p>
                    <a href="#" class="button factory-btn">
                        <span class="button__flair"></span>
                        <span class="button__label">Discover Our Factory Network</span>
                    </a>
                </div>

                <!-- Right: Illustration -->
                <div class="factory-illustration">
                    <img src="{{ asset('images/dummy-image.png') }}" alt="Factory Network Illustration">
                </div>
            </div>
        </div>

        <!-- Bottom: Image Carousel -->
        <div class="factory-images-wrap">
            <div class="factory-images">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
            </div>
        </div>
    </section>

    <!-- ============ PRESS ============ -->
    <section class="press">
        <div class="ps-container">
            <h3>As Mentioned In</h3>
            <div class="press-logos">
                <img src={{ asset('images/dummy-image.png') }} alt="Forbes">
                <img src={{ asset('images/dummy-image.png') }} alt="Vogue">
                <img src={{ asset('images/dummy-image.png') }} alt="Faces">
                <img src={{ asset('images/dummy-image.png') }} alt="Press logo">
            </div>
        </div>
    </section>

    <!-- ============ TESTIMONIALS ============ -->
    <section class="testimonials" id="testimonials">
        <div class="ps-container">
            <h2 class="ps-h2">Testimonials</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <img src={{ asset('images/dummy-image.png') }} alt="Basketcase Gallery">
                    <div class="testimonial-play"><svg viewBox="0 0 12 12">
                            <path d="M2 1l9 5-9 5z" />
                        </svg></div>
                    <div class="testimonial-overlay"><span>Basketcase Gallery</span></div>
                </div>
                <div class="testimonial-card">
                    <img src={{ asset('images/dummy-image.png') }} alt="Jet Set">
                    <div class="testimonial-play"><svg viewBox="0 0 12 12">
                            <path d="M2 1l9 5-9 5z" />
                        </svg></div>
                    <div class="testimonial-overlay"><span>Jet Set</span></div>
                </div>
                <div class="testimonial-card">
                    <img src={{ asset('images/dummy-image.png') }} alt="Araris">
                    <div class="testimonial-play"><svg viewBox="0 0 12 12">
                            <path d="M2 1l9 5-9 5z" />
                        </svg></div>
                    <div class="testimonial-overlay"><span>Araris</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FAQ ============ -->
    <section class="faq" id="faq">
        <div class="ps-container">
            <div class="faq-head">
                <h2 class="ps-h2">Frequently Asked Questions</h2>
                <!-- <div class="faq-search">
                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M21 21l-4-4" />
                    </svg>
                    <input type="text" placeholder="Search our Best Practices">
                </div> -->
            </div>

            <div class="faq-list">
                <div class="faq-item open">
                    <button class="faq-q">What is your Minimum Order Quantity (MOQ)?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>Purl Studios accepts orders starting from 50 units per style, with variations depending on
                            fabric type and complexity.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">Can I create my own clothes from scratch?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>Yes — Purl Studios lets you design garments from a blank canvas, choosing your own
                            fabrics, trims, and constructions, or start from a template and customize from there.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">What do I need to get started?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>A rough idea of your product is enough. Our team will help translate sketches, references, or
                            existing samples into a production-ready tech pack.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">How much does it cost?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>Creating an account and receiving quotes is free. You only pay once you confirm and enter
                            production with a supplier.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">What is the timeline for sampling and production?
                        <svg viewBox="0 0 14 14">
                            <path d="M2 5l5 5 5-5" />
                        </svg>
                    </button>
                    <div class="faq-a">
                        <p>Sampling typically takes 1-2 weeks and full production runs between 5-8 weeks depending on
                            order size and complexity.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FOOTER ============ -->
    <!-- ========= Php partials footer =========== -->
     @include('partials.footer')



     <!-- ============== js of landing page ============ -->
   @vite(['resources/js/purlstudios.js'])


   <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
</body>

</html>