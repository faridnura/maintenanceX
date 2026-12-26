/* Mode gelap, toast, konfirmasi, skeleton, preview unggah, Ctrl+K, angka berhitung */
(() => {
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const make = (tag, cls, text) => { const e = document.createElement(tag); if (cls) e.className = cls; if (text) e.textContent = text; return e; };
const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
const D = 'html.dark';
document.head.appendChild(make('style', '', `
${D}{color-scheme:dark;--bg:#0a0f1e;--card:#131c33;--card2:#1b2644;--line:#27345a;--text:#e8edfb;--muted:#96a6c9}
${D} body,${D} main,${D} :is(.bg-slate-50,.bg-gray-50){background-color:var(--bg)!important;color:var(--text)}
${D} :is(.bg-white,#ksp-header,.equipment-hover-card,.ts-control,.ts-dropdown){background-color:var(--card)!important;color:var(--text)!important;border-color:var(--line)!important}
${D} :is(.bg-slate-100,.bg-gray-100,thead,thead tr,[class*=" bg-slate-50/"],[class^="bg-slate-50/"]){background-color:var(--card2)!important}
${D} thead th{color:#b4c2e3!important}
${D} :is(.text-slate-900,.text-slate-800,.text-slate-700,.text-gray-900,.text-gray-800,.text-gray-700,.equipment-hover-title,.equipment-hover-grid strong,h1,h2,h3){color:var(--text)!important}
${D} :is(.text-slate-600,.text-slate-500,.text-slate-400,.text-gray-600,.text-gray-500){color:var(--muted)!important}
${D} :is(.text-blue-600,.text-blue-700,.text-indigo-600,.text-indigo-700){color:#7cb0ff!important}
${D} :is(.text-emerald-600,.text-emerald-700,.text-green-600,.text-green-700){color:#4ade80!important}
${D} :is(.text-amber-600,.text-amber-700){color:#fbbf24!important}
${D} :is(.text-rose-600,.text-rose-700,.text-red-600,.text-red-700){color:#fb7185!important}
${D} :is(.bg-blue-50,.bg-indigo-50){background-color:#17294f!important}
${D} :is(.bg-emerald-50,.bg-green-50){background-color:#0f3029!important}
${D} .bg-amber-50{background-color:#33270f!important}
${D} :is(.bg-rose-50,.bg-red-50){background-color:#371826!important}
${D} :is(.border,.border-b,.border-t,.divide-y>*){border-color:var(--line)!important}
${D} :is(input,select,textarea){background-color:#0e1529!important;color:var(--text)!important;border-color:#334270!important}
${D} :is(tbody tr,[class*="hover:bg-slate-"]):hover{background-color:var(--card2)!important}
${D} .ksp-ticker{background:var(--card2);color:var(--text)}
${D} .ksp-ticker__item strong{color:var(--text)}
${D} .ksp-ticker__item span:not(.ksp-ticker__dot){color:var(--muted)}
${D} .ksp-ticker__sound:hover{background:var(--line)}
${D} [role="img"][aria-label$="total 0"]{background:var(--line)!important}
.ux-theme{position:fixed;right:16px;bottom:16px;z-index:9000;width:44px;height:44px;border-radius:50%;background:#2563eb;color:#fff;font-size:20px;box-shadow:0 8px 20px #0004}
.ux-toasts{position:fixed;top:16px;right:16px;z-index:100003;display:grid;gap:8px;width:min(360px,calc(100vw - 32px))}
.ux-toast{padding:14px 16px;border-radius:12px;background:#0f172a;color:#fff;font-size:14px;box-shadow:0 12px 30px #0005;border-left:4px solid #22c55e;cursor:pointer}
.ux-toast.err{border-color:#f43f5e}
.ux-veil{position:fixed;inset:0;z-index:100004;background:#0209;display:flex;justify-content:center;align-items:center;padding:16px}
.ux-box{width:min(420px,100%);background:#fff;color:#0f172a;border-radius:16px;padding:20px;box-shadow:0 20px 60px #0006}
${D} .ux-box{background:#162033;color:#e8eef8}
.ux-box .row{display:flex;justify-content:flex-end;gap:8px;margin-top:18px}
.ux-box button{padding:9px 16px;border-radius:10px;border:1px solid #cbd5e1;font-weight:600}
.ux-box button.ok{background:#e11d48;border-color:#e11d48;color:#fff}
.ux-box input{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:10px}
.ux-box a{display:block;padding:9px 10px;border-radius:8px}.ux-box a.on{background:#2563eb;color:#fff}
.ux-skel{position:fixed;z-index:8000;pointer-events:none;background:#f8fafc;padding:24px;overflow:hidden}
.ux-skel i{display:block;height:90px;margin-bottom:16px;border-radius:14px;background:linear-gradient(90deg,#e2e8f0 25%,#f1f5f9 50%,#e2e8f0 75%) 0 0/200% 100%;animation:ux-s 1.2s linear infinite}
${D} .ux-skel{background:#0b1220}${D} .ux-skel i{background-image:linear-gradient(90deg,#162033 25%,#22304a 50%,#162033 75%)}
@keyframes ux-s{to{background-position:-200% 0}}
.ux-over{outline:2px dashed #3b82f6;outline-offset:6px}
.ux-prev{display:flex;flex-wrap:wrap;gap:8px;margin-top:8px}.ux-prev div{position:relative}
.ux-prev img{width:88px;height:72px;object-fit:cover;border-radius:8px}
.ux-prev button{position:absolute;top:-6px;right:-6px;width:22px;height:22px;border-radius:50%;background:#e11d48;color:#fff;line-height:1}
#newPhotoPreview{display:none}`));

// Mode gelap
const theme = make('button', 'ux-theme'); theme.type = 'button';
const paint = dark => { document.documentElement.classList.toggle('dark', dark); theme.textContent = dark ? '☀' : '☾'; theme.setAttribute('aria-label', dark ? 'Mode terang' : 'Mode gelap'); };
let saved; try { saved = localStorage.getItem('ksp-theme'); } catch {}
paint(saved === 'dark');
theme.onclick = () => { const d = !document.documentElement.classList.contains('dark'); paint(d); try { localStorage.setItem('ksp-theme', d ? 'dark' : 'light'); } catch {} };
document.body.appendChild(theme);

// Toast dari pesan sukses/gagal
const toasts = document.body.appendChild(make('div', 'ux-toasts'));
toasts.setAttribute('aria-live', 'polite');
$$('.alert').forEach(a => {
  if (a.querySelector('ul')) return; // daftar error validasi tetap di halaman
  const t = make('div', 'ux-toast' + (/rose|red/.test(a.className) ? ' err' : ''), a.textContent.trim().replace(/\s+/g, ' '));
  toasts.appendChild(t); a.style.display = 'none';
  t.onclick = () => t.remove(); setTimeout(() => t.remove(), 6000);
});

// Dialog konfirmasi pengganti confirm()
function ask(msg, yes) {
  const veil = make('div', 'ux-veil'), box = make('div', 'ux-box'), row = make('div', 'row');
  box.setAttribute('role', 'dialog');
  const no = make('button', '', 'Batal'), ok = make('button', 'ok', 'Ya, lanjutkan');
  const end = () => veil.remove();
  no.type = ok.type = 'button'; no.onclick = end; ok.onclick = () => { end(); yes(); };
  veil.onkeydown = e => { if (e.key === 'Escape') end(); };
  row.append(no, ok); box.append(make('p', '', msg), row); veil.append(box);
  document.body.append(veil); no.focus();
}
function intercept(type, attr) {
  window.addEventListener(type, e => {
    const el = type === 'submit' ? e.target : e.target.closest?.('[onclick]');
    const code = el?.getAttribute(attr) || '';
    const m = code.match(/^\s*return\s+confirm\(\s*(['"`])([\s\S]*?)\1\s*\)\s*;?\s*$/);
    if (!m) return;
    e.preventDefault(); e.stopImmediatePropagation();
    const by = e.submitter;
    ask(m[2].replace(/\\n/g, '\n').replace(/\\(['"])/g, '$1'), () => {
      el.removeAttribute(attr);
      if (type === 'submit') el.requestSubmit(by); else el.click();
      el.setAttribute(attr, code);
    });
  }, true);
}
intercept('submit', 'onsubmit'); intercept('click', 'onclick');

// Skeleton saat pindah halaman
let timer, skel;
const clear = () => { clearTimeout(timer); skel?.remove(); };
addEventListener('pageshow', clear);
window.addEventListener('click', e => {
  const a = e.target.closest?.('a[href]');
  if (!a || e.defaultPrevented || e.button || e.ctrlKey || e.metaKey || e.shiftKey || a.target || a.download) return;
  const u = new URL(a.href, location.href);
  if (u.origin !== location.origin || u.hash || /export|download|pdf|excel|csv|print|qr/i.test(u.href)) return;
  clear();
  timer = setTimeout(() => {
    const r = (document.querySelector('main') || document.body).getBoundingClientRect();
    skel = make('div', 'ux-skel'); skel.innerHTML = '<i></i><i></i><i></i><i></i><i></i>';
    Object.assign(skel.style, { left: r.left + 'px', top: '0', width: r.width + 'px', height: '100%' });
    document.body.appendChild(skel); timer = setTimeout(clear, 6000);
  }, 250);
});

// Preview unggah: seret-lepas dan hapus satu per satu
$$('input[type=file][accept*="image"]').forEach(input => {
  const zone = input.parentElement, prev = make('div', 'ux-prev');
  input.after(prev);
  const set = files => { const dt = new DataTransfer(); files.forEach(f => dt.items.add(f)); input.files = dt.files; input.dispatchEvent(new Event('change', { bubbles: true })); };
  input.addEventListener('change', () => {
    $$('img', prev).forEach(i => URL.revokeObjectURL(i.src)); prev.textContent = '';
    [...input.files].forEach((f, i) => {
      const item = make('div'), img = make('img'), x = make('button', '', '×');
      img.src = URL.createObjectURL(f); img.alt = f.name; img.dataset.popup = '';
      x.type = 'button'; x.setAttribute('aria-label', 'Hapus ' + f.name);
      x.onclick = e => { e.stopPropagation(); set([...input.files].filter((_, n) => n !== i)); };
      item.append(img, x); prev.append(item);
    });
  });
  zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('ux-over'); });
  zone.addEventListener('dragleave', () => zone.classList.remove('ux-over'));
  zone.addEventListener('drop', e => {
    e.preventDefault(); zone.classList.remove('ux-over');
    const f = [...e.dataTransfer.files].filter(f => /^image\/(jpeg|png|webp)$/.test(f.type));
    if (f.length) set(input.multiple ? [...input.files, ...f] : [f[0]]);
  });
});

// Pencarian menu Ctrl+K
addEventListener('keydown', e => {
  if (!(e.ctrlKey || e.metaKey) || e.key.toLowerCase() !== 'k') return;
  e.preventDefault();
  if (document.querySelector('.ux-veil')) return;
  const links = [...new Map($$('aside a[href]').filter(a => a.textContent.trim() && !a.getAttribute('href').startsWith('#')).map(a => [a.href, a.textContent.trim().replace(/\s+/g, ' ')]))];
  const veil = make('div', 'ux-veil'), box = make('div', 'ux-box'), q = make('input'), list = make('div');
  let on = 0;
  const mark = () => [...list.children].forEach((a, i) => a.classList.toggle('on', i === on));
  const draw = () => { list.textContent = ''; on = 0; links.filter(([, n]) => n.toLowerCase().includes(q.value.toLowerCase())).slice(0, 8).forEach(([h, n]) => { const a = make('a', '', n); a.href = h; list.append(a); }); mark(); };
  q.placeholder = 'Cari menu…'; q.oninput = draw;
  veil.onkeydown = k => {
    const n = list.children.length;
    if (k.key === 'Escape') veil.remove();
    if (n && (k.key === 'ArrowDown' || k.key === 'ArrowUp')) { k.preventDefault(); on = (on + (k.key === 'ArrowDown' ? 1 : n - 1)) % n; mark(); }
    if (k.key === 'Enter') list.children[on]?.click();
  };
  veil.onclick = c => { if (c.target === veil) veil.remove(); };
  box.append(q, list); veil.append(box); document.body.append(veil); draw(); q.focus();
});

// Angka dashboard berhitung naik
if (!still && /dashboard|director/.test(location.pathname)) $$('main .bg-white *').forEach(el => {
  const text = el.textContent, num = text.trim();
  if (el.children.length || !/^\d{1,3}(\.?\d{3})*$/.test(num) || parseFloat(getComputedStyle(el).fontSize) < 22) return;
  const end = Number(num.replace(/\./g, '')), t0 = performance.now();
  const step = t => { const p = Math.min(1, Math.max(0, (t - t0) / 900)); el.textContent = p < 1 ? Math.round(end * (1 - (1 - p) ** 3)).toLocaleString('id-ID') : text; if (p < 1) requestAnimationFrame(step); };
  requestAnimationFrame(step);
});
})();

// Lapor pakai suara pada kolom deskripsi kerusakan
(() => {
  const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  const area = location.pathname.includes('/reports') && document.querySelector('textarea#description');
  if (!SR || !area) return;
  const btn = document.createElement('button');
  const label = '🎤 Isi pakai suara';
  btn.type = 'button'; btn.textContent = label;
  btn.style.cssText = 'margin-top:8px;padding:10px 16px;border-radius:10px;background:#2563eb;color:#fff;font-weight:600';
  area.after(btn);
  let rec;
  btn.onclick = () => {
    if (rec) return rec.stop();
    rec = new SR();
    rec.lang = 'id-ID'; rec.continuous = true;
    rec.onresult = e => {
      for (let i = e.resultIndex; i < e.results.length; i++) {
        if (!e.results[i].isFinal) continue;
        const text = (area.value + ' ' + e.results[i][0].transcript.trim()).trim();
        area.value = text.slice(0, area.maxLength > 0 ? area.maxLength : text.length);
        area.dispatchEvent(new Event('input', { bubbles: true }));
      }
    };
    rec.onerror = e => { if (e.error !== 'aborted') alert(e.error === 'not-allowed' ? 'Izinkan akses mikrofon di browser.' : 'Suara tidak bisa direkam (' + e.error + ').'); };
    rec.onend = () => { rec = null; btn.textContent = label; };
    rec.start();
    btn.textContent = '⏹ Berhenti merekam';
  };
})();
