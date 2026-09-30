/* Custom Clothes Gallery: sticky category bar + quick-view panel. */

function initTabsOffset() {
    // Keep the sticky category bar just under the shared navbar while the
    // navbar is showing, and at the very top once it hides on scroll.
    const nav = document.getElementById('psNavbar') || document.querySelector('nav');
    const page = document.querySelector('.gx-page');
    if (!nav || !page) return;

    const update = () => {
        const hidden = nav.classList.contains('nav-hidden');
        page.style.setProperty('--gx-tabs-top', hidden ? '0px' : nav.offsetHeight + 'px');
    };
    update();
    new MutationObserver(update).observe(nav, { attributes: true, attributeFilter: ['class'] });
    window.addEventListener('resize', update, { passive: true });
}

function initActiveTab() {
    const tabs = [...document.querySelectorAll('.gx-tab[data-target]')];
    if (!tabs.length || !('IntersectionObserver' in window)) return;

    const byId = Object.fromEntries(tabs.map((t) => [t.dataset.target, t]));
    const setActive = (id) => {
        tabs.forEach((t) => t.classList.toggle('is-active', t.dataset.target === id));
        const tab = byId[id];
        // keep the active tab visible when the bar scrolls sideways on phones
        if (tab) tab.parentElement.scrollTo({ left: tab.offsetLeft - 20, behavior: 'smooth' });
    };

    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => { if (e.isIntersecting) setActive(e.target.id); });
    }, { rootMargin: '-45% 0px -50% 0px' });

    tabs.forEach((t) => {
        const section = document.getElementById(t.dataset.target);
        if (section) io.observe(section);
    });
}

function initQuickView() {
    const qv = document.getElementById('gxQuickView');
    if (!qv) return;

    const items = [...document.querySelectorAll('[data-gx-open]')];
    const img = document.getElementById('gxQvImg');
    const cat = document.getElementById('gxQvCat');
    const title = document.getElementById('gxQvTitle');
    const tag = document.getElementById('gxQvTag');
    const desc = document.getElementById('gxQvDesc');
    let index = -1;
    let lastFocus = null;

    const render = (i) => {
        index = (i + items.length) % items.length;
        const el = items[index];
        const thumb = el.querySelector('img');
        img.src = el.dataset.img;
        img.alt = thumb ? thumb.alt : '';
        cat.textContent = el.dataset.cat;
        title.textContent = el.querySelector('.gx-item-title').textContent;
        tag.textContent = el.dataset.tag;
        desc.textContent = el.dataset.desc;
    };

    const open = (i) => {
        lastFocus = document.activeElement;
        render(i);
        qv.hidden = false;
        document.body.classList.add('gx-lock');
        qv.querySelector('.gx-qv-close').focus();
    };

    const close = () => {
        qv.hidden = true;
        document.body.classList.remove('gx-lock');
        if (lastFocus) lastFocus.focus();
    };

    items.forEach((el, i) => el.addEventListener('click', () => open(i)));

    qv.addEventListener('click', (e) => {
        if (e.target.closest('[data-gx-close]')) close();
        const step = e.target.closest('[data-gx-step]');
        if (step) render(index + Number(step.dataset.gxStep));
    });

    document.addEventListener('keydown', (e) => {
        if (qv.hidden) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowRight') render(index + 1);
        if (e.key === 'ArrowLeft') render(index - 1);
        if (e.key === 'Tab') {
            // keep keyboard focus inside the dialog
            const f = [...qv.querySelectorAll('button, a[href]')].filter((n) => n.offsetParent !== null);
            if (!f.length) return;
            const first = f[0];
            const last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });
}

function initGallery() {
    const page = document.querySelector('.gx-page');
    if (!page || page.dataset.gxInit) return;
    page.dataset.gxInit = '1';
    initTabsOffset();
    initActiveTab();
    initQuickView();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGallery);
} else {
    initGallery();
}
// Turbo keeps the document alive between visits, so re-run on each render.
document.addEventListener('turbo:load', initGallery);
