
  const track = document.getElementById('track');
  const dots = document.querySelectorAll('.cs-dot');
  const total = 3;
  let cur = 0, timer;
 
  function go(n) {
    cur = (n + total) % total;
    track.style.transform = 'translateX(-' + cur * 100 + '%)';
    dots.forEach((d, i) => d.classList.toggle('active', i === cur));
  }
 
  function next() { go(cur + 1); }
  function prev() { go(cur - 1); }
 
  function startAuto() { timer = setInterval(next, 4500); }
  function resetAuto() { clearInterval(timer); startAuto(); }
 
  document.getElementById('next').addEventListener('click', () => { next(); resetAuto(); });
  document.getElementById('prev').addEventListener('click', () => { prev(); resetAuto(); });
  dots.forEach((d, i) => d.addEventListener('click', () => { go(i); resetAuto(); }));
 
  startAuto();



    /* ── SCROLL REVEAL ── */
    const revealEls = document.querySelectorAll('.reveal');
    const revealObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    revealEls.forEach(el => revealObs.observe(el));
 