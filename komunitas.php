<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/includes/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function tglIndo($tanggal)
{
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

function ambilSemua($koneksi, $sql, $tipe = '', array $param = [])
{
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = [];
    while ($b = mysqli_fetch_assoc($hasil)) {
        $baris[] = $b;
    }
    mysqli_stmt_close($stmt);
    return $baris;
}

function jalankan($koneksi, $sql, $tipe, array $param)
{
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    mysqli_stmt_execute($stmt);
    $terpengaruh = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $terpengaruh;
}

// kode => [nama, foto]
$daftarGunung = [
    'kembang' => ['Gunung Kembang', 'aset/kembang.jpg'],
    'prau'    => ['Gunung Prau',    'aset/prau.jpg'],
    'merbabu' => ['Gunung Merbabu', 'aset/merbabu.jpg'],
    'andong'  => ['Gunung Andong',  'aset/andong.jpeg'],
    'ungaran' => ['Gunung Ungaran', 'aset/ungaran.jpg'],
    'sumbing' => ['Gunung Sumbing', 'aset/sumbing.jpg'],
    'lawu'    => ['Gunung Lawu',    'aset/lawu.jpg'],
    'slamet'  => ['Gunung Slamet',  'aset/slamet.jpg'],
    'sindoro' => ['Gunung Sindoro', 'aset/sindoro.jpg'],
];

$sudahLogin = isset($_SESSION['user_id']);
$userId     = $sudahLogin ? (int) $_SESSION['user_id'] : 0;

$filter = $_GET['gunung'] ?? 'semua';
if (!isset($daftarGunung[$filter])) {
    $filter = 'semua';
}

if (empty($_SESSION['csrf_komunitas'])) {
    $_SESSION['csrf_komunitas'] = bin2hex(random_bytes(32));
}

// URL kembali ke daftar dengan filter dan status
function urlKembali($filter, $status = '')
{
    $q = [];
    if ($filter !== 'semua') {
        $q['gunung'] = $filter;
    }
    if ($status !== '') {
        $q['status'] = $status;
    }
    return 'komunitas.php' . ($q ? '?' . http_build_query($q) : '');
}

$daftarPesan = [
    'trip_dibuat'  => ['Trip berhasil dibuat. Kamu otomatis terdaftar sebagai peserta.', 'pesan sukses'],
    'gabung_ok'    => ['Kamu berhasil bergabung di trip ini.',           'pesan sukses'],
    'batal_ok'     => ['Kamu sudah keluar dari trip ini.',               'pesan sukses'],
    'trip_dihapus' => ['Trip berhasil dihapus.',                         'pesan sukses'],
    'sudah'        => ['Kamu sudah terdaftar di trip ini.',              'pesan'],
    'penuh'        => ['Maaf, kuota trip ini sudah penuh.',              'pesan error'],
    'lewat'        => ['Trip ini sudah lewat tanggalnya.',               'pesan error'],
    'tidak_ada'    => ['Trip tidak ditemukan.',                          'pesan error'],
    'csrf'         => ['Permintaan tidak valid. Muat ulang halaman lalu coba lagi.', 'pesan error'],
    'gagal'        => ['Terjadi kesalahan. Silakan coba lagi.',          'pesan error'],
];

// ---------- Proses aksi (gabung / batal / hapus) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$sudahLogin) {
        header('Location: login.php?status=harus_login');
        exit;
    }

    $token  = $_POST['csrf_token'] ?? '';
    $aksi   = $_POST['aksi'] ?? '';
    $tripId = (int) ($_POST['trip_id'] ?? 0);

    if (!is_string($token) || !hash_equals($_SESSION['csrf_komunitas'], $token)) {
        header('Location: ' . urlKembali($filter, 'csrf'));
        exit;
    }

    $status = 'gagal';
    try {
        if ($aksi === 'gabung') {
            mysqli_begin_transaction($koneksi);
            // Kunci baris trip agar dua orang tidak merebut kursi terakhir bersamaan
            $trip = ambilSemua($koneksi, 'SELECT kuota, tanggal FROM komunitas_trip WHERE id = ? FOR UPDATE', 'i', [$tripId]);
            if (!$trip) {
                $status = 'tidak_ada';
            } elseif ($trip[0]['tanggal'] < date('Y-m-d')) {
                $status = 'lewat';
            } else {
                $hitung = ambilSemua(
                    $koneksi,
                    'SELECT COUNT(*) AS jml, COALESCE(SUM(user_id = ?), 0) AS saya FROM komunitas_peserta WHERE trip_id = ?',
                    'ii',
                    [$userId, $tripId]
                );
                if ((int) $hitung[0]['saya'] > 0) {
                    $status = 'sudah';
                } elseif ((int) $hitung[0]['jml'] >= (int) $trip[0]['kuota']) {
                    $status = 'penuh';
                } else {
                    jalankan($koneksi, 'INSERT INTO komunitas_peserta (trip_id, user_id) VALUES (?, ?)', 'ii', [$tripId, $userId]);
                    $status = 'gabung_ok';
                }
            }
            mysqli_commit($koneksi);

        } elseif ($aksi === 'batal') {
            // Penyelenggara tidak bisa keluar dari trip miliknya sendiri
            jalankan(
                $koneksi,
                'DELETE p FROM komunitas_peserta p
                 JOIN komunitas_trip t ON t.id = p.trip_id
                 WHERE p.trip_id = ? AND p.user_id = ? AND t.user_id <> ?',
                'iii',
                [$tripId, $userId, $userId]
            );
            $status = 'batal_ok';

        } elseif ($aksi === 'hapus') {
            // Hanya penyelenggara yang bisa menghapus trip
            mysqli_begin_transaction($koneksi);
            jalankan(
                $koneksi,
                'DELETE p FROM komunitas_peserta p
                 JOIN komunitas_trip t ON t.id = p.trip_id
                 WHERE t.id = ? AND t.user_id = ?',
                'ii',
                [$tripId, $userId]
            );
            jalankan($koneksi, 'DELETE FROM komunitas_trip WHERE id = ? AND user_id = ?', 'ii', [$tripId, $userId]);
            mysqli_commit($koneksi);
            $status = 'trip_dihapus';
        }
    } catch (mysqli_sql_exception $ex) {
        try {
            mysqli_rollback($koneksi);
        } catch (mysqli_sql_exception $ignore) {
        }
        error_log('Komunitas gagal memproses ' . $aksi . ': ' . $ex->getMessage());
        $status = 'gagal';
    }

    header('Location: ' . urlKembali($filter, $status));
    exit;
}

