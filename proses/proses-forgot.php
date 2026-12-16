<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Hanya terima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../forgot-password.php');
    exit;
}

// Ambil dan cek format email
$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../forgot-password.php?status=gagal');
    exit;
}

try {
    // Cari user berdasarkan email
    $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($cek, 's', $email);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);
    $user  = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($cek);

    if ($user) {
        // Token acak; yang disimpan di database hanya hash-nya
        $token      = bin2hex(random_bytes(32));
        $token_hash = hash('sha256', $token);

        // Simpan hash token dan masa berlakunya (1 jam)
        $upd = mysqli_prepare(
            $koneksi,
            "UPDATE users SET reset_token = ?, reset_expired = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?"
        );
        mysqli_stmt_bind_param($upd, 'si', $token_hash, $user['id']);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);

        // MODE LOKAL: simpan link di session untuk ditampilkan.
        // Saat online, kirim link ini lewat email, jangan tampilkan.
        $_SESSION['link_reset'] = 'reset-password.php?token=' . $token;
    }
} catch (mysqli_sql_exception $e) {
    error_log('Forgot password gagal: ' . $e->getMessage());
    header('Location: ../forgot-password.php?status=gagal');
    exit;
}

// Respon sama baik email ada maupun tidak
header('Location: ../forgot-password.php?status=terkirim');
exit;