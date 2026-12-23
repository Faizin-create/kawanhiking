<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/includes/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

const KUOTA = 6;          // sama dengan kuota di trip.html
const HARGA = 150000;     // sama dengan harga di daftar-trip.php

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
    $baris = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $baris;
}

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
$emailSaya  = $sudahLogin ? (string) ($_SESSION['email'] ?? '') : '';

$filter = $_GET['gunung'] ?? 'semua';
if (!is_string($filter) || !isset($daftarGunung[$filter])) {
    $filter = 'semua';
}

// ---------- Ambil data ----------
$pesan = '';
$kelasPesan = 'pesan';

// Order dengan gunung + tanggal yang sama = satu open trip
$daftarTrip = [];
try {
    $sql = "SELECT gunung, tanggal_berangkat, nama_lengkap, email, jumlah_peserta
            FROM pendaftaran_trip
            WHERE status <> 'dibatalkan' AND tanggal_berangkat >= ?";
    $tipe  = 's';
    $param = [date('Y-m-d')];
    if ($filter !== 'semua') {
        $sql .= ' AND gunung = ?';
        $tipe .= 's';
        $param[] = $filter;
    }
    $sql .= ' ORDER BY tanggal_berangkat, dibuat_pada, id';

    foreach (ambilSemua($koneksi, $sql, $tipe, $param) as $o) {
        $kunci = $o['gunung'] . '|' . $o['tanggal_berangkat'];
        if (!isset($daftarTrip[$kunci])) {
            $daftarTrip[$kunci] = [
                'gunung'  => $o['gunung'],
                'tanggal' => $o['tanggal_berangkat'],
                'pembuat' => $o['nama_lengkap'],   // pendaftar pertama
                'terisi'  => 0,
                'saya'    => false,
            ];
        }
        $daftarTrip[$kunci]['terisi'] += (int) $o['jumlah_peserta'];
        if ($emailSaya !== '' && strcasecmp($o['email'], $emailSaya) === 0) {
            $daftarTrip[$kunci]['saya'] = true;
        }
    }
} catch (mysqli_sql_exception $ex) {
    error_log('Gagal memuat trip: ' . $ex->getMessage());
    $pesan = 'Daftar trip belum bisa dimuat.';
    $kelasPesan = 'pesan error';
}

$judul = 'Trip Komunitas';
$css_tambahan = ['css/trip.css', 'css/komunitas.css'];
include 'includes/header.php';
?>

<style>
    dialog.popup { margin: auto; width: min(90vw, 360px); border: 0; border-radius: 12px; padding: 24px; background: #fff; color: #222; }
    dialog.popup::backdrop { background: rgba(0, 0, 0, .6); }
    .aksi-popup { display: flex; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
</style>

<main>
    <section class="panel">
        <div class="kepala-komunitas">
            <div>
                <h1>Trip Komunitas</h1>
                <p>Lihat open trip yang sudah dipesan pendaki lain, lalu gabung. Belum ada yang cocok? Buat trip sendiri.</p>
            </div>
            <a href="trip.html" class="btn">Buat trip baru</a>
        </div>

        <form method="get" action="komunitas.php" class="filter">
            <div class="kolom-filter">
                <label for="filter-gunung">Gunung</label>
                <select id="filter-gunung" name="gunung" onchange="this.form.submit()">
                    <option value="semua">Semua Gunung</option>
                    <?php foreach ($daftarGunung as $kode => $g): ?>
                        <option value="<?= e($kode) ?>"<?= $kode === $filter ? ' selected' : '' ?>><?= e($g[0]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript>
                <div class="kolom-filter">
                    <label aria-hidden="true">&nbsp;</label>
                    <button type="submit" class="btn">Terapkan</button>
                </div>
            </noscript>
        </form>

        <?php if ($pesan !== ''): ?>
            <p class="<?= e($kelasPesan) ?>" role="status"><?= e($pesan) ?></p>
        <?php endif; ?>
    </section>

    <?php if (!$daftarTrip): ?>
        <p class="kosong">Belum ada open trip. Jadilah yang pertama membuat.</p>
    <?php else: ?>
        <section class="grid" id="daftar-trip">
            <?php foreach ($daftarTrip as $t):
                $info = $daftarGunung[$t['gunung']] ?? [$t['gunung'], 'aset/logo.png'];
                $sisa = max(0, KUOTA - $t['terisi']);
            ?>
                <article class="kartu">
                    <img src="<?= e($info[1]) ?>" alt="<?= e($info[0]) ?>">
                    <div class="kartu-isi">
                        <span class="lencana"><?= e($info[0]) ?></span>
                        <h3>Open Trip <?= e($info[0]) ?></h3>
                        <span class="meta">Oleh <?= e($t['pembuat']) ?> &bull; <?= e(tglIndo($t['tanggal'])) ?></span>
                        <span class="harga">Rp <?= number_format(HARGA, 0, ',', '.') ?> <small>/ orang</small></span>
                        <span class="peserta"><b class="terisi"><?= $t['terisi'] ?></b> / <?= KUOTA ?> peserta</span>

                        <?php if ($t['saya']): ?>
                            <button type="button" class="btn" disabled>Sudah terdaftar</button>
                        <?php elseif ($sisa === 0): ?>
                            <button type="button" class="btn" disabled>Penuh</button>
                        <?php elseif ($sudahLogin): ?>
                            <a class="btn" href="daftar-trip.php?<?= e(http_build_query(['gunung' => $t['gunung'], 'tanggal' => $t['tanggal']])) ?>">Gabung trip</a>
                        <?php else: ?>
                            <button type="button" class="btn tombol-gabung">Gabung trip</button>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>

<?php if (!$sudahLogin): ?>
    <dialog class="popup" id="popup">
        <h2>Harap login dahulu</h2>
        <p>Login untuk bergabung di open trip ini.</p>
        <div class="aksi-popup">
            <a href="login.php" class="btn">Login</a>
            <button type="button" class="btn tutup">Nanti saja</button>
        </div>
    </dialog>
    <script>
    (function () {
        const popup = document.getElementById('popup');
        document.querySelectorAll('.tombol-gabung').forEach(function (tombol) {
            tombol.addEventListener('click', function () { popup.showModal(); });
        });
        popup.querySelector('.tutup').addEventListener('click', function () { popup.close(); });
    })();
    </script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>