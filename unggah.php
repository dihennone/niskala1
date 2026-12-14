<?php
require 'auth.php';
$pesan = '';
if ($post) {
    $judul = trim((string) ($_POST['judul'] ?? ''));
    $album = [];
    foreach ((array) ($_POST['album'] ?? []) as $a) {
        if ($db->get('kategori', ['id' => (int) $a, 'user_id' => $uid])) {
            $album[(int) $a] = (int) $a;
        }
    }
    $file = $_FILES['gambar'] ?? null;
    $jenis = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    if ($judul === '' || mb_strlen($judul) > 100 || !$album) {
        $pesan = 'Isi judul (maks. 100 karakter) dan pilih minimal satu album.';
    } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        $pesan = 'Gambar gagal diunggah. Ukuran maksimal 5 MB.';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $nama = isset($jenis[$mime]) ? bin2hex(random_bytes(16)) . '.' . $jenis[$mime] : '';
        if (!$nama) {
            $pesan = 'Hanya JPG, PNG, WEBP, atau GIF.';
        } elseif (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $nama)) {
            $pesan = 'File tidak bisa disimpan di folder uploads.';
        } elseif ($db->insert('referensi', [
            'user_id' => $uid,
            'judul' => $judul,
            'file_gambar' => $nama,
            'catatan' => trim((string) ($_POST['catatan'] ?? ''))
        ])) {
            $baru = $db->get('referensi', ['file_gambar' => $nama]);
            foreach ($album as $a) {
                $db->insert('referensi_album', ['referensi_id' => $baru['id'], 'kategori_id' => $a]);
            }
            header('Location: album.php?id=' . reset($album));
            exit;
        } else {
            unlink(__DIR__ . '/uploads/' . $nama);
            $pesan = 'Data gagal disimpan.';
        }
    }
}
$daftar = $db->getWhere('kategori', ['user_id' => $uid]);
atas('unggah');
if ($pesan) echo '<div class="pesan">' . e($pesan) . '</div>';
if (!$daftar) {
    echo '<p>Belum ada album. <a href="album.php">Buat album dulu</a>.</p>';
} else { ?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
  <input name="judul" placeholder="Judul referensi" maxlength="100" required>
  <p>Masukkan ke album:</p>
  <?php foreach ($daftar as $k): ?>
    <label style="display:block;margin-bottom:8px">
      <input type="checkbox" name="album[]" value="<?= (int) $k['id'] ?>" style="width:auto">
      <?= e($k['nama']) ?>
    </label>
  <?php endforeach; ?>
  <input type="file" name="gambar" accept="image/*" required>
  <input name="catatan" placeholder="Catatan (boleh kosong)">
  <button class="tombol">Unggah</button>
</form>
<?php }
bawah();
