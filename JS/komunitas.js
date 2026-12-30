// ==================================================
// komunitas.js - Fitur pencarian, filter, dan gabung trip
// Penyaringan dan pembaruan kuota dilakukan di browser
// ==================================================

// Ambil elemen pencarian, filter, daftar kartu, dan pesan kosong.
const cari = document.getElementById('cari');
const filterGunung = document.getElementById('filter-gunung');
const kartuKartu = document.querySelectorAll('#daftar-trip .kartu');
const kosong = document.getElementById('kosong');

// Fungsi saring menampilkan kartu berdasarkan kata kunci dan gunung.
function saring() {
    const kata = cari.value.trim().toLowerCase();
    const gunung = filterGunung.value;
    let tampil = 0;

    // Periksa setiap kartu pada daftar trip.
    kartuKartu.forEach((kartu) => {
        const cocokKata = kartu.textContent.toLowerCase().includes(kata);
        const cocokGunung = gunung === '' || kartu.dataset.gunung === gunung;
        const terlihat = cocokKata && cocokGunung;

        // Sembunyikan kartu yang tidak memenuhi kedua filter.
        kartu.hidden = !terlihat;
        if (terlihat) tampil++;
    });

    // Tampilkan pesan jika tidak ada trip yang cocok.
    kosong.hidden = tampil > 0;
}

// Pencarian dilakukan langsung saat teks diketik atau filter dipilih.
cari.addEventListener('input', saring);
filterGunung.addEventListener('change', saring);

// Tombol gabung merupakan simulasi tampilan, belum menyimpan ke database.
kartuKartu.forEach((kartu) => {
    const tombol = kartu.querySelector('.btn-gabung');
    const terisi = kartu.querySelector('.terisi');
    const kuota = Number(kartu.dataset.kuota);

    // Saat dimuat, cek apakah kuota trip sudah penuh.
    function periksaPenuh() {
        if (Number(terisi.textContent) >= kuota) {
            tombol.textContent = 'Penuh';
            tombol.disabled = true;
        }
    }
    periksaPenuh();

    // Klik gabung menambah jumlah peserta pada tampilan kartu.
    tombol.addEventListener('click', () => {
        terisi.textContent = Number(terisi.textContent) + 1;
        tombol.textContent = 'Sudah Bergabung';
        tombol.disabled = true;
    });
});