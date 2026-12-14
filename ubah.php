<?php
require 'auth.php';

function q($teks) { return str_replace(['\\', "'"], ['\\\\', "\\'"], $teks); }

$id = (int) ($_GET['id'] ?? 0);
$r = $db->get('referensi', ['id' => $id, 'user_id' => $uid]);
if (!$r) {
    header('Location: album.php');
    exit;
}
$pesan = '';

if ($post && ($_POST['aksi'] ?? '') === 'hapus') {
    if ($db->del('referensi', ['id' => $id, 'user_id' => $uid])) {
        $path = __DIR__ . '/uploads/' . basename($r['file_gambar']);
        if (is_file($path)) unlink($path);
    }
    header('Location: album.php');
    exit;
}

if ($post && ($_POST['aksi'] ?? '') === 'simpan') {
    $judul = trim((string) ($_POST['judul'] ?? ''));
    $catatan = trim((string) ($_POST['catatan'] ?? ''));
    $album = [];
    foreach ((array) ($_POST['album'] ?? []) as $a) {
        if ($db->get('kategori', ['id' => (int) $a, 'user_id' => $uid])) {
            $album[(int) $a] = (int) $a;
        }
    }
    if ($judul === '' || mb_strlen($judul) > 100 || !$album) {
        $pesan = 'Isi judul (maks. 100 karakter) dan pilih minimal satu album.';
    } elseif (!$db->save('referensi',
        ['judul' => q($judul), 'catatan' => q($catatan)],
        ['id' => $id, 'user_id' => $uid])) {
        $pesan = 'Perubahan gagal disimpan.';
    } else {
        $db->del('referensi_album', ['referensi_id' => $id]);
        foreach ($album as $a) {
            $db->insert('referensi_album', ['referensi_id' => $id, 'kategori_id' => $a]);
        }
        header('Location: album.php?id=' . reset($album));
        exit;
    }
}

$dipilih = array_column($db->getWhere('referensi_album', ['referensi_id' => $id]), 'kategori_id');

atas('ubah referensi');
if ($pesan) echo '<div class="pesan">' . e($pesan) . '</div>';
?>
<img src="uploads/<?= e($r['file_gambar']) ?>" alt="<?= e($r['judul']) ?>" style="max-width:100%;max-height:240px;margin-bottom:16px">
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <input type="hidden" name="aksi" value="simpan">
  <input name="judul" value="<?= e($r['judul']) ?>" maxlength="100" required>
  <p>Album:</p>
  <?php foreach ($db->getWhere('kategori', ['user_id' => $uid]) as $k): ?>
    <label>
      <input type="checkbox" name="album[]" value="<?= (int) $k['id'] ?>" style="width:auto"
        <?= in_array($k['id'], $dipilih) ? 'checked' : '' ?>>
      <?= e($k['nama']) ?>
    </label>
  <?php endforeach; ?>
  <input name="catatan" value="<?= e($r['catatan']) ?>" placeholder="Catatan">
  <button class="tombol">Simpan</button>
</form>
<form method="post" style="margin-top:12px">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <input type="hidden" name="aksi" value="hapus">
  <button class="tombol" style="background:#3E2C23" onclick="return confirm('Hapus referensi ini?')">Hapus</button>
</form>
<?php bawah(); ?>