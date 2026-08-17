@vite(['resources/css/userdash.css'])

<style>
:root {
    --cs-gold: #c9a15a;
    --cs-gold-light: #f1dfb2;
    --cs-ink: #2a1f06;
    --cs-radius: 18px;
    --cs-shadow: 0 6px 20px rgba(76, 29, 149, 0.10);
    --cs-shadow-hover: 0 20px 44px rgba(76, 29, 149, 0.22);
    --cs-ease: cubic-bezier(0.4, 0, 0.2, 1);
    --cs-border: rgba(20, 16, 40, 0.08);
    --cs-subtitle: #767089;
}

.cat-showcase {
    margin-bottom: 24px;
}

.cat-showcase-head {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-bottom: 14px;
}

.cat-showcase-eyebrow {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: var(--purple-main);
}

.cat-showcase-title {
    font-family: "Poppins", sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--text-primary);
}

.cat-showcase-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    grid-template-rows: repeat(2, 1fr);
    gap: 18px;
}

/* ── CARD SHELL ── */
.cat-card {
    display: flex;
    flex-direction: column;
    background: #fff;
    border-radius: var(--cs-radius);
    overflow: hidden;
    border: 1px solid var(--cs-border);
    box-shadow: var(--cs-shadow);
    transition: transform 0.35s var(--cs-ease), box-shadow 0.35s var(--cs-ease);
}

.cat-card--active {
    cursor: pointer;
}

.cat-card--active:hover,
.cat-card--active:focus-visible {
    transform: translateY(-5px);
    box-shadow: var(--cs-shadow-hover);
}

.cat-card--active:hover .cat-card-slide img,
.cat-card--active:focus-visible .cat-card-slide img {
    transform: scale(1.06);
}

.cat-card--active:hover .cs-nav {
    opacity: 1;
    transform: translateY(-50%) scale(1);
}

.cat-card--active:focus-visible {
    outline: 3px solid var(--purple-light);
    outline-offset: 3px;
}

.cat-card--disabled {
    cursor: not-allowed;
    opacity: 0.5;
}

.cat-card--disabled .cat-card-slide img {
    filter: grayscale(0.45) brightness(0.85);
}

/* ── HEADER (title / subtitle / badges) ── */
.cat-card-header {
    padding: 30px 22px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.cat-card-title {
    font-family: "Poppins", sans-serif;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.01em;
    color: var(--text-primary);
}

.cat-card-subtitle {
    font-size: 12.5px;
    line-height: 1.4;
    color: var(--cs-subtitle);
}

.cat-card-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 2px;
    flex-wrap: wrap;
}

.cat-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    white-space: nowrap;
}

.cat-pill--live {
    color: #1a7d3a;
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.3);
}

.cat-pill-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--green);
    animation: csPulseDot 1.8s ease-in-out infinite;
}

.cat-pill--soon {
    color: #8a6d1d;
    background: rgba(201, 161, 90, 0.14);
    border: 1px solid rgba(201, 161, 90, 0.35);
}

.cat-explore-btn {
    margin-left: auto;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    color: #fff;
    background: var(--purple-main);
    border: none;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.2s ease;
}

.cat-explore-btn svg {
    transition: transform 0.2s ease;
}

.cat-card--active:hover .cat-explore-btn {
    background: var(--purple-dark, #3b1479);
}

.cat-card--active:hover .cat-explore-btn svg {
    transform: translateX(2px);
}

.cat-locked-tag {
    margin-left: auto;
    font-size: 11px;
    font-weight: 600;
    color: #a09bb0;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* ── IMAGE SLIDER SECTION — continuously scrolling marquee ── */
.cat-card-slider-section {
    overflow: hidden;
    padding: 3px;
    background: #fff;
}

.cat-marquee-track {
    display: flex;
    gap: 3px;
    width: max-content;
    animation: cs-marquee 22s linear infinite;
}

.cat-card-slider-section:hover .cat-marquee-track {
    animation-play-state: paused;
}

.cat-card-slide {
    position: relative;
    flex: 0 0 auto;
    width: 110px;
    height: 115px;
    border-radius: 8px;
    overflow: hidden;
    background: #12102b;
}

.cat-card-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    user-select: none;
    -webkit-user-drag: none;
    border: 1px solid #3b1479;
    border-radius: 8px;
}

@keyframes cs-marquee {
    from {
        transform: translateX(0);
    }

    to {
        transform: translateX(-50%);
    }
}

@media (max-width: 480px) {
    .cat-card-slide {
        width: 78px;
        height: 78px;
    }
}

@keyframes csPulseDot {

    0%,
    100% {
        box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.55);
    }

    50% {
        box-shadow: 0 0 0 5px rgba(34, 197, 94, 0);
    }
}

