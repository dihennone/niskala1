<?php
session_start();
error_reporting(E_ALL & ~E_WARNING & ~E_DEPRECATED);
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
require_once 'config.php';
$db = new Database();
$uid = (int) $_SESSION['user_id'];
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
$post = $_SERVER['REQUEST_METHOD'] === 'POST'
    && hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''));

function e($teks) { return htmlspecialchars((string) $teks); }

function atas($judul) {
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($judul) . ' - Niskala</title>'
       . '<link rel="stylesheet" href="assets/css/niskala.css"><link rel="stylesheet" href="assets/css/tambahan.css">'
       . '</head><body><main class="jendela lebar"><div class="judul">' . e($judul)
       . '</div><div class="isi">';
}
function bawah() {
    echo '<p><a href="dashboard.php">Kembali ke meja kerja</a></p></div></main>'
       . '<script src="assets/js/niskala.js"></script></body></html>';
}
