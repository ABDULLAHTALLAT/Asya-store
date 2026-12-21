const box = document.getElementById('box');
const list = [...document.querySelectorAll('.p-thumbs img')].map((i) => i.src);
let at = 0;
const show = (n) => { at = (n + list.length) % list.length; box.querySelector('img').src = list[at]; };
document.querySelectorAll('[data-i]').forEach((b) => (b.onclick = () => { show(Number(b.dataset.i)); box.showModal(); }));
box.querySelectorAll('[data-go]').forEach((b) => (b.onclick = () => (b.dataset.go === 'close' ? box.close() : show(at + Number(b.dataset.go)))));
