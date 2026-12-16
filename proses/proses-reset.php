<?php
require_once __DIR__ . '/../includes/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Hanya terima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// Ambil data dari form reset password
$token      = $_POST['token'] ?? '';
$password   = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

// Cek format token
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    header('Location: ../forgot-password.php?status=gagal');
    exit;
}

// Cek panjang password
if (strlen($password) < 6) {
    header('Location: ../reset-password.php?token=' . $token . '&status=pw_pendek');
    exit;
}

// Cek konfirmasi password
if ($password !== $konfirmasi) {
    header('Location: ../reset-password.php?token=' . $token . '&status=pw_beda');
    exit;
}

// Simpan password baru dan hapus token reset
try {
    $token_hash = hash('sha256', $token);
    $hash       = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE users SET password = ?, reset_token = NULL, reset_expired = NULL
         WHERE reset_token = ? AND reset_expired > NOW()"
    );
    mysqli_stmt_bind_param($stmt, 'ss', $hash, $token_hash);
    mysqli_stmt_execute($stmt);

    $berhasil = mysqli_stmt_affected_rows($stmt) === 1;
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    error_log('Reset password gagal: ' . $e->getMessage());
    $berhasil = false;
}

// Kalau gagal, kembali ke halaman lupa password
if (!$berhasil) {
    header('Location: ../forgot-password.php?status=gagal');
    exit;
}

// Berhasil, arahkan ke login
header('Location: ../login.php?status=reset_sukses');
exit;