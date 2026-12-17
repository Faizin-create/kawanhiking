<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?status=harus_login');
    exit;
}

require_once __DIR__ . '/../includes/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$gunung  = (string) ($_POST['gunung'] ?? '');
$tanggal = (string) ($_POST['tanggal_berangkat'] ?? '');

function kembali($status, $gunung, $tanggal)
{
    header('Location: ../daftar-trip.php?' . http_build_query(compact('status', 'gunung', 'tanggal')));
    exit;
}

$token   = (string) ($_POST['csrf_token'] ?? '');
$nama    = trim((string) ($_POST['nama_lengkap'] ?? ''));
$email   = (string) ($_SESSION['email'] ?? '');   // selalu email akun
$wa      = trim((string) ($_POST['no_whatsapp'] ?? ''));
$jk      = (string) ($_POST['jenis_kelamin'] ?? '');
$jumlah  = (int) ($_POST['jumlah_peserta'] ?? 0);
$catatan = trim((string) ($_POST['catatan'] ?? ''));
$daftarGunung = ['kembang', 'prau', 'merbabu', 'andong', 'ungaran', 'sumbing', 'lawu', 'slamet', 'sindoro'];
$tgl = DateTime::createFromFormat('Y-m-d', $tanggal);

if (empty($_SESSION['csrf_daftar']) || !hash_equals($_SESSION['csrf_daftar'], $token)
    || $nama === '' || mb_strlen($nama) > 100 || $email === ''
    || !preg_match('/^[0-9]{10,14}$/', $wa)
    || !in_array($jk, ['laki laki', 'perempuan'], true)
    || !in_array($gunung, $daftarGunung, true)
    || !$tgl || $tgl->format('Y-m-d') !== $tanggal || $tanggal < date('Y-m-d')
    || $jumlah < 1 || $jumlah > 6 || !isset($_POST['setuju'])) {
    kembali('tidak_valid', $gunung, $tanggal);
}

try {
    mysqli_begin_transaction($koneksi);

    // Cek kuota dan pendaftaran ganda
    $stmt = mysqli_prepare($koneksi, "SELECT email, jumlah_peserta FROM pendaftaran_trip
        WHERE gunung = ? AND tanggal_berangkat = ? AND status <> 'dibatalkan' FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 'ss', $gunung, $tanggal);
    mysqli_stmt_execute($stmt);
    $rombongan = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

    $status = '';
    if (in_array(strtolower($email), array_map('strtolower', array_column($rombongan, 'email')), true)) {
        $status = 'sudah';
    } elseif (array_sum(array_column($rombongan, 'jumlah_peserta')) + $jumlah > 6) {
        $status = 'penuh';
    }
    if ($status !== '') {
        mysqli_rollback($koneksi);
        kembali($status, $gunung, $tanggal);
    }

    $harga = 150000;
    $total = $harga * $jumlah;
    $stmt = mysqli_prepare($koneksi, "INSERT INTO pendaftaran_trip
        (nama_lengkap, email, no_whatsapp, jenis_kelamin, gunung, tanggal_berangkat,
         jumlah_peserta, harga_per_orang, total_biaya, catatan, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'menunggu')");
    mysqli_stmt_bind_param($stmt, 'ssssssiiis', $nama, $email, $wa, $jk, $gunung, $tanggal, $jumlah, $harga, $total, $catatan);
    mysqli_stmt_execute($stmt);
    $id = mysqli_insert_id($koneksi);
    mysqli_commit($koneksi);
} catch (mysqli_sql_exception $e) {
    mysqli_rollback($koneksi);
    error_log('Gagal daftar trip: ' . $e->getMessage());
    kembali('gagal', $gunung, $tanggal);
}

header('Location: ../pembayaran.php?id=' . $id);
exit;