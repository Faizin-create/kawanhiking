<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?status=harus_login');
    exit;
}

$judul = "Daftar Trip";
$css_tambahan = ['css/pendaftaran.css'];
$js_tambahan  = ['js/pendaftaran.js'];
include 'includes/header.php';

// Pesan dari proses/proses-daftar.php (contoh: daftar-trip.php?status=gagal)
$pesan = '';
$kelas = 'pesan';
if (isset($_GET['status']) && $_GET['status'] === 'gagal') {
    $pesan = 'Pendaftaran gagal, silakan coba lagi.';
    $kelas = 'pesan error';
}
?>

    <main>
        <section class="panel">
            <h1>Pendaftaran Trip</h1>
            <p>Isi data di bawah ini untuk mendaftar open trip. Pastikan data yang kamu isi sudah benar.</p>

            <form id="form-daftar" action="proses/proses-daftar.php" method="post">

                <h2 class="sub-judul">Data peserta</h2>
                <div class="baris">
                    <div class="kolom">
                        <label for="nama_lengkap">Nama lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    <div class="kolom">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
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
                            <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                            <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
                        </div>
                    </div>
                </div>

                <h2 class="sub-judul">Pilihan trip</h2>
                <div class="baris">
                    <div class="kolom">
                        <label for="gunung">Gunung</label>
                        <select id="gunung" name="gunung" required>
                            <option value="">-- Pilih gunung --</option>
                            <option value="kembang" data-harga="150000">Gunung Kembang</option>
                            <option value="prau" data-harga="150000">Gunung Prau</option>
                            <option value="merbabu" data-harga="150000">Gunung Merbabu</option>
                            <option value="andong" data-harga="150000">Gunung Andong</option>
                            <option value="ungaran" data-harga="150000">Gunung Ungaran</option>
                            <option value="sumbing" data-harga="150000">Gunung Sumbing</option>
                            <option value="lawu" data-harga="150000">Gunung Lawu</option>
                            <option value="slamet" data-harga="150000">Gunung Slamet</option>
                            <option value="sindoro" data-harga="150000">Gunung Sindoro</option>
                        </select>
                    </div>
                    <div class="kolom">
                        <label for="tanggal_berangkat">Tanggal berangkat</label>
                        <input type="date" id="tanggal_berangkat" name="tanggal_berangkat" required>
                    </div>
                </div>
                <div class="baris">
                    <div class="kolom">
                        <label for="jumlah_peserta">Jumlah peserta</label>
                        <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" max="10" value="1" required>
                    </div>
                    <div class="kolom">
                        <span class="label-teks">Total biaya</span>
                        <p class="total" id="total">Rp 0</p>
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

<?php include 'includes/footer.php'; ?>