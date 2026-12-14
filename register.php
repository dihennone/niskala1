<?php
session_start();
require_once 'config.php';

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$pesan = '';
$sukses = false;
$user = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim((string) ($_POST['tuser'] ?? ''));
    $pass = (string) ($_POST['tpass'] ?? '');
    $ulang = (string) ($_POST['tulang'] ?? '');

    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        $pesan = 'Sesi form tidak valid, muat ulang halaman.';
    } elseif (!preg_match('/\A[A-Za-z0-9_]{3,30}\z/', $user)) {
        
        $pesan = 'Username 3-30 karakter: huruf, angka, atau garis bawah.';
    } elseif (strlen($pass) < 8) {
        $pesan = 'Password minimal 8 karakter.';
    } elseif ($pass !== $ulang) {
        $pesan = 'Ulangi password salah.';
    } else {
        $db = new Database();
        if ($db->countWhere('users', ['user' => $user]) > 0) {
            $pesan = 'Username sudah dipakai.';
        } elseif ($db->insert('users', [
            'user' => $user,
            'pass' => password_hash($pass, PASSWORD_DEFAULT),
            'role' => 'user'
        ])) {
            $sukses = true;
            $pesan = 'Pendaftaran berhasil.';
        } else {
            $pesan = 'Pendaftaran gagal, coba lagi.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar - Niskala</title>
  <link rel="stylesheet" href="assets/css/niskala.css">
</head>
<body>
  <main class="jendela">
    <div class="judul">daftar</div>
    <div class="isi">
      <h1>buat <span>akun</span></h1>
      <?php if ($pesan !== ''): ?><div class="pesan"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <input type="text" name="tuser" placeholder="Username" value="<?= $sukses ? '' : htmlspecialchars($user) ?>" required>
        <input type="password" name="tpass" placeholder="Password (min. 8 karakter)" required>
        <input type="password" name="tulang" placeholder="Ulangi password" required>
        <button type="submit" class="tombol">Daftar</button>
      </form>
      <p><a href="index.php">Sudah punya akun? Masuk</a></p>
    </div>
  </main>
  <script src="assets/js/niskala.js"></script>
</body>
</html>
