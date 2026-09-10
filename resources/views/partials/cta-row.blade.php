<!-- ============ TESTIMONIALS / CTA ROW ============ -->
<section class="testi-section">
    <div class="ps-container">
        <div class="testi-panel">
            <div class="testi-head">
                <div>
                    <h2 class="ps-h2">Hear from Our Clients</h2>
                    <p>Real founders on what it's like to move from concept to finished collection with a
                        production partner that actually keeps them in the loop.</p>
                </div>
                <div class="testi-nav">
                    <button type="button" class="testi-prev" aria-label="Previous testimonial">
                        <svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6" /></svg>
                    </button>
                    <button type="button" class="testi-next" aria-label="Next testimonial">
                        <svg viewBox="0 0 24 24"><path d="M9 6l6 6-6 6" /></svg>
                    </button>
                </div>
            </div>

            <div class="testi-viewport">
                <div class="testi-grid testi-track">
                    <div class="testi-card">
                        <p>"Purl Studios turned an idea on a mood board into a finished collection in under two
                            months. I always knew exactly where my order stood."</p>
                        <div class="testi-person">
                            <img src={{ asset('images/testi-image.png') }} alt="Isabella">
                            <div>
                                <strong>Isabella</strong>
                                <span>Founder, Studio Basalt</span>
                            </div>
                        </div>
                    </div>
                    <div class="testi-card">
                        <p>"I'd been chasing suppliers for a year before this. One point of contact, transparent
                            pricing, and samples that actually matched my tech pack."</p>
                        <div class="testi-person">
                            <img src={{ asset('images/testi-image.png') }} alt="Natasha">
                            <div>
                                <strong>Natasha</strong>
                                <span>Founder, Natasha Row</span>
                            </div>
                        </div>
                    </div>
                    <div class="testi-card">
                        <p>"Really helpful, kind and professional throughout. The quality of the finished garments
                            was better than what we'd been getting locally."</p>
                        <div class="testi-person">
                            <img src={{ asset('images/testi-image.png') }} alt="Amina">
                            <div>
                                <strong>Amina</strong>
                                <span>Founder, Amina Collective</span>
                            </div>
                        </div>
                    </div>
                    <div class="testi-card">
                        <p>"The turnaround was faster than any local supplier I'd worked with, and the pattern
                            grading was spot on across every size."</p>
                        <div class="testi-person">
                            <img src={{ asset('images/testi-image.png') }} alt="Farah">
                            <div>
                                <strong>Farah</strong>
                                <span>Founder, Farah & Co</span>
                            </div>
                        </div>
                    </div>
                    <div class="testi-card">
                        <p>"Clear communication from sampling to bulk production. I never had to chase anyone
                            for an update - they came to me first."</p>
                        <div class="testi-person">
                            <img src={{ asset('images/testi-image.png') }} alt="Leyla">
                            <div>
                                <strong>Leyla</strong>
                                <span>Founder, Leyla Studio</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .testi-viewport {
        overflow: hidden;
        width: 100%;
    }

    .testi-track {
        display: flex;
        transition: transform 0.45s ease;
        will-change: transform;
    }

    .testi-track .testi-card {
        flex: 0 0 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 20px;
    }

    @media (min-width: 768px) {
        .testi-track .testi-card {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }

    @media (min-width: 1100px) {
        .testi-track .testi-card {
            flex: 0 0 32%;
            max-width: 33.3333%;
        }
    }

    .testi-nav button:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const viewport = document.querySelector('.testi-viewport');
        const track = document.querySelector('.testi-track');
        const cards = Array.from(track.children);
        const prevBtn = document.querySelector('.testi-prev');
        const nextBtn = document.querySelector('.testi-next');

        let index = 0;
        let perView = 1;

        function getPerView() {
            const w = window.innerWidth;
            if (w >= 1100) return 3;
            if (w >= 768) return 2;
            return 1;
        }

        function maxIndex() {
            return Math.max(0, cards.length - perView);
        }

        function update() {
            perView = getPerView();
            index = Math.min(index, maxIndex());
            const cardWidth = viewport.clientWidth / perView;
            track.style.transform = `translateX(-${index * cardWidth}px)`;

            prevBtn.disabled = index === 0;
            nextBtn.disabled = index >= maxIndex();
        }

        nextBtn.addEventListener('click', function () {
            if (index < maxIndex()) {
                index++;
                update();
            }
        });

        prevBtn.addEventListener('click', function () {
            if (index > 0) {
                index--;
                update();
            }
        });

        window.addEventListener('resize', update);
        update();
    });
</script>