// ---------- Ambil data ----------
$pesan = '';
$kelasPesan = 'pesan';
if (isset($daftarPesan[$_GET['status'] ?? ''])) {
    [$pesan, $kelasPesan] = $daftarPesan[$_GET['status']];
}

$daftarTrip = [];
try {
    $sql = 'SELECT t.id, t.user_id, t.gunung, t.judul, t.deskripsi, t.tanggal, t.harga, t.kuota, u.nama_lengkap,
                   (SELECT COUNT(*) FROM komunitas_peserta p WHERE p.trip_id = t.id) AS terisi,
                   (SELECT COUNT(*) FROM komunitas_peserta p WHERE p.trip_id = t.id AND p.user_id = ?) AS saya
            FROM komunitas_trip t
            JOIN users u ON u.id = t.user_id
            WHERE t.tanggal >= CURDATE()';
    if ($filter !== 'semua') {
        $daftarTrip = ambilSemua($koneksi, $sql . ' AND t.gunung = ? ORDER BY t.tanggal ASC LIMIT 60', 'is', [$userId, $filter]);
    } else {
        $daftarTrip = ambilSemua($koneksi, $sql . ' ORDER BY t.tanggal ASC LIMIT 60', 'i', [$userId]);
    }
} catch (mysqli_sql_exception $ex) {
    error_log('Komunitas gagal memuat trip: ' . $ex->getMessage());
    $pesan = 'Trip belum bisa dimuat. Pastikan tabel komunitas sudah dibuat di database.';
    $kelasPesan = 'pesan error';
}

