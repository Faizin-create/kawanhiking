<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

// Hanya terima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// Ambil data dari form login
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$ingat    = isset($_POST['ingat']);

// Cek kolom wajib
if ($email === '' || $password === '') {
    header('Location: ../login.php?status=gagal');
    exit;
}

// Cari user berdasarkan email
$stmt = mysqli_prepare($koneksi, "SELECT id, nama_lengkap, email, password FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$user  = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

// Pesan dibuat sama untuk email tidak ditemukan / password salah
if (!$user || !password_verify($password, $user['password'])) {
    header('Location: ../login.php?status=gagal');
    exit;
}

// Login berhasil, simpan data user ke session
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['nama']    = $user['nama_lengkap'];
$_SESSION['email']   = $user['email'];

// Remember me: cookie sesi bertahan 30 hari
if ($ingat) {
    setcookie(session_name(), session_id(), [
        'expires'  => time() + 60 * 60 * 24 * 30,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Arahkan ke beranda
header('Location: ../index.php');
exit;