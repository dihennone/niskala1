<?php
require 'auth.php';

function q($teks) { return str_replace(['\\', "'"], ['\\\\', "\\'"], $teks); }

$id = (int) ($_GET['id'] ?? 0);
$album = $db->get('kategori', ['id' => $id, 'user_id' => $uid]);
if (!$album) {
    header('Location: album.php');
    exit;
}
$pesan = '';

if ($post && ($_POST['aksi'] ?? '') === 'hapus') {
    $db->del('kategori', ['id' => $id, 'user_id' => $uid]);
    header('Location: album.php');
    exit;
}

if ($post && ($_POST['aksi'] ?? '') === 'simpan') {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    if ($nama === '' || mb_strlen($nama) > 50) {
        $pesan = 'Nama album 1-50 karakter.';
    } elseif (!$db->save('kategori', ['nama' => q($nama)], ['id' => $id, 'user_id' => $uid])) {
        $pesan = 'Gagal. Mungkin nama album itu udah ada.';
    } else {
        header('Location: album.php?id=' . $id);
        exit;
    }
}

atas('ubah album');
if ($pesan) echo '<div class="pesan">' . e($pesan) . '</div>';
?>
<form method="post">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <input type="hidden" name="aksi" value="simpan">
  <input name="nama" value="<?= e($album['nama']) ?>" maxlength="50" required>
  <button class="tombol">Simpan nama</button>
</form>
<form method="post" style="margin-top:12px">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <input type="hidden" name="aksi" value="hapus">
  <button class="tombol" style="background:#3E2C23"
    onclick="return confirm('Hapus album ini? Gambarnya tetap tersimpan.')">Hapus album</button>
</form>
<p><a href="album.php?id=<?= $id ?>">Batal</a></p>
<?php bawah(); ?>