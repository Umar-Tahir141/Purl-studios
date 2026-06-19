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
    <style>
    *,
    *::before,
    *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --purple: #550273;
        --purple-deep: #3a0152;
        --purple-light: #844986;
        --cream: #E9E2B1;
        --cream-dark: #d4cc94;
        --charcoal: #1a0a22;
        --charcoal-mid: #2e1a3a;
        --white: #ffffff;
        --off-white: #faf9f6;
        --ink: #1d1320;
        --text-mid: #5a4a66;
        --text-soft: #7a6b85;
        --line: #ece6f2;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--white);
        color: var(--ink);
        overflow-x: hidden;
    }

    img {
        display: block;
        max-width: 100%;
    }

    ul {
        list-style: none;
    }

    a {
        color: inherit;
    }

    .ps-container {
        width: 100%;
        max-width: 90%;
        margin: 0 auto;
        padding: 0 40px;
    }

    .d-none {
        display: none !important;
    }

    .ps-eyebrow {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: var(--purple);
        margin-bottom: 14px;
    }

    .ps-h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 46px;
        line-height: 1.18;
        letter-spacing: -0.01em;
        color: var(--ink);
    }

    .ps-lead {
        font-size: 18.5px;
        line-height: 1.75;
        color: var(--text-mid);
    }

    /* ============ SMART HIDE/SHOW NAVBAR ============ */
    nav.nav-hidden {
        transform: translateX(-50%) translateY(-120%);
        opacity: 0;
        pointer-events: none;
    }

    nav.nav-visible {
        transform: translateX(-50%) translateY(0);
        opacity: 1;
        pointer-events: auto;
    }

    nav {
        transition: transform 0.45s cubic-bezier(0.4, 0, 0.2, 1),
            opacity 0.35s ease,
            box-shadow 0.3s ease,
            background 0.3s ease;
    }

    /* ============ SHARED BUTTON (GSAP flair) ============ */
    .button {
        position: relative;
        overflow: hidden;
        padding: 16px 30px;
        border: 1.5px solid currentColor;
        border-radius: 100px;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .02em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        color: var(--purple);
        background: White;
    }

    .button.button-dark {
        color: var(--purple);
    }

    .button__label {
        position: relative;
        z-index: 2;
        transition: color .3s ease;
        white-space: nowrap;
    }

    .button__flair {
        position: absolute;
        width: 260px;
        height: 260px;
        background: var(--purple);
        border-radius: 50%;
        z-index: 1;
        left: 0;
        top: 0;
        transform: translate(-50%, -50%) scale(0);
        pointer-events: none;
    }

    .button:hover .button__label {
        color: White;
    }

    .button:hover {
        border-color: White;
    }



    /* ============ FOOTER ============ */
    .site-footer {
        background: var(--purple);
        padding: 80px 0 0;
        color: #fff;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 1.3fr 1fr 1fr;
        gap: 50px;
        padding-bottom: 60px;
        border-bottom: 1px solid rgba(233, 226, 177, .15);
    }

    .footer-col h4 {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--white);
        margin-bottom: 20px;
    }

    .footer-col li {
        margin-bottom: 13px;
    }

    .footer-col a {
        font-size: 13.5px;
        color: rgba(255, 255, 255, .65);
        text-decoration: none;
    }

    .footer-col a:hover {
        color: var(--cream);
    }

    .footer-contact p {
        font-size: 13.5px;
        color: rgba(255, 255, 255, .65);
        line-height: 1.8;
    }

    .footer-social {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        padding: 40px 0;
    }

    .footer-social a {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .footer-social svg {
        width: 14px;
        height: 14px;
        stroke: var(--white);
        fill: none;
        stroke-width: 1.6;
    }

    .footer-bottom {
        text-align: center;
        padding-bottom: 40px;
    }

    .footer-bottom img {
        width: 150px;
        height: auto;
        margin: auto;
    }

    .footer-bottom span {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 30px;
        letter-spacing: -.01em;
        color: rgba(255, 255, 255, .92);
    }

    .footer-bottom-social {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 24px;
    }

    /* ============ RESPONSIVE ============ */

    @media(max-width:1024px) {
        

        .footer-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width:600px) {
        .ps-container {
            padding: 0 22px;
        }

      

        .faq-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .footer-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .footer-bottom span {
            font-size: 24px;
        }
    }

    @media(prefers-reduced-motion:reduce) {

        *,
        *::before,
        *::after {
            animation: none !important;
            transition-duration: .01ms !important;
        }
    }
    </style>
</head>

<body>

   

    <!-- ============ FOOTER ============ -->
    <footer class="site-footer">
        <div class="ps-container">
            <div class="footer-grid">
                <div class="footer-col footer-contact">
                    <h4>Contact</h4>
                    <p>Our team is available Mon - Fri 9am - 7pm<br>info@purlstudios.com</p>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#">About</a></li>
                        <li><a href="#">Lab Report</a></li>
                        <li><a href="#">Sustainability Report</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#">Legal Notice</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="#">Custom Clothes Gallery</a></li>
                        <li><a href="#">Merch for your Business</a></li>
                        <li><a href="#">Cut &amp; Sew Program</a></li>
                        <li><a href="#">Activewear Program</a></li>
                        <li><a href="#">Knitwear Program</a></li>
                        <li><a href="#">Manufacture T-shirts</a></li>
                        <li><a href="#">Manufacture Hoodies</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom-social">
                <div class="footer-bottom">
                    <img src="{{ asset('images/purl-studios-final.png') }}" alt="Purl Studios">
                    <!-- <span>Purl Studios</span> -->
                </div>

                <div class="footer-social">
                    <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" />
                        </svg></a>
                    <a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24">
                            <rect x="3" y="9" width="4" height="12" />
                            <circle cx="5" cy="5" r="1.6" />
                            <path d="M11 9v12M11 13c0-2.5 2-4 4.5-4S20 10.5 20 13v8" />
                        </svg></a>
                    <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24">
                            <path d="M16 4h-3a4 4 0 0 0-4 4v3H6v4h3v9h4v-9h3l1-4h-4V8a1 1 0 0 1 1-1h3z" />
                        </svg></a>
                    <a href="#" aria-label="Pinterest"><svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M9.5 19c1-3 2-7 2-7m0 0c.5-2 4-2.5 5-.5s-.5 5.5-3 5.5-2.5-2-2.5-2" />
                        </svg></a>
                </div>


            </div>
        </div>
    </footer>



</body>

</html>