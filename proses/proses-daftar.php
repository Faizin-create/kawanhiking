<?php
session_start();

// Kalau belum login, arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?status=harus_login');
    exit;
}

require_once __DIR__ . '/../includes/koneksi.php';   // menyediakan variabel $koneksi (mysqli)

// Agar error mysqli dilempar sebagai exception (bisa ditangkap try/catch)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Fungsi untuk kembali ke form pendaftaran dengan status gagal
function gagal(): void
{
    header('Location: ../daftar-trip.php?status=gagal');
    exit;
}

// Hanya terima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    gagal();
}

// Daftar harga dihitung di server (jangan percaya data-harga dari browser)
$daftar_harga = [
    'kembang' => 150000,
    'prau'    => 150000,
    'merbabu' => 150000,
    'andong'  => 150000,
    'ungaran' => 150000,
    'sumbing' => 150000,
    'lawu'    => 150000,
    'slamet'  => 150000,
    'sindoro' => 150000,
];

// Ambil & bersihkan input
$nama_lengkap      = trim($_POST['nama_lengkap'] ?? '');
$email             = trim($_POST['email'] ?? '');
$no_whatsapp       = trim($_POST['no_whatsapp'] ?? '');
$jenis_kelamin     = $_POST['jenis_kelamin'] ?? '';
$gunung            = $_POST['gunung'] ?? '';
$tanggal_berangkat = $_POST['tanggal_berangkat'] ?? '';
$jumlah_peserta    = (int) ($_POST['jumlah_peserta'] ?? 0);
$catatan           = trim($_POST['catatan'] ?? '');
$setuju            = isset($_POST['setuju']);

// Cek tanggal: formatnya harus Y-m-d dan benar-benar ada di kalender
$tgl       = DateTime::createFromFormat('Y-m-d', $tanggal_berangkat);
$tgl_valid = $tgl && $tgl->format('Y-m-d') === $tanggal_berangkat;
$hari_ini  = new DateTime('today');

// Validasi sisi server
if (
    $nama_lengkap === '' || mb_strlen($nama_lengkap) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100 ||
    !preg_match('/^[0-9]{10,14}$/', $no_whatsapp) ||
    !in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true) ||
    !isset($daftar_harga[$gunung]) ||
    !$tgl_valid || $tgl < $hari_ini ||
    $jumlah_peserta < 1 || $jumlah_peserta > 10 ||
    !$setuju
) {
    gagal();
}

// Hitung biaya di server
$harga_per_orang = $daftar_harga[$gunung];
$total_biaya     = $harga_per_orang * $jumlah_peserta;
$catatan_db      = $catatan !== '' ? $catatan : null;

// Simpan ke database (prepared statement mysqli)
try {
    $sql = "INSERT INTO pendaftaran_trip
                (nama_lengkap, email, no_whatsapp, jenis_kelamin, gunung,
                 tanggal_berangkat, jumlah_peserta, harga_per_orang, total_biaya, catatan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    // s = string, i = integer
    mysqli_stmt_bind_param(
        $stmt,
        'ssssssiiis',
        $nama_lengkap,
        $email,
        $no_whatsapp,
        $jenis_kelamin,
        $gunung,
        $tanggal_berangkat,
        $jumlah_peserta,
        $harga_per_orang,
        $total_biaya,
        $catatan_db
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    error_log('Insert pendaftaran gagal: ' . $e->getMessage());
    gagal();
}

// Tutup koneksi, lalu arahkan kembali ke form
mysqli_close($koneksi);
header('Location: ../daftar-trip.php?status=sukses');
exit;