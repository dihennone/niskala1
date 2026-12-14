const daftarAlbum = document.querySelector('.ikon');

if (daftarAlbum) {
  const kotakCari = document.createElement('input');
  kotakCari.type = 'search';
  kotakCari.placeholder = 'Cari album...';
  kotakCari.style.marginTop = '24px';
  daftarAlbum.before(kotakCari);

  const kosong = document.createElement('p');
  kosong.textContent = 'Album tidak ditemukan.';
  kosong.hidden = true;
  daftarAlbum.after(kosong);

  kotakCari.addEventListener('input', () => {
    const kata = kotakCari.value.trim().toLowerCase();
    let jumlah = 0;
    daftarAlbum.querySelectorAll('a').forEach(album => {
      const cocok = album.textContent.toLowerCase().includes(kata);
      album.style.display = cocok ? '' : 'none';
      if (cocok) jumlah++;
    });
    kosong.hidden = kata === '' || jumlah > 0;
  });
}