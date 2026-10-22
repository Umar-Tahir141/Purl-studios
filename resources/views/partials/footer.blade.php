{{-- Styles for this partial AND for partials/cta-row, which is only ever
     included on pages that also include this footer. Loaded here, like
     navbar.css is loaded from partials/navbar, so every public page gets
     them regardless of which page stylesheet it uses. --}}
@include('partials.inline-css', ['entries' => ['resources/css/site-chrome.css']])

{{-- ============ FOOTER ============
     Rebuilt from the Figma frame "Footer" (node 2733:20700 / card
     2733:20701). The card is 1290 x 431.27, radius 35.83, padding
     71.67 / 57.33 / 35.83 / 57.33, gap 43, on #6D20EC over a #FBFBFB page.

     Class prefix is psf- rather than the old .site-footer / .footer-*
     names: those rules are still in site-chrome.css (and are overridden
     in gallery/merchandise/sustainability css) and would fight this
     layout. Nothing here inherits them. --}}
<footer class="psf-footer">
    <div class="psf-card">

        <div class="psf-top">
            <div class="psf-lead">
                <h2 class="psf-lead-title">Quality management and production infrastructure.</h2>
                <p class="psf-lead-sub">for apparel brands working across a global manufacturing network.</p>
            </div>

            {{-- Deliberately a div with role="navigation", NOT a <nav>.
                 navbar.css styles the bare `nav` element selector, so any
                 <nav> anywhere on the page - including this one - was picked
                 up as `position: fixed; top: 0; background: purple;
                 z-index: 300` and covered the real navbar. role="navigation"
                 gives the identical landmark to assistive tech and crawlers
                 without matching that selector. --}}
            <div class="psf-cols" role="navigation" aria-label="Footer">
                <div class="psf-col">
                    <h3>Resources</h3>
                    <ul>
                        <li><a href="{{ route('gallery') }}">Custom Clothes Gallery</a></li>
                        {{-- <li><a href="{{ route('merchandise') }}">Merch For Your business</a></li> --}}
                        <li><a href="{{ route('sustainability') }}">Sustainability</a></li>
                        <li><a href="{{ route('terms') }}">Terms &amp; Condition</a></li>
                    </ul>
                </div>

                <div class="psf-col">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('blogs') }}">Blogs</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        <li><a href="{{ route('faqs') }}">FAQs</a></li>
                    </ul>
                </div>

                <div class="psf-col psf-col--contact">
                    <h3>Contact Us</h3>
                    <ul>
                        <li>Email: <!--email_off--><a href="mailto:info@purlstudios.com">info@purlstudios.com</a><!--/email_off--></li>
                        <li>Phone: <a href="tel:+13468058224">+1 (346) 805-8224</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <hr class="psf-rule">

        <div class="psf-bottom">
            <a href="{{ route('home') }}" class="psf-mark" data-turbo="false">
                <img loading="lazy" decoding="async" src="{{ asset('images/purl-studios-final.webp') }}" srcset="{{ asset('images/purl-studios-final-200.webp') }} 1x, {{ asset('images/purl-studios-final.webp') }} 2x" alt="Purl Studios"
                     width="143" height="54">
            </a>

            <div class="psf-end">
                <ul class="psf-social">
                    <li><a href="https://www.youtube.com/channel/UCfVINblpwkSll3ndvM2w9gA" target="_blank" rel="noopener noreferrer" aria-label="Purl Studios on YouTube"><img loading="lazy" decoding="async" src="{{ asset('images/Youtube.png') }}" width="50" height="35" alt="Purl Studios YouTube channel"></a></li>
                    <li style="display:none !important"><a href="https://www.facebook.com/purlstudios" target="_blank" rel="noopener noreferrer" aria-label="Purl Studios on Facebook"><img loading="lazy" decoding="async" src="{{ asset('images/Facebok.png') }}" width="24" height="43" alt="Purl Studios Facebook page"></a></li>
                    <li><a href="https://www.instagram.com/purlstudios" target="_blank" rel="noopener noreferrer" aria-label="Purl Studios on Instagram"><img loading="lazy" decoding="async" src="{{ asset('images/Instagra.png') }}" width="47" height="47" alt="Purl Studios Instagram"></a></li>
                    <li><a href="https://wa.me/923206424525" target="_blank" rel="noopener noreferrer" aria-label="Purl Studios on WhatsApp"><img loading="lazy" decoding="async" src="{{ asset('images/Whatsapp.png') }}" width="24" height="24" alt="Chat with Purl Studios on WhatsApp"></a></li>
                    <li><a href="https://www.tiktok.com/@purlstudios" target="_blank" rel="noopener noreferrer" aria-label="Purl Studios on TikTok"><img loading="lazy" decoding="async" src="{{ asset('images/Tiktok.png') }}" width="47" height="47" alt="Purl Studios TikTok"></a></li>
                    <li><a href="https://www.linkedin.com/company/purl-studios/" target="_blank" rel="noopener noreferrer" aria-label="Purl Studios on LinkedIn"><img loading="lazy" decoding="async" src="{{ asset('images/linkedin.svg') }}" width="47" height="47" alt="Purl Studios LinkedIn company page"></a></li>
                    <li><a href="https://x.com/purlstudios" target="_blank" rel="noopener noreferrer" aria-label="Purl Studios on X"><img loading="lazy" decoding="async" src="{{ asset('images/X-icon.svg') }}" width="24" height="24" alt="Purl Studios on X"></a></li>
                </ul>

                <p class="psf-copy">&copy; {{ date('Y') }} Purl Studios. All rights reserved.</p>
            </div>
        </div>

    </div>
</footer>
