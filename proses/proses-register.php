<?php
require_once __DIR__ . '/../includes/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Fungsi untuk kembali ke halaman register dengan membawa status
function kembali(string $status): void
{
    header('Location: ../register.php?status=' . $status);
    exit;
}

// Hanya terima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembali('gagal');
}

// Ambil data dari form register
$nama       = trim($_POST['nama_lengkap'] ?? '');
$email      = trim($_POST['email'] ?? '');
$password   = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

// Cek kolom wajib
if ($nama === '' || $email === '' || $password === '') {
    kembali('kosong');
}

// Cek panjang nama, panjang email, dan format email
if (mb_strlen($nama) > 100 || mb_strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    kembali('email_invalid');
}

// Cek panjang password
if (strlen($password) < 6) {
    kembali('pw_pendek');
}

// Cek konfirmasi password
if ($password !== $konfirmasi) {
    kembali('pw_beda');
}

try {
    // Cek email sudah dipakai atau belum
    $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($cek, 's', $email);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    $sudah_ada = mysqli_stmt_num_rows($cek) > 0;
    mysqli_stmt_close($cek);

    if ($sudah_ada) {
        kembali('email_ada');
    }

    // Simpan dengan password ter-hash
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $hash);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    // Kode 1062 = data duplikat (email sudah ada)
    error_log('Register gagal: ' . $e->getMessage());
    kembali($e->getCode() === 1062 ? 'email_ada' : 'gagal');
}

// Berhasil, arahkan ke login
header('Location: ../login.php?status=daftar_sukses');
exit;