// Wrapped in a function so its names never clash with asya.js
(() => {
const box = document.getElementById('box');
if (!box) return;
const list = [...box.querySelectorAll('.box-strip img')].map((i) => i.src);
const bigImg = box.querySelector('img');
const mainBtn = document.querySelector('[data-main]');
const mainImg = mainBtn ? mainBtn.querySelector('img') : null;
let at = 0;
const show = (n) => { at = (n + list.length) % list.length; bigImg.classList.remove('z'); bigImg.src = list[at]; };
// Thumbnails choose the big photo; the photos also change by themselves every few seconds
const thumbs = [...document.querySelectorAll('[data-t]')];
const select = (i) => {
  at = (i + list.length) % list.length;
  if (mainImg) mainImg.src = list[at];
  thumbs.forEach((t, k) => t.classList.toggle('on', k === at));
};
let timer = null;
const stop = () => { clearInterval(timer); timer = null; };
const play = () => {
  stop();
  if (list.length > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => select(at + 1), 3500);
};
thumbs.forEach((b) => (b.onclick = () => { select(Number(b.dataset.t)); play(); }));
document.addEventListener('visibilitychange', () => (document.hidden ? stop() : play()));
box.addEventListener('close', () => { select(at); play(); });
play();
if (mainBtn) {
  mainBtn.onclick = () => { stop(); show(at); box.showModal(); };
  // Pause while the mouse is on the photo (zooming), continue when it leaves
  mainBtn.addEventListener('mouseenter', stop);
  mainBtn.addEventListener('mouseleave', play);
  // Zoom follows the mouse (desktop hover)
  mainBtn.addEventListener('mousemove', (e) => {
    const r = mainBtn.getBoundingClientRect();
    mainBtn.style.setProperty('--zx', ((e.clientX - r.left) / r.width * 100) + '%');
    mainBtn.style.setProperty('--zy', ((e.clientY - r.top) / r.height * 100) + '%');
  });
}
// Tap the photo inside the lightbox to zoom in or out
bigImg.addEventListener('click', (e) => {
  const r = bigImg.getBoundingClientRect();
  bigImg.style.setProperty('--zx', ((e.clientX - r.left) / r.width * 100) + '%');
  bigImg.style.setProperty('--zy', ((e.clientY - r.top) / r.height * 100) + '%');
  bigImg.classList.toggle('z');
});
box.querySelectorAll('[data-go]').forEach((b) => (b.onclick = () => (b.dataset.go === 'close' ? box.close() : show(at + Number(b.dataset.go)))));

// الصورة المعروضة في الجاليري بتتحدد في الشريط اللي تحت
const strip = [...box.querySelectorAll('.box-strip img')];
const mark = () => strip.forEach((img, i) => img.classList.toggle('on', i === at));
strip.forEach((img, i) => (img.onclick = () => { show(i); mark(); }));
document.querySelectorAll('[data-main], [data-go]').forEach((b) => b.addEventListener('click', mark));
// أسهم الكيبورد للتنقل بين الصور
box.addEventListener('keydown', (e) => {
  if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') { show(at + (e.key === 'ArrowRight' ? 1 : -1)); mark(); }
});
// زرار + و - للكمية (من 1 لـ 10)
document.querySelectorAll('[data-step]').forEach((b) => (b.onclick = () => {
  const q = document.querySelector('.p-qty input');
  q.value = Math.min(10, Math.max(1, Number(q.value) + Number(b.dataset.step)));
}));
// أسهم المنتجات المشابهة
document.querySelectorAll('[data-slide]').forEach((b) => (b.onclick = () => {
  document.querySelector('.p-track').scrollBy({ left: Number(b.dataset.slide) * 300, behavior: 'smooth' });
}));
})();
