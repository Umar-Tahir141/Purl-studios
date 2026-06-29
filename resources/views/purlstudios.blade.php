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
            <h1>Build the Fashion Brand You Believe In.</h1>
            <h3>We'll Handle Everything Behind It.</h3>
            <p>Behind every successful fashion brand is a production process that simply works. We are a manufacturing
                company that moves your brand forward.</p>

            <a href="#" class="button">
                <span class="button__flair"></span>
                <span class="button__label">Start Your Project</span>
            </a>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-val">50 PCS+</div>
                    <div class="hero-stat-label">Minimum Order Quantity</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-val">4–8 Weeks</div>
                    <div class="hero-stat-label">Production Lead Time</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-val">30+</div>
                    <div class="hero-stat-label">Verified Manufacturing Partners</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-val">100%</div>
                    <div class="hero-stat-label">Transparent Production Workflow</div>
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
                <h2 class="ps-h2">Manufacturing Shouldn't Feel Like a Gamble.</h2>
                <p class="ps-lead">Fashion founders deserve a production partner they can trust.
                    One that brings transparency to pricing.
                    Clarity to communication.
                    Visibility to production.
                    And accountability to every stage of manufacturing.
                    <span class="highlight">Purl Studios</span> becomes your dedicated production team, giving you
                    confidence from the first sample to the final shipment.
                    <br>
                </p>
            </div>

            <h2 class="ps-h2 capabilities-title">The Right Factory for Every Product You Create.</h2>
            <p class="ps-lead capabilities-sub">
                Instead of working with multiple suppliers, manufacturers, and agents, access a connected manufacturing
                ecosystem through one experienced team.
            </p>
            <div class="capabilities-grid">
                <div class="capability-card">
                    <img src={{ asset('images/cutandsewing.webp') }} alt="Cut & Sew">
                    <div class="capability-card-body">
                        <h3>Cut & Sew</h3>
                        <p>Premium T-shirts,Graphic Tees, Hoodies, Sweatshirts, Joggers, Shorts, Tracksuits and
                            Essentials.
                        </p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/product1.jpeg') }} alt="Outerwear">
                    <div class="capability-card-body">
                        <h3>Streetwear</h3>
                        <p>Modern trendy Oversized Fits, Heavyweight Garments, Vintage Washes, Distressed Styles and
                            Premium Finishes.</p>
                    </div>
                </div>
                <div class="capability-card">
                    <img src={{ asset('images/product27.jpeg') }} alt="Activewear">
                    <div class="capability-card-body">
                        <h3>Accessories</h3>
                        <p>Tote bags, woven labels, hangtags, and premium packaging solutions.</p>
                    </div>
                </div>
                <!-- <div class="capability-card">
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
                </div> -->
            </div>

            <div class="capabilities-cta">
                <a href="#" class="button button-dark">
                    <span class="button__flair"></span>
                    <span class="button__label">Explore Everything We Can Do</span>
                </a>
            </div>
        </div>
    </section>
    <!--================== WHY PAKISTAN =================-->
    <div class="main-wrapper">
        <div class="ps-container">
            <div class="row">

                <!-- Text Content -->
                <div class="text-col">
                    <div class="label-row">
                        <span class="label">Why Pakistan</span>
                        <div class="label-line"></div>
                    </div>

                    <h2 class="ps-h2" style="margin-bottom: 20px;">
                        World-Class Manufacturing.<br />
                        Finally Made Easy to Access.
                    </h2>

                    <div class="ps-lead pakistan-lead">
                        Pakistan has become one of the world's strongest apparel manufacturing hubs. <br><br>
                        Its factories produce garments for internationally recognized brands, combining skilled
                        craftsmanship, modern production capabilities, and competitive pricing.<br><br>
                        The manufacturing capability has always been here.
                        The challenge has been navigating it.<br><br>
                        Purl Studios bridges that gap by connecting global brands with Pakistan's trusted manufacturing
                        ecosystem through one structured, transparent workflow.
                    </div>


                </div>

                <!-- Image -->
                <div class="image-col">
                    <div class="image-card" id="parallax-map">
                        <img alt="Pakistan Manufacturing Hubs" src={{ asset('images/pakistan-home.png') }} />

                        <div class="badge badge-tl animate-float">Strategic Hub</div>
                        <div class="badge badge-tr animate-float-delayed">Vertical Integration</div>
                        <div class="badge badge-bl animate-float-delayed">Sustainable Scaling</div>
                        <div class="badge badge-br animate-float">Ethical Standards</div>
                    </div>
                </div>

            </div>
        </div>
    </div>




    <!-- ============ SWATCH STRIP ============ -->
    <section class="swatch-strip">
        <div class="swatch-track">
            <div class="swatch-item"><img src={{ asset('images/product2.jpeg') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/product3.jpeg') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/product4.jpeg') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/product5.jpeg') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/product6.jpeg') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/product7.jpeg') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/product8.jpeg') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/product9.jpeg') }} alt="Garment swatch"></div>
            <div class="swatch-item"><img src={{ asset('images/product10.jpeg') }} alt="Garment swatch"></div>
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
            <h2>EVERYTHING YOU NEED TO <br class="no-mbl"> BUILD A COLLECTION</h2>
            <a href="#" class="button">
                <span class="button__flair"></span>
                <span class="button__label">Purl Studios</span>
            </a>
            <div class="sourcing-grid">
                <div class="sourcing-card">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                        <path
                            d="M100.3 73.4c-10.4 3.4-20.4 12.3-25.1 22.4-2.4 5.1-2.7 6.9-2.7 16.2.1 9.5.3 11.1 3 16.5 3.5 7.3 12.2 16.3 18.8 19.3 11 5.1 23.2 5.3 33.8.6l6.1-2.7 42 42 42 42-5 6.4c-15.1 19.2-25.7 45-28 68.1l-.7 7.3-16.7.3c-13.8.2-16.8 0-16.8-1.1 0-.8-1.6-4.6-3.5-8.4-4.3-8.6-10.3-14.4-19.3-18.6-6.1-2.9-7.6-3.2-16.3-3.2-9 0-9.9.2-17.1 3.7-9.1 4.5-14.7 10.3-19.1 19.6-2.9 6.1-3.2 7.6-3.2 16.3 0 9 .2 9.9 3.7 17.1 4.5 9.1 10.3 14.7 19.6 19.1 6.1 2.9 7.6 3.2 16.2 3.2s10.1-.3 16.2-3.2c9-4.2 15-10 19.3-18.6 1.9-3.8 3.5-7.6 3.5-8.4 0-1.1 3-1.3 16.8-1.1l16.7.3.7 7.3c2.3 23.1 13.1 49.2 28.1 68l5 6.4-42.1 42.1-42 42-6.1-2.7c-19.9-8.9-42.9-.2-52.7 19.9-2.6 5.4-2.8 7-2.9 16.5 0 9.3.3 11.1 2.7 16.3 3.8 8 11.7 16 19.7 20 6.1 3 7.3 3.2 16.6 3.2 8-.1 11.1-.5 15.7-2.4 8.4-3.3 16-10.6 20.5-19.9 3.6-7.2 3.8-8.1 3.8-17.1 0-8.4-.4-10.4-2.9-15.9l-2.9-6.4 42-42 42.1-42.1 6.4 5c18.8 15 44.9 25.8 68 28.1l7.3.7.3 16.7c.2 13.8 0 16.8-1.1 16.8-.8 0-4.6 1.6-8.4 3.5-8.6 4.3-14.4 10.3-18.6 19.3-2.9 6.1-3.2 7.6-3.2 16.3 0 9 .2 9.9 3.7 17.1 4.5 9.1 10.3 14.7 19.6 19.1 6.1 2.9 7.6 3.2 16.2 3.2s10.1-.3 16.2-3.2c9.3-4.4 15.1-10 19.6-19.1 3.5-7.2 3.7-8.1 3.7-17.1 0-8.7-.3-10.2-3.2-16.3-4.2-9-10-15-18.6-19.3-3.8-1.9-7.6-3.5-8.4-3.5-1.1 0-1.3-3-1.1-16.8l.3-16.7 7.7-.8c22.6-2.2 48-12.6 67-27.5l7-5.5 42.1 42.1 42 42-2.8 6.4c-2.5 5.4-2.9 7.5-3 15.3 0 6.5.5 10.4 1.9 14.2 4.2 11.4 14.3 20.9 25.9 24.4 30.7 9.5 59.3-19.1 49.8-49.8-3.5-11.6-13-21.7-24.4-25.9-3.8-1.4-7.7-1.9-14.2-1.9-7.8.1-9.9.5-15.3 3l-6.4 2.8-42-42-42.1-42.1 5-6.4c15-18.8 25.8-44.9 28.1-68l.7-7.3 16.8-.3c13.7-.2 16.7 0 16.7 1.1 0 .8 1.6 4.6 3.5 8.4 4.3 8.6 10.3 14.4 19.3 18.6 6.1 2.9 7.6 3.2 16.3 3.2 9 0 9.9-.2 17.1-3.7 9.1-4.5 14.7-10.3 19.1-19.6 2.9-6.1 3.2-7.6 3.2-16.2s-.3-10.1-3.2-16.2c-4.4-9.3-10-15.1-19.1-19.6-7.2-3.5-8.1-3.7-17.1-3.7-8.7 0-10.2.3-16.3 3.2-9 4.2-15 10-19.3 18.6-1.9 3.8-3.5 7.6-3.5 8.4 0 1.1-3 1.3-16.7 1.1l-16.8-.3-.7-7.3c-2.3-23.1-13.1-49.2-28.1-68l-5-6.4 42.1-42.1 42-42 6.4 2.9c5.5 2.5 7.5 2.9 15.8 2.9 8.6 0 10.1-.3 16.1-3.1 16.2-7.7 24.7-21.9 23.7-39.5-.4-6.1-1.1-9.1-3.6-14.2-3.9-7.8-12-15.8-19.9-19.5-5.2-2.4-7-2.7-16.3-2.7-9.4.1-11.1.3-16.1 2.8-20.4 9.9-29.2 32.8-20.3 52.8l2.7 6.1-42 42-42 42-7.1-5.5c-19.3-14.9-44.4-25.2-67-27.4l-7.7-.8-.3-16.8c-.2-13.7 0-16.7 1.1-16.7.8 0 4.6-1.6 8.4-3.5 8.6-4.3 14.4-10.3 18.6-19.3 2.9-6.1 3.2-7.6 3.2-16.3 0-9-.2-9.9-3.7-17.1-4.5-9.1-10.3-14.7-19.6-19.1-6.1-2.9-7.6-3.2-16.2-3.2s-10.1.3-16.2 3.2c-9.3 4.4-15.1 10-19.6 19.1-3.5 7.2-3.7 8.1-3.7 17.1 0 8.7.3 10.2 3.2 16.3 4.2 9 10 15 18.6 19.3 3.8 1.9 7.6 3.5 8.4 3.5 1.1 0 1.3 3 1.1 16.7l-.3 16.8-7.3.7c-23.1 2.3-48.9 12.9-68.1 28l-6.4 5-42-42-42-42 2.7-6.1c8.7-19.5.1-43-19.2-52.2-5.6-2.7-8-3.3-15.7-3.5-5.8-.3-10.5.1-13.2 1m19.1 15.8C128 91.8 136 102.8 136 112c0 12.4-11.6 24-24 24-6.3 0-11.4-2.3-16.5-7.5-10.2-10.1-10.2-22.9 0-33 7-7.1 14.5-9 23.9-6.3m208 0C336 91.8 344 102.8 344 112c0 12.4-11.6 24-24 24-6.3 0-11.4-2.3-16.5-7.5-10.2-10.1-10.2-22.9 0-33 7-7.1 14.5-9 23.9-6.3m208 0C544 91.8 552 102.8 552 112c0 12.4-11.6 24-24 24-6.3 0-11.4-2.3-16.5-7.5-10.2-10.1-10.2-22.9 0-33 7-7.1 14.5-9 23.9-6.3M346 202.9c46.4 10.6 80.7 45.5 91.7 93.3 2.3 10.1 2.3 37.3 0 47.6-5.6 24.4-16.1 43.7-33.1 60.8-17.1 17-36.4 27.5-60.8 33.1-10.3 2.3-37.5 2.3-47.6 0-48.4-11.1-83.5-46.3-93.8-93.7-2.6-11.8-2.6-36.2 0-48 7.6-35.3 29.9-65 61-81.6 13.5-7.1 26.1-11.2 43.1-13.8 6.8-1 31.2.4 39.5 2.3m-226.6 94.3c8.6 2.6 16.6 13.6 16.6 22.8s-8 20.2-16.6 22.8c-9.4 2.8-16.9.8-23.9-6.3-10.2-10.1-10.2-22.9 0-33 7-7.1 14.5-9 23.9-6.3m416 0c8.6 2.6 16.6 13.6 16.6 22.8 0 12.4-11.6 24-24 24-6.3 0-11.4-2.3-16.5-7.5-10.2-10.1-10.2-22.9 0-33 7-7.1 14.5-9 23.9-6.3m-416 208c5.5 1.6 13.8 9.9 15.4 15.4 2.8 9.4.8 16.9-6.3 23.9-10.1 10.2-22.9 10.2-33 0-10.2-10.1-10.2-22.9 0-33 7-7.1 14.5-9 23.9-6.3m208 0c8.6 2.6 16.6 13.6 16.6 22.8 0 12.4-11.6 24-24 24s-24-11.6-24-24c0-6.3 2.3-11.4 7.5-16.5 7-7.1 14.5-9 23.9-6.3m208 0c8.6 2.6 16.6 13.6 16.6 22.8 0 12.4-11.6 24-24 24s-24-11.6-24-24c0-6.3 2.3-11.4 7.5-16.5 7-7.1 14.5-9 23.9-6.3" />
                        <path
                            d="M280.5 260.6c-26.2 8.8-37.5 13-38.7 14.5-1.7 1.9-1.8 5.6-1.8 44.8 0 36.3.2 43 1.5 44.8 1.1 1.6 11 5.3 40 15l38.5 12.8 38.5-12.8c29-9.7 38.9-13.4 40-15 1.3-1.8 1.5-8.5 1.5-44.8 0-39.2-.1-42.9-1.7-44.8-1.3-1.5-12.6-5.7-39.3-14.6-20.6-6.9-38.4-12.5-39.5-12.4-1.1 0-18.6 5.6-39 12.5m62.7 11.6c12 4 21.8 7.5 21.8 7.8s-10.1 3.9-22.5 8l-22.5 7.5-22.5-7.5c-12.4-4.1-22.5-7.7-22.5-8 0-.7 42-14.8 44.5-14.9 1.1-.1 11.7 3.2 23.7 7.1m-31.4 69.1.2 31.6-27.7-9.3-27.8-9.3-.3-31.6-.2-31.6 27.7 9.3 27.8 9.3zm71.5 12.8c-.5.3-13.1 4.7-28.1 9.7l-27.2 9.1.2-31.6.3-31.6 27.5-9.2 27.5-9.2.3 31.1c.1 17-.1 31.3-.5 31.7" />
                    </svg>
                    <h3>Product Development</h3>
                    <p>From an idea to a production-ready product.</p>
                    <ul class="capabilities-list">
                        <li>Product consultation</li>
                        <li>Fabric sourcing</li>
                        <li>Trim sourcing</li>
                        <li>Pattern development</li>
                        <li>Tech pack support</li>
                        <li>Sample development</li>
                    </ul>
                </div>
                <div class="sourcing-card">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                        <path
                            d="M303.3 97.1c-30.6 2.2-58.6 9.9-85.8 23.7-22.8 11.5-38.9 23.6-58 43.3-39.3 40.7-61 91.4-63.2 147.9-1.3 33.3 4.5 64.5 17.8 95.9 4.5 10.8 5.6 12.4 8.5 13.8 4 2 7.3.9 10-3.2 2-3 1.8-3.6-4.4-18.5-43.9-104 5.3-226.3 108.7-270.6 50.8-21.8 110.6-22.5 162.2-1.9 17.7 7.1 38.2 19.2 50.3 29.7l3.9 3.4-21.4 1.3c-22.7 1.3-25.3 2-26.5 6.5-.9 3.9-.1 6.8 2.8 8.9 2.6 1.9 2.9 1.9 29.5.3 35.4-2.2 38.2-2.5 40.4-4.7 2.6-2.6 2.6-2.9 4.7-36.4 1.5-22.8 1.7-30.6.8-32.5-1.5-3.3-5.6-5.5-8.9-4.6-5 1.2-5.8 4-7.3 25.3-.7 10.9-1.3 21-1.4 22.5 0 2.7-.2 2.6-8.2-3.9-27.2-21.9-62.5-37.5-99.4-43.8-8.7-1.4-34.8-3.6-40.9-3.3-1.6 0-8.1.5-14.2.9" />
                        <path
                            d="M301.9 163.3c-7.1 3.8-9.6 8.8-11.4 23.6-.8 6.9-1.8 12.8-2.2 13.1-.5.3-3.5 1.4-6.8 2.4s-10.2 3.8-15.3 6.2l-9.3 4.5-8.8-6.9c-11.2-8.9-14.4-10.5-20.6-10.5-6.7 0-10.5 2.1-19.3 10.7-9.5 9.1-12.5 14.1-12.5 20.9-.1 6.4 1.4 9.4 10.5 20.8l6.9 8.8-4.5 9.3c-2.4 5.1-5.2 12-6.2 15.3s-2.1 6.4-2.4 6.8c-.4.4-6.2 1.4-13.1 2.3-14.8 1.8-19.8 4.2-23.6 11.3-2.1 4-2.3 5.7-2.3 18.1s.2 14.1 2.3 18.1c3.8 7.1 8.8 9.5 23.6 11.3 6.9.9 12.7 1.9 13.1 2.3.3.4 1.4 3.5 2.4 6.8s3.8 10.2 6.2 15.3l4.5 9.3-6.9 8.8c-8.9 11.2-10.5 14.4-10.5 20.6 0 6.7 2.1 10.5 10.7 19.3 9.2 9.5 14.1 12.5 21 12.5 6.4 0 9.5-1.6 20.7-10.5l8.8-6.9 9.3 4.5c5.1 2.4 12 5.2 15.3 6.2s6.3 2.1 6.8 2.4c.4.3 1.4 6.2 2.2 13.1 1.8 14.8 4.3 19.8 11.4 23.6 4 2.1 5.7 2.3 18.1 2.3s14.1-.2 18.1-2.3c7.1-3.8 9.6-8.8 11.4-23.6.8-6.8 1.7-12.6 1.9-12.9.3-.2 4.4-1.7 9.2-3.4 4.9-1.6 11.9-4.5 15.6-6.5l6.8-3.5 8.9 7c11.4 9 14.3 10.5 20.7 10.5 6.9 0 11.8-3 21-12.5 8.6-8.8 10.7-12.6 10.7-19.3 0-6.2-1.6-9.4-10.5-20.6l-6.9-8.8 4.5-9.3c2.4-5.1 5.2-12 6.2-15.3s2-6.3 2.3-6.7 6.2-1.4 13.1-2.3c14.9-1.9 19.9-4.3 23.7-11.4 2.1-4 2.3-5.7 2.3-18.1s-.2-14.1-2.3-18.1c-3.8-7.1-8.8-9.5-23.7-11.4-6.9-.9-12.8-1.9-13.1-2.3s-1.3-3.4-2.3-6.7-3.8-10.2-6.2-15.3l-4.5-9.3 6.9-8.8c8.9-11.2 10.5-14.4 10.5-20.6 0-6.7-2.1-10.5-10.7-19.3-9.1-9.5-14.1-12.5-20.9-12.5-6.4-.1-9.2 1.4-20.8 10.5l-8.9 7-6.8-3.5c-3.7-2-10.7-4.9-15.6-6.5-4.8-1.7-8.9-3.2-9.2-3.4-.2-.3-1.1-6.1-1.9-12.9-1.8-14.8-4.3-19.8-11.4-23.6-4-2.1-5.7-2.3-18.1-2.3s-14.1.2-18.1 2.3m30.1 15.9c.5 1.3 1.6 8.5 2.4 16.1.9 7.6 2 14.7 2.6 15.7 1.1 2.1 1.8 2.4 12.8 5.6 9.5 2.8 19.6 7.2 26.3 11.4 2.5 1.7 5.7 3 7.2 3 2.4 0 9-4.4 20.7-14 8.7-7.2 8.1-7.2 17.2 1.8 9 9.1 9 8.5 1.8 17.2-9.6 11.7-14 18.3-14 20.7 0 1.5 1.3 4.7 3 7.2 4.2 6.7 8.6 16.8 11.4 26.3 3.2 11 3.5 11.7 5.6 12.8 1 .6 8.1 1.7 15.7 2.6 19.6 2.2 18.3 1.1 18.3 14.4s1.3 12.2-18.3 14.4c-7.6.9-14.7 2-15.7 2.6-2.1 1.1-2.4 1.8-5.6 12.8-2.8 9.5-7.2 19.6-11.4 26.3-1.7 2.5-3 5.7-3 7.2 0 2.4 4.4 9 14 20.7 7.2 8.7 7.2 8.1-1.8 17.2-9.1 9-8.5 9-17.2 1.8-11.7-9.6-18.3-14-20.7-14-1.5 0-4.7 1.3-7.2 3-6.7 4.2-16.8 8.6-26.3 11.4-11 3.2-11.7 3.5-12.8 5.6-.6 1-1.7 8.1-2.6 15.7-2.2 19.6-1.1 18.3-14.4 18.3s-12.2 1.3-14.4-18.1c-.9-7.5-1.8-14.4-2.2-15.3-.9-2.3-3-3.2-12.9-6.1-9.8-2.9-19.8-7.2-26.6-11.5-2.5-1.7-5.7-3-7.2-3-2.4 0-9 4.4-20.7 14-8.7 7.2-8.1 7.2-17.2-1.8-9-9.1-9-8.5-1.8-17.2 9.6-11.7 14-18.3 14-20.7 0-1.5-1.3-4.7-3-7.2-4.3-6.8-8.6-16.8-11.5-26.6-2.9-10.3-3.9-12.2-6.5-13-1-.3-8.4-1.4-16.3-2.4-7.8-.9-14.8-2.1-15.5-2.5-.8-.5-1.2-4.2-1.2-11.7 0-13.1-1.4-12 18.3-14.3 7.7-.9 14.7-2.1 15.7-2.6 2-1 2.7-2.8 6.5-15.5 2.6-8.7 7.3-18.9 11.4-25 4-5.7 2.6-8.8-11.9-26.5-7.2-8.7-7.2-8.1 1.8-17.2 9.1-9 8.5-9 17.2-1.8 17.7 14.5 20.8 15.9 26.5 11.9 6.1-4.1 16.3-8.8 25-11.4 12.7-3.8 14.5-4.5 15.5-6.6.6-.9 1.7-8 2.6-15.6 2.2-19.6 1.1-18.3 14.4-18.3 10.5 0 11.1.1 12 2.2" />
                        <path
                            d="M309.9 230c-26.8 3.3-50.9 18.2-65.5 40.5-14.9 22.9-18.5 48.3-10.8 75.4 8.7 30.3 29.7 51.2 60.9 60.7 8.2 2.5 10.4 2.8 25.5 2.8 15 0 17.3-.3 25.1-2.7 12.1-3.7 18.7-6.8 27.4-12.8 23.8-16.4 37.7-44.4 37.6-75.4 0-40.1-28.3-76.1-67.3-85.9-10.8-2.7-23.6-3.7-32.9-2.6m30.6 18.4c3.3.9 9.8 3.5 14.5 5.8 6.9 3.4 10.2 5.9 17.5 13.3 10.7 10.6 16.1 20.3 19.6 35 11.2 47.4-23.7 91.8-72.1 91.8-40.8 0-74.3-33-74.3-73.3.1-31 17.3-57.8 44.6-69.3 3.8-1.6 9.9-3.5 13.6-4.3 8.4-1.7 28.4-1.2 36.6 1" />
                        <path
                            d="M505.2 213.3c-3.1 3.3-2.7 6.7 1.7 15.5 24.7 49.5 27.9 110.6 8.6 162.8-18.5 49.8-56.6 92.3-103.1 114.9-71.4 34.7-160 25.8-219.9-22.2l-6-4.8 18-1.2c9.9-.6 19.7-1.2 21.8-1.2 8.1-.2 11.8-9.7 5.5-14.4-2.7-2-2.7-2-34.7.1-17.6 1.2-32.9 2.6-33.9 3.1-1.1.6-2.4 2.3-3 3.8-1.4 3.7-5.1 63.2-4.1 66 1.3 3.4 5.3 5.6 8.9 4.8 5.4-1.2 6.1-3.6 7.6-25.2.7-10.9 1.3-21.1 1.4-22.6v-2.8l6.8 5.4c29.6 23.8 67.2 40.2 106.2 46.3 14.4 2.3 50.8 2.6 65 .5 62.6-8.9 117.6-44.1 153.5-98.1 38.1-57.2 48.8-125.3 29.5-188.5-5.1-16.8-16.5-41.6-19.9-43.5-3.3-1.7-7.6-1.2-9.9 1.3" />
                    </svg>
                    <h3>Manufacturing</h3>
                    <p>Reliable production from experienced manufacturing partners.</p>
                    <ul class="capabilities-list">
                        <li>Factory matching</li>
                        <li>Production planning</li>
                        <li>Quality assurance</li>
                        <li>Manufacturing coordination</li>
                        <li>Capacity management</li>
                    </ul>
                </div>
                <div class="sourcing-card">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                        <path
                            d="M270.2 78.6c-5.3 2.6-9.5 5.9-15.9 12.3-4.9 4.9-10.3 9.6-12.2 10.5-1.8 1-7.4 2.2-12.5 2.8-26 2.9-35.4 10.2-43.6 33.7-2.1 6-4.7 12.3-5.9 14s-6.6 5.9-11.9 9.4c-11 7.3-18.4 14.6-21.5 21.5-2.2 4.9-2.6 13.5-1.7 35.2.3 7.7.1 9-2.4 13.9-1.6 3-4.3 7.7-6.2 10.6-10.7 16.1-10.5 32.3.8 49.6 8.4 12.9 8.8 15.1 7.3 36.1-.7 9.8-.5 12.8.9 18.1 2.5 9 8.3 16.1 19.3 23.2 4.8 3.2 10.3 7.2 12.1 8.9 3.9 3.6 8.2 11.5 8.5 15.4.1 1.9-8.1 16.9-27.4 50.2-15.2 26.2-28.1 49.1-28.7 50.9-1.9 5.3-1.4 10.3 1.4 16 2.9 5.8 7.4 9.3 14.1 11 3.4.9 7.5.6 23.9-1.9 10.8-1.6 20.1-3 20.5-3s3.3 6.6 6.4 14.7c8.1 21 9.3 23.5 12.3 26.6 4.8 5.1 9.7 7 16.8 6.5 11.9-.7 11 .5 44.4-57.5l29.5-51.2 7.5-2.8c10.1-3.8 17.9-3.8 28 0l7.5 2.8 29.5 51.2c33.4 58 32.5 56.8 44.4 57.5 7.1.5 12-1.4 16.8-6.5 3-3.1 4.2-5.6 12.3-26.6 3.1-8.1 6.1-14.7 6.6-14.7.6 0 9.8 1.4 20.5 3 16.2 2.5 20.3 2.9 23.7 1.9 6.7-1.7 11.2-5.2 14.1-11 2.8-5.7 3.3-10.7 1.4-16-.6-1.8-13.7-25-29-51.5-30.6-52.9-28.8-48.7-24-57.9 2.7-5.2 6.8-9 17.5-16 11-7.1 16.8-14.2 19.3-23.2 1.4-5.3 1.6-8.3.9-18.1-1.5-21.1-1.1-22.9 8.5-38.2 10-15.9 9.8-32.1-.4-47.5-1.9-2.9-4.6-7.6-6.2-10.6-2.5-4.9-2.7-6.2-2.4-13.9.9-21.7.5-30.3-1.7-35.2-3.1-6.9-10.5-14.2-21.5-21.5-5.3-3.5-10.7-7.7-11.9-9.4s-3.8-8-5.9-14c-8.2-23.5-17.6-30.8-43.6-33.7-5.1-.6-10.7-1.8-12.5-2.8-1.9-.9-7.3-5.6-12-10.4-11.2-11.4-19.9-16-29.8-16-6.5 0-13.9 1.7-25.1 5.9-3.1 1.1-7.9 2-11 2s-7.9-.9-11-2c-11.2-4.2-18.6-5.9-25.1-5.9-5.6 0-7.7.6-13.7 3.6m30.6 22.1c15 5.1 23.4 5.1 38.2 0 14.1-4.8 18-5.4 21.6-3.1 1.6 1 7 5.7 11.9 10.4 13.5 12.9 19.9 15.9 37.6 17.9 15.5 1.7 19.1 4.7 23.9 19.6 5.4 16.7 10.5 23.4 24.9 33 5.3 3.5 11 7.7 12.6 9.5 3 3.1 3 3.1 2.6 13.3-1.1 28.8-.4 33.4 7.4 45.7 11 17.5 11.2 21.6 1.7 36.2-2.3 3.5-5.4 9.3-6.9 12.9-2.5 6-2.7 7.2-2.4 18.9.7 29.5 1 26.5-2.9 30.6-1.9 2-7.1 6-11.5 8.9s-9.7 6.8-11.7 8.6c-5.1 4.6-10.4 13.8-13.4 23.4-3.5 11-6.7 16.3-11.2 18.2-2.1.9-8.6 2.2-14.5 3-6 .7-13.3 2.3-16.3 3.4-6.7 2.5-15.9 9.2-20.8 15.2-5.1 6.3-12 10.7-16.5 10.7-2 0-7.4-1.4-12.1-3.1s-11.8-3.6-15.8-4.4c-8.7-1.5-17-.3-30.2 4.4-4.7 1.7-10.1 3.1-12.1 3.1-4.4 0-11.4-4.4-16.3-10.4s-14.5-13-21-15.5c-3-1.1-10.3-2.7-16.3-3.4-5.9-.8-12.4-2.1-14.5-3-4.5-1.9-7.7-7.2-11.2-18.2-3-9.6-8.3-18.8-13.4-23.4-2-1.8-7.3-5.7-11.7-8.6s-9.6-6.9-11.5-8.9c-3.9-4.1-3.6-1.1-2.9-30.6.3-11.7.1-12.9-2.4-18.9-1.5-3.6-4.6-9.4-6.9-12.9-9.5-14.6-9.3-18.7 1.7-36.2 7.8-12.3 8.5-16.9 7.4-45.7-.4-10.2-.4-10.2 2.6-13.3 1.7-1.8 7.3-6 12.6-9.5 14.4-9.6 19.5-16.3 24.9-33 3.2-9.9 6.7-15.2 11.3-17 2.1-.8 8.6-2.2 14.5-2.9 17.7-2.4 22.1-4.6 35.7-17.6 5-4.7 10.1-9.4 11.5-10.3 3.4-2.3 8.5-1.6 21.8 3m-99.3 319.9c5 3.8 15.7 7.1 26.9 8.4 5.4.6 11.4 1.8 13.3 2.7s7.1 5.3 11.6 9.7c4.5 4.5 10.8 9.7 14 11.6 3.1 1.9 5.7 3.8 5.7 4.1 0 1.6-48.8 85.1-49.6 84.9-.5 0-4.6-9.6-9.2-21.3-4.6-11.6-8.8-21.8-9.4-22.5-.7-.7-2.4-2-4-2.8-2.6-1.3-5-1.2-26.4 2.1-13 2-23.8 3.4-24 3.2-.4-.4 46.8-82.7 47.4-82.7.2 0 1.9 1.2 3.7 2.6m264.8 38.6c13 22.6 23.5 41.3 23.3 41.5s-11-1.2-24-3.2c-21.4-3.3-23.8-3.4-26.4-2.1-1.6.8-3.3 2.1-4 2.8-.6.7-4.8 10.9-9.4 22.5-4.6 11.7-8.7 21.3-9.2 21.3-.8.2-49.6-83.4-49.6-84.8 0-.4 2.4-2.1 5.2-3.7 2.9-1.7 9.1-6.9 14-11.6 4.8-4.8 10.3-9.4 12.1-10.3 1.9-.8 7.8-2 13.2-2.6 12.1-1.4 21-4.1 26.1-7.9 2.1-1.6 4.1-3 4.4-3 .3-.1 11.2 18.4 24.3 41.1" />
                        <path
                            d="M297.6 140.6C234.7 152 189.3 208.7 192.3 272c4 84.8 85.9 141.8 167.1 116.3 18.6-5.8 36-16.6 51.1-31.8 18.4-18.5 29.6-39.3 35.2-65.5 2.5-11.8 2.4-37.2-.1-49-5.6-25.9-17.2-47.5-35.1-65.5-19.2-19.3-45.9-32.8-71.9-36.4-10.6-1.5-31.4-1.2-41 .5m48.6 22.8c50.7 13 85.3 62.1 79.8 113.3-5.9 55.4-50.9 96.3-106 96.3-40.5 0-77.1-22.6-95-58.5-32.3-64.8 6.2-140.2 78-153.1 11.4-2 31.1-1.1 43.2 2" />
                        <path
                            d="M358 225.3c-1.5.7-9.7 11.9-21 28.9l-18.6 27.6-12.4-12.3c-12.5-12.3-15.6-14.3-20.3-13.1-3.1.7-7.4 5-7.9 7.9-1 5.3 1.1 8.2 19.5 26.4 17.7 17.7 18.5 18.3 22.4 18.3 2.4 0 5-.7 6.4-1.9 1.4-1 12.4-16.9 24.7-35.3 17.3-26 22.2-34 22.2-36.5 0-8.5-7.7-13.7-15-10" />
                    </svg>
                    <h3>Quality Control</h3>
                    <p>Quality isn't inspected at the end ,it is monitored throughout production.</p>
                    <ul class="capabilities-list">
                        <li>Fabric inspection</li>
                        <li>Inline production checks</li>
                        <li>Measurement verification</li>
                        <li>Final quality inspection</li>
                        <li>Packing approval</li>
                    </ul>
                </div>
                <div class="sourcing-card">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                        <path
                            d="M304 169c-48.1 26.4-88.5 49.1-89.7 50.6-2.1 2.3-2.3 3.5-2.3 14.5V246H92.8l-2.9 2.9c-3.1 3.1-3.9 8.3-1.9 12.2 2.7 4.9 2.8 4.9 65.5 4.9H212v36h-61.2l-2.9 2.9c-3.1 3.1-3.9 8.3-1.9 12.2 2.5 4.5 5.1 4.9 36.5 4.9H212v52h-43c-46.7 0-47.3.1-49.8 5.5-2 4.4-1.4 7.5 2.2 11.1l3.4 3.4h87l.4 12.5c.3 10.9.6 12.7 2.3 14.4 1.1 1 41.2 23.4 89 49.7 67.6 37.1 87.8 47.8 90.5 47.8 2.8 0 22-10.2 90.5-47.8 47.9-26.3 87.9-48.6 89-49.7 1.9-1.9 2-3.3 2-29v-27.1l-2.8-2.4c-3.8-3.3-9.6-3.3-13.4 0l-2.8 2.4-.3 21.9-.3 21.8-69.7 38.3c-38.3 21-72.5 39.8-76 41.7L404 492l.2-83.2.3-83.2 23-12.8c12.7-7 23.3-12.7 23.8-12.7.4-.1.7 9.3.7 20.8 0 12.2.4 22.1 1.1 23.9 2 5.8 8.7 7.9 15.2 4.6 13.4-6.8 38-21 39.2-22.8 1.2-1.7 1.5-7.1 1.5-30.2v-28.2l22.9-12.6c12.6-6.9 23.2-12.6 23.5-12.6s.6 11.1.6 24.8c0 27.5.1 28.1 6.6 30.8 2.9 1.2 3.9 1.2 6.8 0 6.7-2.8 6.6-2.2 6.6-41.4v-35.4l-2.7-2.7c-1.6-1.5-20.3-12.3-41.8-24.1-21.4-11.7-60.6-33.2-87-47.7-27.2-14.9-49-26.3-50.5-26.3-1.4 0-39.5 20.3-90 48m165.3 14.7c40.8 22.3 74.5 40.9 75 41.3.4.3-9.4 6.2-21.8 13-20.5 11.1-22.8 12.2-25.1 11.1-2.2-1-57.3-31.1-127.7-69.9-11-6-20-11.2-20-11.6-.2-.8 42.2-24.5 44.1-24.5.7-.1 34.7 18.2 75.5 40.6m-66 36.8C444.4 243 478 261.7 478 262s-3.5 2.4-7.8 4.7l-7.9 4.3-47.4-26.1c-26.1-14.3-59.9-32.9-75.1-41.2-15.3-8.4-27.8-15.4-27.8-15.8 0-.7 15.3-8.9 16.1-8.6.3.1 34.2 18.6 75.2 41.2m-79.3-2.7c17.9 9.9 51.2 28.1 74 40.6 22.8 12.6 41.9 23.1 42.3 23.5.7.7-44.3 26.1-46.3 26.1-.7 0-149.8-81.6-150.8-82.5-.5-.4 45.3-25.3 46.8-25.4.8-.1 16.1 7.9 34 17.7m-16.6 65.8c40.7 22.4 74.7 41.2 75.4 41.8.9.9 1.2 18.5 1 83.7l-.3 82.5-40.5-22.3c-22.3-12.2-56.4-30.9-75.7-41.5L232 408.5v-82.8c0-45.5.3-82.7.6-82.7.4 0 34 18.3 74.8 40.6M489 297.2v18.3l-7.9 4.2c-4.4 2.4-8.2 4.3-8.5 4.3s-.6-8-.6-17.8v-17.8l8.3-4.6c4.5-2.5 8.3-4.6 8.5-4.7.1-.1.2 8.1.2 18.1" />
                        <path
                            d="M107.9 304.9c-7.3 7.4 0 19.6 9.8 16.4 1.5-.5 3.8-2.5 5.1-4.4 3-4.3 2.4-8.4-1.8-12.2s-9.2-3.7-13.1.2m451.6 17.3c-5.6 4.9-4 13.4 3.2 16.4 3.1 1.4 3.8 1.3 7.1-.3 9.8-4.8 6.9-18.3-3.9-18.3-2.5 0-4.7.8-6.4 2.2M69.1 375.4c-5.9 3.3-6.7 10.2-1.7 15.2 3.4 3.4 3.4 3.4 13 3.4 13.7 0 17.6-2.4 17.6-10.5 0-2.7-.8-4.4-2.9-6.6-2.9-2.8-3.2-2.9-13.3-2.9-6.6.1-11.2.5-12.7 1.4" />
                    </svg>
                    <h3>Delivery Support</h3>
                    <p>Helping you move from production to launch.</p>
                    <ul class="capabilities-list">
                        <li>Packaging coordination</li>
                        <li>Shipping preparation</li>
                        <li>Export documentation support</li>
                        <li>Fulfillment assistance</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>


    <!-- ============ PLATFORM ============ -->
    <section class="platform" id="platform">
        <div class="ps-container">
            <h2 class="ps-h2">HOW IT WORKS</h2>
            <p class="ps-lead"><b>From Concept to Collection in Four Simple Steps
                </b></p>
            <a href="#" class="button button-dark">
                <span class="button__flair"></span>
                <span class="button__label">Purl Studios</span>
            </a>

            <div class="platform-grid">
                <div class="platform-col">
                    <div class="platform-feature">
                        <h4>01. Share Your Vision</h4>
                        <p>Upload your designs, reference images, mood boards, sketches, or tech packs. Our team reviews
                            your project and recommends the best production approach.</p>
                    </div>
                    <div class="platform-feature">
                        <h4>02. Price Quoting</h4>
                        <p>Every quote is customized to your product requirements, giving you complete pricing
                            transparency before production starts. </p>
                    </div>
                </div>

                <div class="platform-mockup">
                    <img src={{ asset('images/dummy-image.png') }} alt="Purl Studios platform preview">
                </div>

                <div class="platform-col">
                    <div class="platform-feature">
                        <h4>03. Product Development for sampling</h4>
                        <p>We source fabrics, develop samples, refine specifications, and prepare your collection for
                            manufacturing.</p>
                    </div>
                    <div class="platform-feature">
                        <h4>04. Production</h4>
                        <p>Throughout production, you'll receive clear communication, milestone updates, and quality
                            oversight.</p>
                    </div>
                </div>

            </div>
            <div class="platform-feature bottom-grid">
                <h4>05. Delivery</h4>
                <p>After final inspections, your products are prepared for shipment and delivered, ready to launch your
                    next collection.</p>
            </div>
        </div>
    </section>


    <!--=========== Timeline section ===================-->
    <!-- ══ WHY PURL STUDIOS — TIMELINE SECTION ══ -->
    <section class="ps-timeline">
        <div class="ps-container">
            <p class="ps-eyebrow" style="text-align:center">Why Purl Studios</p>
            <h2 class="ps-tl-heading">Built Around Transparency.</h2>
            <p class="ps-tl-sub">Purl Studios removes the complexity of apparel production by combining a verified
                manufacturing network, transparent communication, and structured project management into one streamlined
                workflow.</p>

            <div class="ps-tl-wrap">
                <div class="ps-tl-spine"></div>
                <div class="ps-tl-spine-fill" id="psSpineFill"></div>

                <!-- Row 1: LEFT card -->
                <div class="ps-tl-row">
                    <div class="ps-tl-card ps-tl-left">
                        <div class="ps-tl-label">Step 01</div>
                        <h3>Verified Manufacturing Network</h3>
                        <p>Every manufacturing partner is carefully selected for quality, consistency, and reliability.
                        </p>
                    </div>
                    <div class="ps-tl-node-col">
                        <div class="ps-tl-node">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 12l2 2 4-4" />
                                <path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ps-tl-empty"></div>
                </div>

                <!-- Row 2: RIGHT card -->
                <div class="ps-tl-row">
                    <div class="ps-tl-empty"></div>
                    <div class="ps-tl-node-col">
                        <div class="ps-tl-node">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 8v4l3 3" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </div>
                    </div>
                    <div class="ps-tl-card ps-tl-right">
                        <div class="ps-tl-label">Step 02</div>
                        <h3>Transparent Pricing</h3>
                        <p>Clear quotations with no hidden surprises, allowing you to plan production with confidence
                        </p>
                    </div>
                </div>

                <!-- Row 3: LEFT card (active badge) -->
                <div class="ps-tl-row">
                    <div class="ps-tl-card ps-tl-left">
                        <div class="ps-tl-label">Step 03 <span class="ps-tl-badge">Active</span></div>
                        <h3>Dedicated Project Management</h3>
                        <p>A single point of contact keeps every stage of your project organized and moving forward.</p>
                    </div>
                    <div class="ps-tl-node-col">
                        <div class="ps-tl-node">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                <rect x="9" y="3" width="6" height="4" rx="2" />
                                <path d="M9 12h6M9 16h4" />
                            </svg>
                        </div>
                    </div>
                    <div class="ps-tl-empty"></div>
                </div>

                <!-- Row 4: RIGHT card -->
                <div class="ps-tl-row">
                    <div class="ps-tl-empty"></div>
                    <div class="ps-tl-node-col">
                        <div class="ps-tl-node">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2" />
                                <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
                            </svg>
                        </div>
                    </div>
                    <div class="ps-tl-card ps-tl-right">
                        <div class="ps-tl-label">Step 04</div>
                        <h3>Faster Product Development</h3>
                        <p>Structured workflows reduce delays and help you bring new collections to market sooner.</p>
                    </div>
                </div>

                <!-- Row 5: LEFT card -->
                <div class="ps-tl-row">
                    <div class="ps-tl-card ps-tl-left">
                        <div class="ps-tl-label">Step 05</div>
                        <h3>Production Visibility</h3>
                        <p>Know exactly where your products are at every stage of manufacturing.</p>
                    </div>
                    <div class="ps-tl-node-col">
                        <div class="ps-tl-node">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11a2 2 0 012 2v3" />
                                <rect x="9" y="11" width="14" height="10" rx="1" />
                                <circle cx="12" cy="21" r="1" />
                                <circle cx="20" cy="21" r="1" />
                            </svg>
                        </div>
                    </div>
                    <div class="ps-tl-empty"></div>
                </div>

                <!-- Row 6: RIGHT card -->
                <div class="ps-tl-row">
                    <div class="ps-tl-empty"></div>
                    <div class="ps-tl-node-col">
                        <div class="ps-tl-node">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2" />
                                <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
                            </svg>
                        </div>
                    </div>
                    <div class="ps-tl-card ps-tl-right">
                        <div class="ps-tl-label">Step 06</div>
                        <h3>Manufacturing That Scales</h3>
                        <p>Whether you're launching your first collection or producing thousands of units, our
                            manufacturing network grows with your brand.</p>
                    </div>
                </div>

            </div><!-- /ps-tl-wrap -->

            <!-- CTA -->
            <div class="ps-tl-cta">
                <div class="ps-tl-rule"></div>
                <p class="ps-tl-quote">"Purl Studios is the infrastructure behind modern fashion supply chains."</p>
                <a href="#" class="button btn-purple">
                    <span class="button__flair"></span>
                    <span class="button__label">See How It Works →</span>
                </a>
                <!-- <div class="ps-tl-cities">
                <span>Lahore</span><span>Faisalabad</span><span>Sialkot</span><span>Karachi</span>
            </div> -->
            </div>
        </div>
    </section>


    <!-- ══ COMPARISON TABLE SECTION ══ -->
    <section class="cmp-section">
        <div class="ps-container">
            <p class="ps-eyebrow" style="text-align:center">The Difference</p>
            <h2 class="cmp-heading">Traditional Manufacturing vs. Purl Studios</h2>

            <div class="cmp-wrap">
                <table class="cmp-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th class="col-purl">
                                <span class="col-logo">Purl Studios</span>
                                <span class="col-tag">Recommended</span>
                            </th>
                            <th class="col-trad">Traditional<br>Manufacturing</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Supplier management</td>
                            <td class="col-purl"><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" />
                                    </svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24">
                                        <path d="M6 18L18 6M6 6l12 12" />
                                    </svg></span></td>
                        </tr>
                        <tr>
                            <td>Centralised communication</td>
                            <td class="col-purl"><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" />
                                    </svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24">
                                        <path d="M6 18L18 6M6 6l12 12" />
                                    </svg></span></td>
                        </tr>
                        <tr>
                            <td>Structured production planning</td>
                            <td class="col-purl"><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" />
                                    </svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24">
                                        <path d="M6 18L18 6M6 6l12 12" />
                                    </svg></span></td>
                        </tr>
                        <tr>
                            <td>Real-time project visibility</td>
                            <td class="col-purl"><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" />
                                    </svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24">
                                        <path d="M6 18L18 6M6 6l12 12" />
                                    </svg></span></td>
                        </tr>
                        <tr>
                            <td>Transparent pricing</td>
                            <td class="col-purl"><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" />
                                    </svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24">
                                        <path d="M6 18L18 6M6 6l12 12" />
                                    </svg></span></td>
                        </tr>
                        <tr>
                            <td>End-to-end project management</td>
                            <td class="col-purl"><span class="cmp-ico cmp-yes"><svg viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" />
                                    </svg></span></td>
                            <td><span class="cmp-ico cmp-no"><svg viewBox="0 0 24 24">
                                        <path d="M6 18L18 6M6 6l12 12" />
                                    </svg></span></td>
                        </tr>
                    </tbody>
                </table>

                <!-- <div class="cmp-legend">
                <div class="cmp-legend-item"><span class="cmp-ico cmp-yes cmp-sm"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></span> Included</div>
                <div class="cmp-legend-item"><span class="cmp-ico cmp-no cmp-sm"><svg viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg></span> Not available</div>
            </div> -->

            </div>
        </div>
    </section>

    <!-- ============ STEPS ============ -->
    <!-- <section class="steps" id="how-it-works">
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
    </section> -->

    <!-- ============ SAMPLING ============ -->
    <section class="sampling">
        <div class="ps-container sampling-text">
            <h2 class="ps-h2">We Believe Fashion Brands Should Focus on Building Brands.</h2>

            <ul class="sampling-list">
                <li>Not chasing suppliers.</li>
                <li>Not coordinating factories.</li>
                <li>Not solving production problems.</li>
                <li>Manufacturing should feel organized, transparent, and reliable.</li>
            </ul>
            <p class="ps-lead">Our vision is to build the operational layer that connects modern fashion brands with
                world-class manufacturing ,making production faster, smarter, and more scalable for founders everywhere.
            </p>
        </div>
        <div class="ps-container sampling-images">
            <img src={{ asset('images/product12.jpeg') }} alt="Sampling review">
            <img src={{ asset('images/product13.jpeg') }} alt="Sampling review">
            <img src={{ asset('images/product14.jpeg') }} alt="Sampling review">
            <img src={{ asset('images/product15.jpeg') }} alt="Sampling review">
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
    <!-- <section class="factory-band" id="factories">
        <div class="ps-container">
            <div class="factory-grid">
               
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

               
                <div class="factory-illustration">
                    <img src="{{ asset('images/dummy-image.png') }}" alt="Factory Network Illustration">
                </div>
            </div>
        </div>

        
        <div class="factory-images-wrap">
            <div class="factory-images">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
                <img src="{{ asset('images/dummy-image.png') }}" alt="Factory floor">
            </div>
        </div>
    </section> -->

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

    <!-- ============ CTA ROW ============ -->
    @include('partials.cta-row')
    <!-- ============ FOOTER ============ -->
    <!-- ========= Php partials footer =========== -->
    @include('partials.footer')



    <!-- ============== js of landing page ============ -->
    @vite(['resources/js/purlstudios.js'])


    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <script>
    document.addEventListener("DOMContentLoaded", () => {

        gsap.registerPlugin(ScrollTrigger);

        const section = document.querySelector(".ps-timeline");
        const wrap = document.querySelector(".ps-tl-wrap");
        const rows = gsap.utils.toArray(".ps-tl-row");
        const cards = gsap.utils.toArray(".ps-tl-card");
        const nodes = gsap.utils.toArray(".ps-tl-node");
        const fill = document.querySelector("#psSpineFill");

        /* ---------------------------------------
           SET INITIAL STATES
        --------------------------------------- */

        gsap.set(cards, {
            opacity: 0,
            y: 80
        });

        gsap.set(nodes, {
            scale: 0,
            opacity: 0
        });

        gsap.set(fill, {
            height: 0
        });

        /* ---------------------------------------
           VERTICAL SPINE FILL
        --------------------------------------- */

        gsap.to(fill, {
            height: "100%",
            ease: "none",
            scrollTrigger: {
                trigger: wrap,
                start: "top 70%",
                end: "bottom 80%",
                scrub: true
            }
        });

        /* ---------------------------------------
           ROW REVEALS
        --------------------------------------- */

        rows.forEach((row, i) => {

            const card = row.querySelector(".ps-tl-card");
            const node = row.querySelector(".ps-tl-node");

            const fromX = card.classList.contains("ps-tl-left") ?
                -120 :
                120;

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: row,
                    start: "top 78%",
                    toggleActions: "play none none reverse"
                }
            });

            tl.fromTo(node, {
                    scale: 0,
                    opacity: 0
                }, {
                    scale: 1,
                    opacity: 1,
                    duration: 0.45,
                    ease: "back.out(2)"
                })

                .fromTo(card, {
                        x: fromX,
                        opacity: 0,
                        y: 40
                    }, {
                        x: 0,
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        ease: "power3.out"
                    },
                    "-=0.15"
                )

                .from(card.children, {
                        y: 20,
                        opacity: 0,
                        stagger: 0.08,
                        duration: 0.45,
                        ease: "power2.out"
                    },
                    "-=0.5"
                );

            /* Active node pulse */

            ScrollTrigger.create({
                trigger: row,
                start: "top center",
                end: "bottom center",

                onEnter: () => {
                    gsap.to(node, {
                        scale: 1.15,
                        duration: 0.25
                    });

                    gsap.to(node, {
                        scale: 1,
                        duration: 0.4,
                        delay: 0.25
                    });
                },

                onEnterBack: () => {
                    gsap.to(node, {
                        scale: 1.15,
                        duration: 0.25
                    });

                    gsap.to(node, {
                        scale: 1,
                        duration: 0.4,
                        delay: 0.25
                    });
                }
            });

        });

        /* ---------------------------------------
           HEADING REVEAL
        --------------------------------------- */

        const headingTl = gsap.timeline({
            scrollTrigger: {
                trigger: section,
                start: "top 75%"
            }
        });

        headingTl
            .from(".ps-eyebrow", {
                y: 30,
                opacity: 0,
                duration: 0.6
            })
            .from(".ps-tl-heading", {
                y: 50,
                opacity: 0,
                duration: 0.8
            }, "-=0.3")
            .from(".ps-tl-sub", {
                y: 30,
                opacity: 0,
                duration: 0.8
            }, "-=0.5");

        /* ---------------------------------------
           PARALLAX FLOATING CARDS
        --------------------------------------- */

        cards.forEach(card => {

            gsap.to(card, {
                y: -25,
                ease: "none",
                scrollTrigger: {
                    trigger: card,
                    start: "top bottom",
                    end: "bottom top",
                    scrub: 1.5
                }
            });

        });

        /* ---------------------------------------
           CTA REVEAL
        --------------------------------------- */

        gsap.from(".ps-tl-cta > *", {
            opacity: 0,
            y: 40,
            stagger: 0.15,
            duration: 0.8,
            ease: "power3.out",
            scrollTrigger: {
                trigger: ".ps-tl-cta",
                start: "top 80%"
            }
        });

    });
    </script>


</body>

</html>