@media (prefers-reduced-motion: reduce) {

    .cat-card,
    .cat-marquee-track,
    .cat-pill-dot {
        animation: none !important;
        transition-duration: 0.01ms !important;
    }
}

@media (max-width: 1024px) {
    .cat-showcase-grid {
        grid-template-columns: repeat(2, 1fr);
        grid-template-rows: none;
    }
}

@media (max-width: 768px) {
    .cat-showcase-grid {
        grid-template-columns: 1fr;
    }

    .cat-card-title {
        font-size: 18px;
    }
}

@media (max-width: 480px) {
    .cat-showcase-title {
        font-size: 17px;
    }

    .cat-card-header {
        padding: 16px 16px 14px;
    }

    .cat-card-title {
        font-size: 17px;
    }

    .cs-nav {
        width: 28px;
        height: 28px;
    }
}
</style>

<!-- ── DASHBOARD ── -->
<div class="panel active" id="panel-dashboard" data-turbo="false">
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Products</div>
            <div class="stat-value" id="productsCount">{{$productsCount}}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Under Review</div>
            <div class="stat-value" id="quotationsCount">{{$quotationsCount}}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sampling</div>
            <div class="stat-value" id="samplesCount">{{$samplesCount}}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Production</div>
            <div class="stat-value" id="productionCount">{{$productionCount}}</div>
        </div>
    </div>

    <section class="cat-showcase" aria-label="Product categories">
        <div class="cat-showcase-head">
            <span class="cat-showcase-eyebrow">Start a new product</span>
            <h2 class="cat-showcase-title">Choose a category</h2>
        </div>

        <div class="cat-showcase-grid">

            <!-- Knitwear -->
            <article class="cat-card cat-card--active" data-category="knitwear" data-active="true"
                data-href="/dashboard/products/new" role="button" tabindex="0"
                aria-label="Knitwear — start building a new product">
                <div class="cat-card-header">
                    <h3 class="cat-card-title">Knitwear</h3>
                    <p class="cat-card-subtitle">Premium apparel collection</p>
                    <div class="cat-card-actions">
                        <span class="cat-pill cat-pill--live"><span class="cat-pill-dot"></span> Available Now</span>
                        <button type="button" class="cat-explore-btn" tabindex="-1">
                            Explore
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="cat-card-slider-section">
                    <div class="cat-marquee-track">
                        <div class="cat-card-slide"><img src="/images/slider-img1.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img2.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img3.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img4.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img5.webp" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img6.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <!-- duplicate set — required for the seamless -50% loop, hidden from a11y tree -->
                        <div class="cat-card-slide"><img src="/images/slider-img1.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img2.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img3.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img4.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img5.webp" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-img6.png" alt="Knitwear garment swatch"
                                loading="lazy"></div>
                    </div>
                </div>
            </article>

            <!-- Denim -->
            <article class="cat-card cat-card--disabled" data-category="denim" aria-disabled="true"
                aria-label="Denim — coming soon">
                <div class="cat-card-header">
                    <h3 class="cat-card-title">Denim</h3>
                    <p class="cat-card-subtitle">Rugged textile craftsmanship</p>
                    <div class="cat-card-actions">
                        <span class="cat-pill cat-pill--soon">Coming Soon</span>
                        <span class="cat-locked-tag">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            Locked
                        </span>
                    </div>
                </div>
                <div class="cat-card-slider-section">
                    <div class="cat-marquee-track">
                        <div class="cat-card-slide"><img src="/images/slider-denim1.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim3.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim2.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim4.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim5.jpg" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim2.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim1.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim3.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim2.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim4.png" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim5.jpg" alt="Denim swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/slider-denim2.png" alt="Denim swatch"
                                loading="lazy"></div>
                    </div>
                </div>
            </article>

            <!-- Home Textile -->
            <article class="cat-card cat-card--disabled" data-category="home-textile" aria-disabled="true"
                aria-label="Home Textile — coming soon">
                <div class="cat-card-header">
                    <h3 class="cat-card-title">Home Textile</h3>
                    <p class="cat-card-subtitle">Interior fabric essentials</p>
                    <div class="cat-card-actions">
                        <span class="cat-pill cat-pill--soon">Coming Soon</span>
                        <span class="cat-locked-tag">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            Locked
                        </span>
                    </div>
                </div>
                <div class="cat-card-slider-section">
                    <div class="cat-marquee-track">
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Home textile swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Home textile swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Home textile swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Home textile swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Home textile swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Home textile swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                    </div>
                </div>
            </article>

            <!-- Hidelab -->
            <article class="cat-card cat-card--disabled" data-category="hidelab" aria-disabled="true"
                aria-label="Hidelab — coming soon">
                <div class="cat-card-header">
                    <h3 class="cat-card-title">Hidelab</h3>
                    <p class="cat-card-subtitle">Leather material innovation</p>
                    <div class="cat-card-actions">
                        <span class="cat-pill cat-pill--soon">Coming Soon</span>
                        <span class="cat-locked-tag">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            Locked
                        </span>
                    </div>
                </div>
                <div class="cat-card-slider-section">
                    <div class="cat-marquee-track">
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Hidelab swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Hidelab swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Hidelab swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Hidelab swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Hidelab swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide"><img src="/images/dummy-image.png" alt="Hidelab swatch"
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                        <div class="cat-card-slide" aria-hidden="true"><img src="/images/dummy-image.png" alt=""
                                loading="lazy"></div>
                    </div>
                </div>
            </article>

        </div>
    </section>

    <!-- Upload Drop Zone -->
    <div class="upload-zone-wrapper" id="uploadZoneWrapper">
        <div class="upload-zone" id="uploadZone" onclick="document.getElementById('techpackInput').click()"
            ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
            <div class="upload-zone-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="12" y1="18" x2="12" y2="12" />
                    <line x1="9" y1="15" x2="12" y2="12" />
                    <line x1="15" y1="15" x2="12" y2="12" />
                </svg>
            </div>
            <h4>Drop your tech pack here</h4>
            <p>or click to browse your files</p>
            <span class="pdf-badge">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
                PDF only
            </span>
        </div>
        <div class="upload-progress" id="uploadProgress">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
            </svg>
            <span class="upload-progress-name" id="uploadFileName">techpack.pdf</span>
            <span style="font-size:11px;color:var(--green);font-weight:600;">✓ Ready</span>
            <button class="upload-remove" onclick="clearUpload(event)" title="Remove">✕</button>
        </div>
        <input type="file" id="techpackInput" class="upload-file-input" accept=".pdf"
            onchange="handleFileSelect(event)">
    </div>

    
</div>

<script>
(function() {
    'use strict';

    // Delegated click/keyboard handler for active cards — navigates to the
    // category's start-product page. Clicks on a thumbnail still count,
    // since the filmstrip has no independent nav/dots to exclude anymore.
    if (!window.__catShowcaseRedirectBound) {
        window.__catShowcaseRedirectBound = true;

        document.addEventListener('click', function(e) {
            const card = e.target.closest('.cat-card--active[data-active="true"]');
            if (!card) return;

            const href = card.dataset.href;
            if (!href) {
                console.error('[cat-showcase] active card has no data-href', card);
                return;
            }
            window.location.assign(href);
        });

        document.addEventListener('keydown', function(e) {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            const card = e.target.closest('.cat-card--active[data-active="true"]');
            if (!card) return;
            e.preventDefault();
            const href = card.dataset.href;
            if (href) window.location.assign(href);
        });
    }
})();
</script>