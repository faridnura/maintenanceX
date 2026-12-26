/* Pop up foto dengan transisi shared element. Pakai: <img data-popup src="...">  */
(() => {
  const DUR = matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 380;
  const EASE = 'cubic-bezier(.2,.8,.2,1)';
  let s = null; // state popup yang sedang terbuka

  const css = document.createElement('style');
  css.textContent = `
  .pp{position:fixed;inset:0;z-index:100001;touch-action:none}
  .pp-bg{position:absolute;inset:0;background:rgba(2,6,23,.92);opacity:0;transition:opacity ${DUR}ms}
  .pp.on .pp-bg{opacity:1}
  .pp-box{position:fixed;overflow:hidden}
  .pp-box img{display:block;width:100%;height:100%;max-width:none;object-fit:cover;transition:transform .15s}
  .pp-bar{position:absolute;left:0;right:0;bottom:16px;display:flex;justify-content:center;gap:8px;z-index:1;opacity:0;transition:opacity ${DUR}ms}
  .pp.on .pp-bar{opacity:1}
  .pp-bar button{min-width:44px;height:44px;padding:0 14px;border-radius:10px;background:#fff;color:#0f172a;font-weight:600}
  img[data-popup]{cursor:zoom-in}`;
  document.head.appendChild(css);

  // Area gambar yang terlihat pada thumbnail (memperhitungkan object-fit: contain)
  function thumbRect(el) {
    const r = el.getBoundingClientRect();
    let { left, top, width, height } = r;
    if (getComputedStyle(el).objectFit === 'contain') {
      const k = Math.min(width / el.naturalWidth, height / el.naturalHeight);
      left += (width - el.naturalWidth * k) / 2; top += (height - el.naturalHeight * k) / 2;
      width = el.naturalWidth * k; height = el.naturalHeight * k;
    }
    return { left, top, width, height };
  }
  // Posisi akhir: di tengah layar, sesuai rasio asli foto
  function fullRect(el) {
    const vw = document.documentElement.clientWidth, vh = innerHeight;
    const k = Math.min((vw - 32) / el.naturalWidth, (vh - 160) / el.naturalHeight);
    const width = el.naturalWidth * k, height = el.naturalHeight * k;
    return { left: (vw - width) / 2, top: (vh - height) / 2, width, height };
  }
  const frame = (r, radius) => ({ left: r.left + 'px', top: r.top + 'px', width: r.width + 'px', height: r.height + 'px', borderRadius: radius });

  function zoom(z) {
    s.z = Math.min(4, Math.max(1, z));
    s.img.style.transform = `scale(${s.z})`;
    s.box.style.overflow = s.z > 1 ? 'visible' : 'hidden';
  }

  function go(step) {
    const scope = s.thumb.closest('.equipment-hover-card, [role="dialog"], main, body');
    const list = [...scope.querySelectorAll('img[data-popup]')].filter(i => i.naturalWidth && (i === s.thumb || i.getClientRects().length));
    if (list.length < 2) return;
    const next = list[(list.indexOf(s.thumb) + step + list.length) % list.length];
    s.thumb.style.visibility = ''; next.style.visibility = 'hidden';
    s.thumb = next; s.radius = getComputedStyle(next).borderRadius; zoom(1);
    s.img.src = next.currentSrc || next.src;
    Object.assign(s.box.style, frame(fullRect(next), '8px'));
    s.img.animate([{ opacity: 0, translate: step * 30 + 'px' }, { opacity: 1, translate: '0px' }], { duration: DUR });
  }

  function open(thumb) {
    if (s || !thumb.naturalWidth) return;
    const root = document.createElement('div');
    root.className = 'pp';
    root.setAttribute('role', 'dialog');
    root.setAttribute('aria-modal', 'true');
    root.setAttribute('aria-label', thumb.alt || 'Foto');
    root.innerHTML = `<div class="pp-bg"></div><div class="pp-box"><img alt=""></div>
      <div class="pp-bar"><button type="button" data-z="-.25" aria-label="Perkecil">−</button>
      <button type="button" data-z="+.25" aria-label="Perbesar">+</button>
      <button type="button" data-go="-1" aria-label="Foto sebelumnya">‹</button>
      <button type="button" data-go="1" aria-label="Foto berikutnya">›</button>
      <button type="button" data-close>Tutup</button></div>`;
    const box = root.querySelector('.pp-box'), img = box.firstChild;
    img.src = thumb.currentSrc || thumb.src;

    s = { root, box, img, thumb, z: 1, closing: false,
          radius: getComputedStyle(thumb).borderRadius, focus: document.activeElement,
          overflow: document.body.style.overflow };
    const from = thumbRect(thumb), to = fullRect(thumb);
    Object.assign(box.style, frame(to, '8px'));
    document.body.appendChild(root);
    document.body.style.overflow = 'hidden';
    box.animate([frame(from, s.radius), frame(to, '8px')], { duration: DUR, easing: EASE });
    thumb.style.visibility = 'hidden'; // elemen "pindah", bukan diduplikasi
    root.offsetWidth; root.classList.add('on');
    root.querySelector('[data-close]').focus({ preventScroll: true });

    root.addEventListener('click', e => {
      const b = e.target.closest('button');
      e.stopPropagation(); // jangan ikut menutup modal di belakangnya
      if (b?.dataset.go) go(Number(b.dataset.go));
      else if (b?.dataset.z) zoom(s.z + Number(b.dataset.z));
      else if (b || e.target.classList.contains('pp-bg')) close();
    });
    root.addEventListener('wheel', e => { e.preventDefault(); zoom(s.z + (e.deltaY < 0 ? .15 : -.15)); }, { passive: false });
  }

  function close() {
    if (!s || s.closing) return;
    s.closing = true;
    const { root, box, thumb } = s;
    const now = box.getBoundingClientRect();
    zoom(1);
    root.classList.remove('on');
    const visible = thumb.isConnected && thumb.getClientRects().length;
    const end = visible ? frame(thumbRect(thumb), s.radius) : { opacity: 0 };
    box.animate([frame(now, '8px'), end], { duration: DUR, easing: EASE, fill: 'forwards' })
      .finished.then(() => {
        thumb.style.visibility = '';
        root.remove();
        document.body.style.overflow = s.overflow;
        s.focus?.focus({ preventScroll: true });
        s = null;
        window.dispatchEvent(new Event('pp:close'));
      });
  }

  // Capture phase: berjalan sebelum handler lain dan menggantikan buka-tab-baru
  window.addEventListener('click', e => {
    if (s || e.ctrlKey || e.metaKey || e.shiftKey) return;
    const thumb = e.target.closest?.('img[data-popup]')
      || e.target.closest?.('a,button')?.querySelector('img[data-popup]');
    if (!thumb || !thumb.naturalWidth) return;
    e.preventDefault(); e.stopPropagation();
    open(thumb);
  }, true);

  window.addEventListener('keydown', e => {
    if (!s) {
      if ((e.key === 'Enter' || e.key === ' ') && e.target.matches?.('img[data-popup]')) { e.preventDefault(); open(e.target); }
      return;
    }
    if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') { e.preventDefault(); go(e.key === 'ArrowLeft' ? -1 : 1); }
    if (e.key === 'Escape') { e.stopImmediatePropagation(); close(); }
    if (e.key === 'Tab') { // fokus tetap di dalam popup
      const b = [...s.root.querySelectorAll('button')];
      e.preventDefault();
      b[(b.indexOf(document.activeElement) + (e.shiftKey ? b.length - 1 : 1)) % b.length].focus();
    }
  }, true);

  window.addEventListener('resize', () => { if (s && !s.closing) Object.assign(s.box.style, frame(fullRect(s.thumb), '8px')); });
})();
