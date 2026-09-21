{{-- Styles for this partial AND for partials/cta-row, which is only ever
     included on pages that also include this footer. Loaded here, like
     navbar.css is loaded from partials/navbar, so every public page gets
     them regardless of which page stylesheet it uses. --}}
@vite(['resources/css/site-chrome.css'])

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
    <div class="ps-container">
        <div class="footer-top">
            <div class="footer-lead">
                <h2>Build The Fashion Brand You Believe In</h2>
                <p>Connecting global fashion brands with Pakistan's trusted manufacturing network through one
                    structured, transparent workflow.</p>
            </div>
            <div class="footer-col">
                <h4>Resources</h4>
                <ul>
                    <li><a href="/gallery">Custom Clothes Gallery</a></li>
                    <li><a href="/merchandise">Merch for your Business</a></li>
                    <li><a href="#">Our Offices</a></li>
                    <li><a href="#">Publications</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="{{ route('sustainability') }}">Sustainability Report</a></li>
                    <li><a href="{{ route('faqs') }}">FAQ</a></li>
                    <li><a href="{{ route('terms') }}">Legal Notice</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-social">
            <a href="https://www.instagram.com/purlstudios" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><img src="{{ asset('images/Instagra.png') }}" alt="Purl Studios on Instagram"></a>
            <a href="https://wa.me/13468058224" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><img src="{{ asset('images/Whatsapp.png') }}" alt="Purl Studios on WhatsApp"></a>
            <a href="https://www.linkedin.com/company/purl-studios/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"> <img src="{{ asset('images/Linkedin.png') }}" alt="Purl Studios on LinkedIn"></a>
            <a href="https://youtube.com/@purlstudiosofficial" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><img src="{{ asset('images/Youtube.png') }}" alt="Purl Studios on YouTube"></a>
            <a href="https://www.tiktok.com/@purlstudios" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><img src="{{ asset('images/Tiktok.png') }}" alt="Purl Studios on TikTok"></a>
            <a href="#" aria-label="X"><svg viewBox="0 0 24 24">
                    <path d="M5 5l14 14M19 5L5 19" />
                </svg></a>
        </div>

        {{-- <div class="footer-contact">
            <p><span>Email:</span> <a href="mailto:info@purlstudios.com">info@purlstudios.com</a></p>
            <p><span>Contact No:</span> <a href="tel:+13468058224">+1 (346) 805-8224</a></p>
        </div> --}}

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Purl Studios. All rights reserved.</span>
            <div class="footer-bottom-links">
                <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
                <a href="#">Privacy Policy</a>
            </div>
        </div>
         <div class="footer-contact">
            <p><span>Email:</span> <a href="mailto:info@purlstudios.com">info@purlstudios.com</a></p>
            <p><span>Contact No:</span> <a href="tel:+13468058224">+1 (346) 805-8224</a></p>
        </div>
    </div>
</footer>