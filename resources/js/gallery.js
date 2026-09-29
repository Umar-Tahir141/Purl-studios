window.openLightbox = function(el) {
    const img = el.querySelector('img').src;
    const tag = el.querySelector('.gallery-meta .tag').textContent;
    const title = el.querySelector('.gallery-meta-title').textContent;
    const desc = el.querySelector('.gallery-meta p').textContent;

    const box = document.getElementById('lightboxImg');
    box.src = img;
    box.alt = el.querySelector('img').alt;
    document.getElementById('lightboxTag').textContent = tag;
    document.getElementById('lightboxTitle').textContent = title;
    document.getElementById('lightboxDesc').textContent = desc;

    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
};

window.closeLightbox = function(e) {
    if (
        e.key === 'Escape' ||
        e.target.id === 'lightbox' ||
        e.target.closest('.lightbox-close')
    ) {
        document.getElementById('lightbox').classList.remove('active');
        document.body.style.overflow = '';
    }
};

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && document.getElementById('lightbox')?.classList.contains('active')) {
        window.closeLightbox(e);
    }
});
