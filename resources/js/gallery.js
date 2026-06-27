window.openLightbox = function(el) {
    const img = el.querySelector('img').src;
    const tag = el.querySelector('.gallery-meta .tag').textContent;
    const title = el.querySelector('.gallery-meta h3').textContent;
    const desc = el.querySelector('.gallery-meta p').textContent;

    document.getElementById('lightboxImg').src = img;
    document.getElementById('lightboxTag').textContent = tag;
    document.getElementById('lightboxTitle').textContent = title;
    document.getElementById('lightboxDesc').textContent = desc;

    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
};

window.closeLightbox = function(e) {
    if (
        e.target.id === 'lightbox' ||
        e.target.closest('.lightbox-close')
    ) {
        document.getElementById('lightbox').classList.remove('active');
        document.body.style.overflow = '';
    }
};