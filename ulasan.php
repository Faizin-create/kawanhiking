<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Fungsi singkat untuk mengamankan teks sebelum ditampilkan
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Daftar gunung yang bisa diulas (kode => nama)
$daftarGunung = [
    'kembang' => 'Gunung Kembang',
    'prau'    => 'Gunung Prau',
    'merbabu' => 'Gunung Merbabu',
    'andong'  => 'Gunung Andong',
    'ungaran' => 'Gunung Ungaran',
    'sumbing' => 'Gunung Sumbing',
    'lawu'    => 'Gunung Lawu',
    'slamet'  => 'Gunung Slamet',
    'sindoro' => 'Gunung Sindoro',
];

// Cek status login
$sudahLogin = isset($_SESSION['user_id']);
$userId     = $sudahLogin ? (int) $_SESSION['user_id'] : 0;

// Filter gunung dari ?gunung=prau (abaikan jika tidak valid)
$filter = $_GET['gunung'] ?? '';
if (!isset($daftarGunung[$filter])) {
    $filter = '';
}

// Buat token CSRF kalau belum ada
if (empty($_SESSION['csrf_ulasan'])) {
    $_SESSION['csrf_ulasan'] = bin2hex(random_bytes(32));
}

// Daftar pesan dari status di URL: 'status' => [isi pesan, class CSS]
$daftarPesan = [
    'tersimpan' => ['Ulasan kamu berhasil disimpan.', 'pesan sukses'],
    'dihapus'   => ['Ulasan berhasil dihapus.',       'pesan sukses'],
];

$pesan      = '';
$kelasPesan = 'pesan';

$status = $_GET['status'] ?? '';
if (isset($daftarPesan[$status])) {
    [$pesan, $kelasPesan] = $daftarPesan[$status];
}

// Nilai awal form (dipertahankan jika validasi gagal)
$formGunung   = $filter;
$formRating   = 0;
$formKomentar = '';

// ---------- Proses form (simpan / hapus) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $aksi  = $_POST['aksi'] ?? '';

    // Harus login untuk menyimpan atau menghapus
    if (!$sudahLogin) {
        header('Location: login.php?status=harus_login');
        exit;
    }

    // Cek token CSRF
    if (!is_string($token) || !hash_equals($_SESSION['csrf_ulasan'], $token)) {
        $pesan      = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
        $kelasPesan = 'pesan error';

    // Simpan ulasan
    } elseif ($aksi === 'simpan') {
        $formGunung   = $_POST['gunung'] ?? '';
        $formRating   = (int) ($_POST['rating'] ?? 0);
        $formKomentar = trim($_POST['komentar'] ?? '');

        // Validasi input
        if (!isset($daftarGunung[$formGunung])) {
            $pesan = 'Pilih gunung terlebih dahulu.';
        } elseif ($formRating < 1 || $formRating > 5) {
            $pesan = 'Pilih rating 1 sampai 5 bintang.';
        } elseif (mb_strlen($formKomentar) < 10 || mb_strlen($formKomentar) > 1000) {
            $pesan = 'Komentar harus 10 sampai 1000 karakter.';
        } else {
            try {
                // Simpan baru, atau perbarui kalau user sudah pernah mengulas gunung yang sama
                $stmt = mysqli_prepare(
                    $koneksi,
                    'INSERT INTO ulasan (user_id, gunung, rating, komentar) VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE rating = VALUES(rating), komentar = VALUES(komentar)'
                );
                mysqli_stmt_bind_param($stmt, 'isis', $userId, $formGunung, $formRating, $formKomentar);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                header('Location: ulasan.php?status=tersimpan&gunung=' . urlencode($formGunung));
                exit;
            } catch (mysqli_sql_exception $ex) {
                error_log('Gagal menyimpan ulasan: ' . $ex->getMessage());
                $pesan = 'Ulasan gagal disimpan. Silakan coba lagi.';
            }
        }

        if ($kelasPesan === 'pesan') {
            $kelasPesan = 'pesan error';
        }

    // Hapus ulasan
    } elseif ($aksi === 'hapus') {
        $idUlasan = (int) ($_POST['id'] ?? 0);

        try {
            // Hanya pemilik ulasan yang bisa menghapus
            $stmt = mysqli_prepare($koneksi, 'DELETE FROM ulasan WHERE id = ? AND user_id = ?');
            mysqli_stmt_bind_param($stmt, 'ii', $idUlasan, $userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $tujuan = 'ulasan.php?status=dihapus' . ($filter !== '' ? '&gunung=' . urlencode($filter) : '');
            header('Location: ' . $tujuan);
            exit;
        } catch (mysqli_sql_exception $ex) {
            error_log('Gagal menghapus ulasan: ' . $ex->getMessage());
            $pesan      = 'Ulasan gagal dihapus. Silakan coba lagi.';
            $kelasPesan = 'pesan error';
        }
    }
}

