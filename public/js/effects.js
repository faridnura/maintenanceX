/* Efek tampilan. Hapus baris <script> effects.js di layout untuk mematikan semuanya. */
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const EASE = 'cubic-bezier(.2,.8,.2,1)';
  const css = document.createElement('style');
  css.textContent = `
  @view-transition { navigation: auto; }
  .fx-card{transition:box-shadow .25s,border-color .25s}
  .fx-card:hover{border-color:#93c5fd;box-shadow:0 12px 30px -12px rgba(37,99,235,.28);
    background-image:radial-gradient(360px circle at var(--x) var(--y),rgba(59,130,246,.09),transparent 70%)}
  tbody tr{transition:background-color .2s,box-shadow .2s}
  tbody tr:hover{box-shadow:inset 3px 0 0 #3b82f6}
  button,a[class*="rounded"]{transition:scale .15s,background-color .2s,box-shadow .2s}
  button:active,a[class*="rounded"]:active{scale:.96}
  .fx-ripple{position:fixed;pointer-events:none;z-index:100002;width:16px;height:16px;margin:-8px;border-radius:50%;background:rgba(59,130,246,.45)}
  [role="dialog"]{animation:fx-pop .28s ${EASE} backwards}
  @keyframes fx-pop{from{opacity:0;scale:.94;translate:0 12px}}
  .pp[role="dialog"]{animation:none}`;
  document.head.appendChild(css);

  // Kartu muncul bergantian saat masuk layar
  const cards = [...document.querySelectorAll('.bg-white.rounded-2xl, .bg-white.rounded-xl')]
    .filter(el => !el.closest('.fixed, [role="dialog"], aside, nav') && el.offsetHeight > 60);
  let n = 0;
  const io = new IntersectionObserver(list => {
    n = 0;
    list.forEach(({ isIntersecting, target }) => {
      if (!isIntersecting) return;
      io.unobserve(target);
      target.animate([{ opacity: 0, translate: '0 18px' }, { opacity: 1, translate: '0 0' }],
        { duration: 450, delay: Math.min(n++, 6) * 60, easing: EASE, fill: 'backwards' });
    });
  });
  cards.forEach(el => { el.classList.add('fx-card'); io.observe(el); });

  // Cahaya mengikuti kursor
  addEventListener('pointermove', e => {
    const c = e.target.closest?.('.fx-card');
    if (!c) return;
    const r = c.getBoundingClientRect();
    c.style.setProperty('--x', e.clientX - r.left + 'px');
    c.style.setProperty('--y', e.clientY - r.top + 'px');
  }, { passive: true });

  // Riak saat tombol diklik
  addEventListener('pointerdown', e => {
    if (!e.target.closest?.('button, a[class*="rounded"]')) return;
    const d = document.createElement('span');
    d.className = 'fx-ripple';
    d.style.left = e.clientX + 'px'; d.style.top = e.clientY + 'px';
    document.body.appendChild(d);
    d.animate([{ scale: 1, opacity: 1 }, { scale: 6, opacity: 0 }], { duration: 500, easing: 'ease-out' })
      .finished.then(() => d.remove());
  });
})();
