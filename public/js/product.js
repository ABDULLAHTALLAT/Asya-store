// Wrapped in a function so its names never clash with asya.js
(() => {
const box = document.getElementById('box');
if (!box) return;
const list = [...document.querySelectorAll('.p-thumbs img')].map((i) => i.src);
let at = 0;
const show = (n) => { at = (n + list.length) % list.length; box.querySelector('img').src = list[at]; };
document.querySelectorAll('[data-i]').forEach((b) => (b.onclick = () => { show(Number(b.dataset.i)); box.showModal(); }));
box.querySelectorAll('[data-go]').forEach((b) => (b.onclick = () => (b.dataset.go === 'close' ? box.close() : show(at + Number(b.dataset.go)))));

// الصورة المعروضة في الجاليري بتتحدد في الشريط اللي تحت
const strip = [...box.querySelectorAll('.box-strip img')];
const mark = () => strip.forEach((img, i) => img.classList.toggle('on', i === at));
strip.forEach((img, i) => (img.onclick = () => { show(i); mark(); }));
document.querySelectorAll('[data-i], [data-go]').forEach((b) => b.addEventListener('click', mark));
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