// ---------- Ambil data ----------
$jumlah       = 0;
$rataRata     = 0;
$daftarUlasan = [];
$ulasanSaya   = null; // ulasan milik pengguna untuk gunung yang difilter

try {
    // Ringkasan rating
    if ($filter !== '') {
        $stmt = mysqli_prepare($koneksi, 'SELECT COUNT(*) AS jml, AVG(rating) AS rata FROM ulasan WHERE gunung = ?');
        mysqli_stmt_bind_param($stmt, 's', $filter);
    } else {
        $stmt = mysqli_prepare($koneksi, 'SELECT COUNT(*) AS jml, AVG(rating) AS rata FROM ulasan');
    }
    mysqli_stmt_execute($stmt);

    $hasilRingkas = mysqli_stmt_get_result($stmt);
    $ringkas      = mysqli_fetch_assoc($hasilRingkas);
    mysqli_stmt_close($stmt);

    $jumlah   = (int) $ringkas['jml'];
    $rataRata = $ringkas['rata'] !== null ? (float) $ringkas['rata'] : 0;

    // Daftar ulasan (terbaru dulu, maksimal 50)
    $sql = 'SELECT u.id, u.user_id, u.gunung, u.rating, u.komentar, u.created_at, p.nama_lengkap
            FROM ulasan u
            JOIN users p ON p.id = u.user_id';

    if ($filter !== '') {
        $stmt = mysqli_prepare($koneksi, $sql . ' WHERE u.gunung = ? ORDER BY u.created_at DESC LIMIT 50');
        mysqli_stmt_bind_param($stmt, 's', $filter);
    } else {
        $stmt = mysqli_prepare($koneksi, $sql . ' ORDER BY u.created_at DESC LIMIT 50');
    }
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftarUlasan[] = $baris;
    }
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $ex) {
    error_log('Gagal memuat ulasan: ' . $ex->getMessage());
    $pesan      = 'Ulasan belum bisa dimuat. Pastikan tabel "ulasan" sudah dibuat di database.';
    $kelasPesan = 'pesan error';
}

// Ubah angka rating jadi bintang (contoh: 4 => ★★★★☆)
function bintang($n)
{
    $n = max(0, min(5, (int) round($n)));
    return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}

$judul        = 'Ulasan Trip';
$css_tambahan = ['css/pendaftaran.css', 'css/ulasan.css'];
include 'includes/header.php';
?>

