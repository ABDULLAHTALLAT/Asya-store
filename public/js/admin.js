// Sidebar: drawer on phones, collapsible on desktop (remembered)
const body = document.body;
const burger = document.getElementById('burger');
const veil = document.getElementById('veil');
const setOpen = (o) => { body.classList.toggle('open', o); burger && burger.setAttribute('aria-expanded', o); };
burger && burger.addEventListener('click', () => setOpen(!body.classList.contains('open')));
veil && veil.addEventListener('click', () => setOpen(false));
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
try { if (localStorage.getItem('asya-fold') === '1') body.classList.add('fold'); } catch (e) {}
const fold = document.getElementById('fold');
fold && fold.addEventListener('click', () => {
  body.classList.toggle('fold');
  try { localStorage.setItem('asya-fold', body.classList.contains('fold') ? '1' : '0'); } catch (e) {}
});

// Ask before anything destructive
document.addEventListener('submit', (e) => {
  const f = e.target;
  if (f.dataset.confirm && !confirm(f.dataset.confirm)) e.preventDefault();
});

// Product editor: recipe rows + live cost preview
const recipe = document.getElementById('recipe');
if (recipe) {
  const price = document.querySelector('[name=price]');
  const labor = document.querySelector('[name=labor_cost]');
  const tpl = document.getElementById('rrow-tpl');
  const fmt = (n) => (Math.round(n * 100) / 100).toLocaleString('en-US', { maximumFractionDigits: 2 });
  const calc = () => {
    let mats = 0;
    recipe.querySelectorAll('.rrow').forEach((row) => {
      const opt = row.querySelector('select').selectedOptions[0];
      const q = parseFloat(row.querySelector('input').value) || 0;
      const c = opt && opt.dataset.cost ? parseFloat(opt.dataset.cost) * q : 0;
      mats += c;
      row.querySelector('.cost').textContent = c ? fmt(c) + ' ج.م' : '';
      const u = row.querySelector('.unit'); if (u) u.textContent = opt && opt.dataset.unit ? opt.dataset.unit : '';
    });
    const l = parseFloat(labor.value) || 0, p = parseFloat(price.value) || 0;
    const cost = mats + l, profit = p - cost;
    const set = (id, v, cls) => { const el = document.getElementById(id); el.textContent = v; if (cls !== undefined) el.className = cls; };
    set('pv-mats', fmt(mats) + ' ج.م'); set('pv-labor', fmt(l) + ' ج.م'); set('pv-cost', fmt(cost) + ' ج.م');
    set('pv-price', fmt(p) + ' ج.م');
    set('pv-profit', fmt(profit) + ' ج.م', profit >= 0 ? 'pos' : 'neg');
    set('pv-margin', p > 0 ? fmt(profit / p * 100) + '%' : '-', profit >= 0 ? 'pos' : 'neg');
    set('pv-markup', cost > 0 ? fmt(profit / cost * 100) + '%' : '-');
  };
  const add = () => { recipe.append(tpl.content.cloneNode(true)); renumber(); calc(); };
  const renumber = () => recipe.querySelectorAll('.rrow').forEach((row, i) => {
    row.querySelector('select').name = `recipe[${i}][material_id]`;
    row.querySelector('input').name = `recipe[${i}][qty]`;
  });
  document.getElementById('add-row').addEventListener('click', add);
  recipe.addEventListener('input', calc);
  recipe.addEventListener('change', calc);
  recipe.addEventListener('click', (e) => { if (e.target.closest('.del')) { e.target.closest('.rrow').remove(); renumber(); calc(); } });
  [price, labor].forEach((el) => el.addEventListener('input', calc));
  renumber(); calc();
}

// Pricing calculator
const pc = document.getElementById('pricecalc');
if (pc) {
  const v = (n) => parseFloat(pc.querySelector(`[name=${n}]`).value) || 0;
  const fmt = (n) => (Math.round(n * 100) / 100).toLocaleString('en-US', { maximumFractionDigits: 2 });
  const out = (id, t, c) => { const el = document.getElementById(id); el.textContent = t; if (c !== undefined) el.className = c; };
  const run = () => {
    const fabric = v('meters') * v('meter_price') * (1 + v('waste') / 100);
    const cost = fabric + v('accessories') + v('labor') + v('packaging') + v('shipping') + v('ads');
    const margin = Math.min(95, v('margin'));
    const price = cost / (1 - margin / 100);
    const sell = v('sell') || Math.ceil(price / 5) * 5;
    const profit = sell - cost;
    const fixed = v('fixed');
    out('c-fabric', fmt(fabric) + ' ج.م'); out('c-cost', fmt(cost) + ' ج.م');
    out('c-price', fmt(price) + ' ج.م'); out('c-round', fmt(Math.ceil(price / 5) * 5) + ' ج.م');
    out('c-profit', fmt(profit) + ' ج.م', profit >= 0 ? 'pos' : 'neg');
    out('c-margin', sell > 0 ? fmt(profit / sell * 100) + '%' : '-', profit >= 0 ? 'pos' : 'neg');
    out('c-markup', cost > 0 ? fmt(profit / cost * 100) + '%' : '-');
    out('c-even', profit > 0 && fixed > 0 ? Math.ceil(fixed / profit) + ' قطعة' : (fixed > 0 ? 'غير ممكن بالسعر ده' : '-'));
    const n = v('batch');
    out('c-batch-cost', fmt(cost * n) + ' ج.م'); out('c-batch-rev', fmt(sell * n) + ' ج.م'); out('c-batch-profit', fmt(profit * n) + ' ج.م', profit >= 0 ? 'pos' : 'neg');
  };
  pc.addEventListener('input', run); run();
  document.querySelectorAll('[data-fill]').forEach((b) => b.addEventListener('click', () => { pc.querySelector('[name=meter_price]').value = b.dataset.fill; run(); }));
}

// Instant photo preview: shows the chosen picture before the form is saved
(() => {
  const main = document.getElementById('main-input');
  const extra = document.getElementById('extra-input');
  const show = (file) => URL.createObjectURL(file);
  if (main) main.addEventListener('change', () => {
    const img = document.getElementById('main-preview'), cap = document.getElementById('main-cap');
    if (!main.files[0]) return;
    img.src = show(main.files[0]); img.style.display = 'block'; cap.textContent = 'الصورة الجديدة (لسه ما اتحفظتش، دوس حفظ)';
  });
  if (extra) extra.addEventListener('change', () => {
    const box = document.getElementById('extra-preview'); box.innerHTML = '';
    [...extra.files].slice(0, 6).forEach((f) => {
      const fig = document.createElement('figure'), im = document.createElement('img');
      im.src = show(f); im.alt = ''; fig.append(im); box.append(fig);
    });
  });
})();
