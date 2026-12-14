<?php
require 'auth.php';
$pesan = '';
if ($post) {
    $judul = trim((string) ($_POST['judul'] ?? ''));
    $album = $db->get('kategori', ['id' => (int) ($_POST['album'] ?? 0), 'user_id' => $uid]);
    $file = $_FILES['gambar'] ?? null;
    $jenis = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    if ($judul === '' || mb_strlen($judul) > 100 || !$album) {
        $pesan = 'Isi judul (maks. 100 karakter) dan pilih album.';
    } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        $pesan = 'Gambar gagal diunggah. Ukuran maksimal 2 MB.';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $nama = isset($jenis[$mime]) ? bin2hex(random_bytes(16)) . '.' . $jenis[$mime] : '';
        if (!$nama) {
            $pesan = 'Hanya JPG, PNG, WEBP, atau GIF.';
        } elseif (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $nama)) {
            $pesan = 'File tidak bisa disimpan di folder uploads.';
        } elseif ($db->insert('referensi', [
            'user_id' => $uid,
            'kategori_id' => $album['id'],
            'judul' => $judul,
            'file_gambar' => $nama,
            'catatan' => trim((string) ($_POST['catatan'] ?? ''))
        ])) {
            header('Location: album.php?id=' . (int) $album['id']);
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
  <select name="album" required>
    <?php foreach ($daftar as $k): ?>
      <option value="<?= (int) $k['id'] ?>"><?= e($k['nama']) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="file" name="gambar" accept="image/*" required>
  <input name="catatan" placeholder="Catatan (boleh kosong)">
  <button class="tombol">Unggah</button>
</form>
<?php }
bawah();
