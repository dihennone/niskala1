<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim((string) ($_POST['tuser'] ?? ''));
    $pass = (string) ($_POST['tpass'] ?? '');
    $pesan = 'Username atau password salah.';

    if (hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))
        && preg_match('/\A[A-Za-z0-9_]{3,30}\z/', $user)) {
        $db = new Database();
        $d = $db->get('users', ['user' => $user]);
        if ($d && password_verify($pass, $d['pass'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $d['id'];
            $_SESSION['user'] = $d['user'];
            $_SESSION['role'] = $d['role'];
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk - Niskala</title>
  <link rel="stylesheet" href="assets/css/niskala.css">
</head>
<body>
  <main class="jendela">
    <div class="judul">masuk</div>
    <div class="isi">
      <h1>halo! <span>Niskala</span></h1>
      <?php if ($pesan !== ''): ?><div class="pesan"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <input type="text" name="tuser" placeholder="Username" required>
        <input type="password" name="tpass" placeholder="Password" required>
        <button type="submit" class="tombol">Masuk</button>
      </form>
      <p><a href="register.php">Mendaftar baru</a></p>
    </div>
  </main>
  <script src="assets/js/niskala.js"></script>
</body>
</html>
