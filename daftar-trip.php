<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau belum login, arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?status=harus_login');
    exit;
}

date_default_timezone_set('Asia/Jakarta');
$judul        = "Daftar Trip";
$css_tambahan = ['css/pendaftaran.css'];
$js_tambahan  = ['js/pendaftaran.js'];
include 'includes/header.php';

if (empty($_SESSION['csrf_daftar'])) {
    $_SESSION['csrf_daftar'] = bin2hex(random_bytes(32));
}

// Pesan dari proses/proses-daftar.php
$daftar_pesan = [
    'gagal'       => 'Pendaftaran gagal, silakan coba lagi.',
    'tidak_valid' => 'Periksa lagi data yang kamu isi.',
    'penuh'       => 'Sisa kuota (maksimal 6 orang per trip) tidak cukup.',
    'sudah'       => 'Kamu sudah terdaftar di trip ini. Cek halaman Profil.',
];
$pesan = $daftar_pesan[$_GET['status'] ?? ''] ?? '';
$kelas = 'pesan error';

// Isi otomatis kalau datang dari tombol Gabung trip
$gunungDipilih  = (string) ($_GET['gunung'] ?? '');
$tanggalDipilih = (string) ($_GET['tanggal'] ?? '');
?>

<main>
    <section class="panel">
        <h1>Pendaftaran Trip</h1>
        <p>Isi data di bawah ini untuk mendaftar open trip. Pastikan data yang kamu isi sudah benar.</p>

        <form id="form-daftar" action="proses/proses-daftar.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_daftar']) ?>">

            <h2 class="sub-judul">Data peserta</h2>

            <div class="baris">
                <div class="kolom">
                    <label for="nama_lengkap">Nama lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($_SESSION['nama'] ?? '') ?>" required>
                </div>

                <div class="kolom">
                    <label for="email">Email</label>
                    <!-- Otomatis terisi dari email akun yang sedang login pada session -->
                    <!-- readonly membuat email tidak bisa diubah; pengguna dapat mengklik dan menyorotnya -->
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" readonly required>
                </div>
            </div>

            <div class="baris">
                <div class="kolom">
                    <label for="no_whatsapp">No. WhatsApp</label>
                    <input type="tel" id="no_whatsapp" name="no_whatsapp" placeholder="08xxxxxxxxxx" pattern="[0-9]{10,14}" required>
                </div>

                <div class="kolom">
                    <span class="label-teks">Jenis kelamin</span>
                    <div class="pilihan">
                        <label><input type="radio" name="jenis_kelamin" value="laki laki" required> Laki-laki</label>
                        <label><input type="radio" name="jenis_kelamin" value="perempuan"> Perempuan</label>
                    </div>
                </div>
            </div>

            <h2 class="sub-judul">Pilihan trip</h2>

            <div class="baris">
                <div class="kolom">
                    <label for="gunung">Gunung</label>
                    <select id="gunung" name="gunung" required>
                        <option value="">-- Pilih gunung --</option>
                        <option value="kembang" data-harga="150000"<?= $gunungDipilih === 'kembang' ? ' selected' : '' ?>>Gunung Kembang</option>
                        <option value="prau" data-harga="150000"<?= $gunungDipilih === 'prau' ? ' selected' : '' ?>>Gunung Prau</option>
                        <option value="merbabu" data-harga="150000"<?= $gunungDipilih === 'merbabu' ? ' selected' : '' ?>>Gunung Merbabu</option>
                        <option value="andong" data-harga="150000"<?= $gunungDipilih === 'andong' ? ' selected' : '' ?>>Gunung Andong</option>
                        <option value="ungaran" data-harga="150000"<?= $gunungDipilih === 'ungaran' ? ' selected' : '' ?>>Gunung Ungaran</option>
                        <option value="sumbing" data-harga="150000"<?= $gunungDipilih === 'sumbing' ? ' selected' : '' ?>>Gunung Sumbing</option>
                        <option value="lawu" data-harga="150000"<?= $gunungDipilih === 'lawu' ? ' selected' : '' ?>>Gunung Lawu</option>
                        <option value="slamet" data-harga="150000"<?= $gunungDipilih === 'slamet' ? ' selected' : '' ?>>Gunung Slamet</option>
                        <option value="sindoro" data-harga="150000"<?= $gunungDipilih === 'sindoro' ? ' selected' : '' ?>>Gunung Sindoro</option>
                    </select>
                </div>

                <div class="kolom">
                    <label for="tanggal_berangkat">Tanggal berangkat</label>
                    <input type="date" id="tanggal_berangkat" name="tanggal_berangkat" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($tanggalDipilih) ?>" required>
                </div>
            </div>

            <div class="baris">
                <div class="kolom">
                    <label for="jumlah_peserta">Jumlah peserta</label>
                    <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" max="6" value="1" required>
                </div>

                <div class="kolom">
                    <span class="label-teks">Total biaya</span>
                    <p class="total" id="total">Rp 150.000</p>
                </div>
            </div>

            <div class="kolom penuh">
                <label for="catatan">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: riwayat sakit, alergi, atau permintaan khusus"></textarea>
            </div>

            <div class="setuju">
                <label><input type="checkbox" name="setuju" required> Saya setuju dengan syarat dan ketentuan trip</label>
            </div>

            <button type="submit" class="btn">Kirim Pendaftaran</button>

            <?php if ($pesan !== ''): ?>
                <p class="<?= $kelas ?>" role="status"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>
        </form>
    </section>
</main>

<script>
// Hitung ulang total setelah semua script dimuat
window.addEventListener('load', function () {
    ['gunung', 'jumlah_peserta'].forEach(function (id) {
        const el = document.getElementById(id);
        el.dispatchEvent(new Event('input', { bubbles: true }));
        el.dispatchEvent(new Event('change', { bubbles: true }));
    });
});
</script>

<?php include 'includes/footer.php'; ?>