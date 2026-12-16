<?php
session_start();

// Kosongkan semua data sesi
$_SESSION = [];

// Hapus cookie sesi di browser
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// Hancurkan sesi di server
session_destroy();

// Arahkan ke halaman login
header('Location: login.php?status=logout');
exit;