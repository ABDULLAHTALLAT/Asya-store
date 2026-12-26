// Solid navbar after scrolling
const nav = document.getElementById('nav');
// (only on pages that have a hero)
if (nav && nav.hasAttribute('data-hero')) addEventListener('scroll', () => nav.classList.toggle('solid', scrollY > 60));

// Mobile menu toggle
const burgerBtn = document.getElementById('burger');
if (burgerBtn) burgerBtn.onclick = (e) => { const open = document.getElementById('menu').classList.toggle('open'); e.currentTarget.setAttribute('aria-expanded', open); };

// Slider logic (only on pages that have a slider)
(() => {
const slides = [...document.querySelectorAll('.slide')];
const dots = document.getElementById('dots');
if (!slides.length || !dots) return;
let cur = 0;

// Show one slide and highlight its dot
function show(n) {
  cur = (n + slides.length) % slides.length;
  slides.forEach((s, i) => s.classList.toggle('on', i === cur));
  [...dots.children].forEach((d, i) => d.classList.toggle('on', i === cur));
}

// Build the dots
slides.forEach((_, i) => { const d = document.createElement('i'); d.onclick = () => show(i); dots.append(d); });
show(0);

// Auto-advance every 6 seconds
setInterval(() => show(cur + 1), 6000);

})();

// Close the drawer with its button or the Escape key
function closeMenu() { const m = document.getElementById('menu'), b = document.getElementById('burger'); if (m) m.classList.remove('open'); if (b) b.setAttribute('aria-expanded', 'false'); }
const closeBtn = document.getElementById('close');
if (closeBtn) closeBtn.onclick = closeMenu;
addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(); });
