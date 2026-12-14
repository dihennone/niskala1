<?php
require 'auth.php';
$pesan = '';
if ($post) {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    if ($nama === '' || mb_strlen($nama) > 50) {
        $pesan = 'Nama album 1-50 karakter.';
    } elseif (!$db->insert('kategori', ['user_id' => $uid, 'nama' => $nama])) {
        $pesan = 'Gagal. Mungkin nama album itu sudah ada.';
    }
}
$id = (int) ($_GET['id'] ?? 0);
$album = $id ? $db->get('kategori', ['id' => $id, 'user_id' => $uid]) : false;

atas($album ? 'album: ' . $album['nama'] : 'album');
if ($album) {
    $data = $db->sql("SELECT r.* FROM referensi r
        JOIN referensi_album ra ON ra.referensi_id = r.id
        WHERE ra.kategori_id = $id AND r.user_id = $uid
        ORDER BY r.id DESC");
    echo '<div class="galeri">';
    foreach ($data as $r) {
        echo '<figure><img src="uploads/' . e($r['file_gambar']) . '" alt="' . e($r['judul']) . '">'
           . '<figcaption>' . e($r['judul']) . '<br><a href="ubah.php?id=' . (int) $r['id'] . '">ubah / hapus</a></figcaption></figure>';
    }
    echo '</div>';
    if (!$data) echo '<p>Album ini masih kosong.</p>';
    echo '<p><a href="ubah-album.php?id=' . $id . '">ubah / hapus album</a></p>';
    echo '<p><a href="album.php">Semua album</a></p>';
} else {
    if ($pesan) echo '<div class="pesan">' . e($pesan) . '</div>';
    echo '<form method="post"><input type="hidden" name="token" value="' . $_SESSION['token'] . '">'
       . '<input name="nama" placeholder="Nama album baru, mis. Studi Tangan" maxlength="50" required>'
       . '<button class="tombol">Buat album</button></form><div class="ikon">';
    foreach ($db->getWhere('kategori', ['user_id' => $uid]) as $k) {
        echo '<a href="album.php?id=' . (int) $k['id'] . '">' . e($k['nama']) . '</a>';
    }
    echo '</div>';
}
bawah();
echo '<script src="assets/js/zoom.js"></script>';
echo '<script src="assets/js/cari-album.js"></script>';
