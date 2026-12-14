const kotak = document.createElement('dialog');
kotak.style.cssText = 'padding:10px;border:2px solid #3E2C23;border-radius:10px;background:#FFFBF1;cursor:zoom-out';
const besar = document.createElement('img');
besar.style.cssText = 'display:block;max-width:88vw;max-height:85vh';
kotak.appendChild(besar);
document.body.appendChild(kotak);
kotak.onclick = () => kotak.close();

document.querySelectorAll('.galeri img').forEach(g => {
  g.style.cursor = 'zoom-in';
  g.addEventListener('click', () => {
    besar.src = g.src;
    besar.alt = g.alt;
    kotak.showModal();
    if (typeof pop === 'function') pop();
  });
});
