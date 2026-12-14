<?php
require 'auth.php';

if ($post && ($_POST['aksi'] ?? '') === 'favorit') {
    $id = (int) ($_POST['id'] ?? 0);
    $r = $db->get('referensi', ['id' => $id, 'user_id' => $uid]);
    if ($r) {
        $db->save('referensi',
            ['favorit' => $r['favorit'] ? 0 : 1],
            ['id' => $id, 'user_id' => $uid]);
    }
    header('Location: cari.php?' . ($_SERVER['QUERY_STRING'] ?? ''));
    exit;
}

$kata = trim((string) ($_GET['q'] ?? ''));
$hanyaFavorit = isset($_GET['favorit']);

$hasil = [];
foreach ($db->sql("SELECT * FROM referensi WHERE user_id = $uid ORDER BY id DESC") as $r) {
    if ($hanyaFavorit && !$r['favorit']) continue;
    if ($kata !== '' && mb_stripos($r['judul'] . ' ' . $r['catatan'], $kata) === false) continue;
    $hasil[] = $r;
}

atas($hanyaFavorit ? 'favorit' : 'cari referensi');
?>
<form method="get">
  <input name="q" value="<?= e($kata) ?>" placeholder="Cari judul atau catatan">
  <p><label><input type="checkbox" name="favorit" value="1" style="width:auto"
    <?= $hanyaFavorit ? 'checked' : '' ?>> Favorit </label></p>
  <button class="tombol">Cari</button>
</form>
<p><?= count($hasil) ?> referensi ditemukan.</p>
<div class="galeri">
<?php foreach ($hasil as $r): ?>
  <figure>
    <img src="uploads/<?= e($r['file_gambar']) ?>" alt="<?= e($r['judul']) ?>">
    <figcaption>
      <?= e($r['judul']) ?><br>
      <a href="ubah.php?id=<?= (int) $r['id'] ?>">ubah / hapus</a>
      <form method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <input type="hidden" name="aksi" value="favorit">
        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
        <button class="tombol"><?= $r['favorit'] ? '★ Favorit' : '☆ Jadiin favorit' ?></button>
      </form>
    </figcaption>
  </figure>
<?php endforeach; ?>
</div>
<?php
bawah();
echo '<script src="assets/js/zoom.js"></script>';