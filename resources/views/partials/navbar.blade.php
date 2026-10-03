@include('partials.inline-css', ['entries' => ['resources/css/navbar.css']])
<!-- ============ NAVBAR ============ -->
<nav id="psNavbar">
    <a href="{{ url('/') }}" class="nav-logo">
        <img src="{{ asset('images/purl-studios-final.webp') }}" srcset="{{ asset('images/purl-studios-final-200.webp') }} 1x, {{ asset('images/purl-studios-final.webp') }} 2x" alt="Purl Studios" width="335" height="156">
    </a>

    <ul class="nav-links">
        <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('how-works') }}" class="{{ request()->routeIs('how-works') ? 'active' : '' }}">How It
                Works</a></li>
        <li><a href="{{ route('capabilities') }}"
                class="{{ request()->routeIs('capabilities') ? 'active' : '' }}">Capabilities</a></li>
        <li><a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'active' : '' }}">Pricing</a>
        </li>
        <li><a href="{{ route('blogs') }}">Blogs</a></li>
        <li><a href="{{ route('about') }}">About</a></li>
    </ul>

    <div class="nav-right">
        <a href="{{ Auth::check() ? route('dashboard') : route('login') }}" class="button button--solid"
            data-turbo="false">
            <span class="button__flair"></span>
            <span class="button__label">PurlStudio</span>
        </a>
    </div>

    <div class="mob-hamburger" id="psHamburger" role="button" aria-label="Open menu">
        <span class="hb"></span><span class="hb"></span><span class="hb"></span>
    </div>
</nav>

<div class="mob-backdrop" id="psBackdrop"></div>
<div class="mob-drawer" id="psDrawer">
    <div class="mob-drawer-head">
        <img src="{{ asset('images/purl-studios-final.webp') }}" srcset="{{ asset('images/purl-studios-final-200.webp') }} 1x, {{ asset('images/purl-studios-final.webp') }} 2x" alt="Purl Studios" width="335" height="156">
        <div class="mob-drawer-close" id="psClose">
            <svg viewBox="0 0 16 16">
                <path d="M3 3l10 10M13 3L3 13" stroke-linecap="round" />
            </svg>
        </div>
    </div>
    <ul class="mob-drawer-links">
        <li><a href="{{ url('/') }}">Home<svg viewBox="0 0 14 14">
                    <path d="M3 7h8M8 4l3 3-3 3" />
                </svg></a></li>
        <li><a href="{{ route('how-works') }}">How It Works<svg viewBox="0 0 14 14">
                    <path d="M3 7h8M8 4l3 3-3 3" />
                </svg></a></li>
        <li><a href="{{ route('capabilities') }}">Capabilities<svg viewBox="0 0 14 14">
                    <path d="M3 7h8M8 4l3 3-3 3" />
                </svg></a></li>
        <li><a href="{{ route('pricing') }}">Pricing<svg viewBox="0 0 14 14">
                    <path d="M3 7h8M8 4l3 3-3 3" />
                </svg></a></li>
        <li><a href="{{ route('blogs') }}">Blogs<svg viewBox="0 0 14 14">
                    <path d="M3 7h8M8 4l3 3-3 3" />
                </svg></a></li>
        <li><a href="{{ route('about') }}">About<svg viewBox="0 0 14 14">
                    <path d="M3 7h8M8 4l3 3-3 3" />
                </svg></a></li>
    </ul>
    <a href="{{ Auth::check() ? route('dashboard') : route('login') }}" class="mob-drawer-cta" data-turbo="false">PurlStudio</a>
</div>

@vite(['resources/js/nav-footer.js'])