<main>
    <section class="panel">
        <h1>Ulasan Peserta</h1>
        <p>Baca pengalaman peserta open trip Kawan Hiking<?= $filter !== '' ? ' di ' . e($daftarGunung[$filter]) : '' ?>.</p>

        <form method="get" action="ulasan.php" class="filter-ulasan">
            <label for="filter-gunung">Tampilkan ulasan</label>
            <select id="filter-gunung" name="gunung" onchange="this.form.submit()">
                <option value="">Semua gunung</option>
                <?php foreach ($daftarGunung as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>"<?= $kode === $filter ? ' selected' : '' ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
            <noscript><button type="submit" class="btn">Terapkan</button></noscript>
        </form>

        <?php if ($jumlah > 0): ?>
            <p class="ringkasan-rating">
                <span class="bintang" aria-hidden="true"><?= bintang($rataRata) ?></span>
                <strong><?= number_format($rataRata, 1, ',', '.') ?></strong> dari 5
                (<?= $jumlah ?> ulasan)
            </p>
        <?php endif; ?>

        <?php if ($pesan !== ''): ?>
            <p class="<?= e($kelasPesan) ?>" role="status"><?= e($pesan) ?></p>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Tulis ulasan</h2>

        <?php if (!$sudahLogin): ?>
            <p>Kamu perlu <a href="login.php?status=harus_login">login</a> untuk menulis ulasan.</p>
        <?php else: ?>
            <form action="ulasan.php<?= $filter !== '' ? '?gunung=' . e(urlencode($filter)) : '' ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_ulasan']) ?>">
                <input type="hidden" name="aksi" value="simpan">

                <div class="kolom">
                    <label for="gunung">Gunung</label>
                    <select id="gunung" name="gunung" required>
                        <option value="">-- Pilih gunung --</option>
                        <?php foreach ($daftarGunung as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>"<?= $kode === $formGunung ? ' selected' : '' ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="kolom">
                    <span class="label-teks">Rating</span>
                    <div class="input-bintang">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="rating<?= $i ?>" name="rating" value="<?= $i ?>"<?= $formRating === $i ? ' checked' : '' ?> required>
                            <label for="rating<?= $i ?>" title="<?= $i ?> bintang">★<span class="sr-only"><?= $i ?> bintang</span></label>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="kolom penuh">
                    <label for="komentar">Pengalamanmu</label>
                    <textarea id="komentar" name="komentar" rows="4" minlength="10" maxlength="1000" placeholder="Ceritakan jalur, pemandu, dan suasana trip" required><?= e($formKomentar) ?></textarea>
                </div>

                <p class="catatan-kecil">Mengirim ulasan untuk gunung yang sama akan memperbarui ulasan lamamu.</p>
                <button type="submit" class="btn">Kirim Ulasan</button>
            </form>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Ulasan terbaru</h2>

        <?php if (empty($daftarUlasan)): ?>
            <p>Belum ada ulasan<?= $filter !== '' ? ' untuk gunung ini' : '' ?>. Jadilah yang pertama menulis.</p>
        <?php else: ?>
            <ul class="daftar-ulasan">
                <?php foreach ($daftarUlasan as $u): ?>
                    <li class="item-ulasan">
                        <div class="ulasan-kepala">
                            <strong><?= e($u['nama_lengkap']) ?></strong>
                            <span class="meta"><?= e($daftarGunung[$u['gunung']] ?? $u['gunung']) ?> &bull; <?= e(date('d M Y', strtotime($u['created_at']))) ?></span>
                        </div>

                        <span class="bintang" role="img" aria-label="Rating <?= (int) $u['rating'] ?> dari 5"><?= bintang($u['rating']) ?></span>
                        <p><?= nl2br(e($u['komentar'])) ?></p>

                        <?php if ($sudahLogin && (int) $u['user_id'] === $userId): ?>
                            <form action="ulasan.php<?= $filter !== '' ? '?gunung=' . e(urlencode($filter)) : '' ?>" method="post" class="form-hapus">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_ulasan']) ?>">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit" class="btn-hapus">Hapus ulasan</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
<dialog id="popupHapus">
    <p>Hapus ulasan ini?</p>
    <form method="dialog">
        <button value="batal">Batal</button>
        <button value="ya" class="btn-ya">Hapus</button>
    </form>
</dialog>

<style>
    #popupHapus {
        position: fixed;
        inset: 0;
        margin: auto; /* posisi di tengah layar */
        width: 320px;
        max-width: 90%;
        height: fit-content;
        padding: 24px;
        border: none;
        border-radius: 16px;
        background: #fff;
        color: #14212b;
        text-align: center;
    }
    #popupHapus::backdrop { background: rgba(0, 0, 0, 0.5); }
    #popupHapus button {
        margin: 8px 4px 0;
        padding: 10px 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background: #fff;
        color: #14212b;
        cursor: pointer;
    }
    #popupHapus .btn-ya {
        background: #c0392b;
        border-color: #c0392b;
        color: #fff;
    }
</style>

<script>
    const popup = document.getElementById('popupHapus');
    let formDipilih;

    document.querySelectorAll('.form-hapus').forEach(form => {
        form.addEventListener('submit', event => {
            if (form.dataset.yakin) return; // sudah dikonfirmasi

            event.preventDefault();
            formDipilih = form;
            popup.returnValue = '';
            popup.showModal();
        });
    });

    popup.addEventListener('close', () => {
        if (popup.returnValue === 'ya') {
            formDipilih.dataset.yakin = '1';
            formDipilih.requestSubmit();
        }
    });
</script>
<?php include 'includes/footer.php'; ?>