$judul = 'Trip Komunitas';
$css_tambahan = ['css/trip.css', 'css/komunitas.css'];
include 'includes/header.php';
?>

    <main>
        <section class="panel">
            <div class="kepala-komunitas">
                <div>
                    <h1>Trip Komunitas</h1>
                    <p>Trip yang dibuat oleh sesama pendaki, cari trip yang cocok, lalu gabung. Atau buat trip sendiri dan ajak teman baru.</p>
                </div>
                <a href="buat-trip.php" class="btn">Buat trip baru</a>
            </div>

            <form method="get" action="komunitas.php" class="filter">
                <label for="filter-gunung">Gunung</label>
                <select id="filter-gunung" name="gunung" onchange="this.form.submit()">
                    <option value="semua">Semua Gunung</option>
                    <?php foreach ($daftarGunung as $kode => $g): ?>
                        <option value="<?= e($kode) ?>"<?= $kode === $filter ? ' selected' : '' ?>><?= e($g[0]) ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="btn">Terapkan</button></noscript>
            </form>

            <?php if ($pesan !== ''): ?>
                <p class="<?= e($kelasPesan) ?>" role="status"><?= e($pesan) ?></p>
            <?php endif; ?>
        </section>

        <?php if (empty($daftarTrip)): ?>
            <p class="kosong">Belum ada trip komunitas yang cocok dengan pencarianmu.</p>
        <?php else: ?>
            <section class="grid" id="daftar-trip">
                <?php foreach ($daftarTrip as $t):
                    $infoGunung = $daftarGunung[$t['gunung']] ?? [$t['gunung'], 'aset/logo.png'];
                    $terisi     = (int) $t['terisi'];
                    $kuota      = (int) $t['kuota'];
                    $penuh      = $terisi >= $kuota;
                    $penyelenggara = (int) $t['user_id'] === $userId;
                    $sudahGabung   = (int) $t['saya'] > 0;
                    $actionUrl     = e(urlKembali($filter));
                ?>
                    <article class="kartu" data-gunung="<?= e($t['gunung']) ?>">
                        <img src="<?= e($infoGunung[1]) ?>" alt="<?= e($infoGunung[0]) ?>">
                        <div class="kartu-isi">
                            <span class="lencana"><?= e($infoGunung[0]) ?></span>
                            <h3><?= e($t['judul']) ?></h3>
                            <span class="meta">Oleh <?= e($t['nama_lengkap']) ?> &bull; <?= e(tglIndo($t['tanggal'])) ?></span>
                            <p><?= e($t['deskripsi']) ?></p>
                            <span class="harga">Rp <?= number_format((int) $t['harga'], 0, ',', '.') ?> <small>/ orang</small></span>
                            <span class="peserta"><b class="terisi"><?= $terisi ?></b> / <?= $kuota ?> peserta<?= $penuh ? ' (penuh)' : '' ?></span>

                            <?php if (!$sudahLogin): ?>
                                <a href="login.php?status=harus_login" class="btn">Login untuk gabung</a>
                            <?php elseif ($penyelenggara): ?>
                                <span class="peserta">Kamu penyelenggara trip ini</span>
                                <form action="<?= $actionUrl ?>" method="post" onsubmit="return confirm('Hapus trip ini beserta data pesertanya?');">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_komunitas']) ?>">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="trip_id" value="<?= (int) $t['id'] ?>">
                                    <button type="submit" class="btn-hapus">Hapus trip</button>
                                </form>
                            <?php elseif ($sudahGabung): ?>
                                <form action="<?= $actionUrl ?>" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_komunitas']) ?>">
                                    <input type="hidden" name="aksi" value="batal">
                                    <input type="hidden" name="trip_id" value="<?= (int) $t['id'] ?>">
                                    <button type="submit" class="btn btn-batal">Batal gabung</button>
                                </form>
                            <?php elseif ($penuh): ?>
                                <button type="button" class="btn btn-gabung" disabled>Penuh</button>
                            <?php else: ?>
                                <form action="<?= $actionUrl ?>" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_komunitas']) ?>">
                                    <input type="hidden" name="aksi" value="gabung">
                                    <input type="hidden" name="trip_id" value="<?= (int) $t['id'] ?>">
                                    <button type="submit" class="btn btn-gabung">Gabung</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

<?php include 'includes/footer.php'; ?>