<?php
require 'auth.php';
atas('meja kerja');
?>
<img class="hias kiri" src="assets/img/hias-kiri.png" alt="">
<img class="hias kanan" src="assets/img/hias-kanan.png" alt="">
<h1>halo! <span><?= e($_SESSION['user']) ?></span></h1>
<p><i>Mengubah Imajinasi, Menjadi Karya.</i></p>
<div class="ikon">
  <a href="album.php">album</a>
  <a href="unggah.php">unggah</a>
  <?php if (in_array($_SESSION['role'] ?? '', ['admin', 'superadmin'])): ?>
  <a href="admin.php">admin</a>
  <?php endif; ?>
  <a href="cari.php">cari</a>
  <a href="cari.php?favorit=1">favorit</a>
</div>
<a href="logout.php" class="tombol">Keluar</a>
</div></main><script src="assets/js/niskala.js"></script></body></html>
