<?php
$judul = 'Beranda';
$css_tambahan = ['css/trip.css'];
include 'includes/header.php';
?>

    <main>
        <section class="panel hero">
            <h1>Mendaki bareng, lebih seru dan aman</h1>
            <p>Kawan Hiking menyediakan open trip pendakian ke Gunung Kembang, Prau, dan Merbabu. Pilih gunung, daftar, dan berangkat bersama.</p>
            <a href="trip.html" class="btn">Lihat Trip</a>
        </section>

        <h2 class="judul-bagian">Pilihan gunung</h2>
        <section class="grid">
            <article class="kartu">
                <img src="aset/kembang.jpg" alt="Gunung Kembang">
                <div class="kartu-isi">
                    <h3>Gunung Kembang</h3>
                    <span class="meta">Jawa Tengah</span>
                    <p>Cocok untuk pendaki yang ingin jalur lebih sepi dengan pemandangan perbukitan hijau.</p>
                    <a href="detail-trip.html?gunung=kembang" class="btn">Lihat detail</a>
                </div>
            </article>
            <article class="kartu">
                <img src="aset/prau.jpg" alt="Gunung Prau">
                <div class="kartu-isi">
                    <h3>Gunung Prau</h3>
                    <span class="meta">Dieng, Wonosobo</span>
                    <p>Jalur relatif singkat dengan sabana luas dan pemandangan matahari terbit yang terkenal.</p>
                    <a href="detail-trip.html?gunung=prau" class="btn">Lihat detail</a>
                </div>
            </article>
            <article class="kartu">
                <img src="aset/merbabu.jpg" alt="Gunung Merbabu">
                <div class="kartu-isi">
                    <h3>Gunung Merbabu</h3>
                    <span class="meta">Jawa Tengah</span>
                    <p>Pendakian lebih panjang dengan jalur sabana dan panorama gunung-gunung di sekitarnya.</p>
                    <a href="detail-trip.html?gunung=merbabu" class="btn">Lihat detail</a>
                </div>
            </article>
        </section>

        <section class="panel" style="margin-top:30px">
            <h2>Kenapa Kawan Hiking?</h2>
            <p>Peserta mendapat pemandu berpengalaman, peralatan kelompok, dan jadwal yang jelas. Tidak punya teman mendaki? Gabung trip komunitas dan kenalan di basecamp.</p>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
