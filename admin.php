<?php
require 'auth.php';

$saya = $db->get('users', ['id' => $uid]);
$role = $saya['role'] ?? 'user';
if (!in_array($role, ['admin', 'superadmin'])) {
    header('Location: dashboard.php');
    exit;
}
$pesan = '';

if ($post) {
    $target = (int) ($_POST['id'] ?? 0);
    $t = $db->get('users', ['id' => $target]);
    $aksi = $_POST['aksi'] ?? '';

    if (!$t || $target === $uid) {
        $pesan = 'Aksi tidak diizinkan.';
    } elseif ($aksi === 'hapus') {
        $boleh = $t['role'] === 'user' || ($role === 'superadmin' && $t['role'] === 'admin');
        if ($boleh) {
            foreach ($db->getWhere('referensi', ['user_id' => $target]) as $r) {
                @unlink(__DIR__ . '/uploads/' . basename($r['file_gambar']));
            }
            $db->del('users', ['id' => $target]);
            $pesan = 'Akun ' . $t['user'] . ' dihapus.';
        } else {
            $pesan = 'Aksi tidak diizinkan.';
        }
    } elseif ($aksi === 'jadikan_admin' && $role === 'superadmin' && $t['role'] === 'user') {
        $db->save('users', ['role' => 'admin'], ['id' => $target]);
        $pesan = $t['user'] . ' sekarang admin.';
    } elseif ($aksi === 'cabut_admin' && $role === 'superadmin' && $t['role'] === 'admin') {
        $db->save('users', ['role' => 'user'], ['id' => $target]);
        $pesan = 'Hak admin ' . $t['user'] . ' dicabut.';
    } else {
        $pesan = 'Aksi tidak diizinkan.';
    }
}

atas('panel admin');
if ($pesan) echo '<div class="pesan">' . e($pesan) . '</div>';

function tombolAksi($id, $aksi, $teks, $tanya = '') {
    $cf = $tanya ? ' onclick="return confirm(\'' . $tanya . '\')"' : '';
    return '<form method="post" style="display:inline">'
        . '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'
        . '<input type="hidden" name="id" value="' . (int) $id . '">'
        . '<input type="hidden" name="aksi" value="' . $aksi . '">'
        . '<button class="tombol"' . $cf . '>' . $teks . '</button></form> ';
}

foreach ($db->show('users') as $u) {
    echo '<p><b>' . e($u['user']) . '</b> (' . e($u['role']) . ') ';
    if ($u['id'] != $uid && $u['role'] !== 'superadmin') {
        if ($role === 'superadmin' && $u['role'] === 'user') echo tombolAksi($u['id'], 'jadikan_admin', 'Jadikan admin');
        if ($role === 'superadmin' && $u['role'] === 'admin') echo tombolAksi($u['id'], 'cabut_admin', 'Cabut admin');
        if ($u['role'] === 'user' || $role === 'superadmin')
            echo tombolAksi($u['id'], 'hapus', 'Hapus', 'Hapus akun ini beserta semua gambarnya?');
    }
    echo '</p>';
}
bawah();
