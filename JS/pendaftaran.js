// ==================================================
// pendaftaran.js - Mengatur pilihan gunung dan total biaya
// Total dihitung otomatis berdasarkan harga dan peserta
// ==================================================

// Ambil elemen form yang diperlukan untuk perhitungan.
const pilihGunung = document.getElementById('gunung');
const jumlah = document.getElementById('jumlah_peserta');
const total = document.getElementById('total');
const tanggal = document.getElementById('tanggal_berangkat');

// Membatasi tanggal berangkat agar tidak lebih awal dari hari ini.
const hariIni = new Date();
hariIni.setMinutes(hariIni.getMinutes() - hariIni.getTimezoneOffset());
tanggal.min = hariIni.toISOString().split('T')[0];

// Fungsi utama: total = harga paket per orang x jumlah peserta.
function hitungTotal() {
    const opsi = pilihGunung.options[pilihGunung.selectedIndex];
    const harga = Number(opsi.dataset.harga || 0);
    const orang = Number(jumlah.value) || 0;

    // Tampilkan hasil dengan format mata uang Indonesia.
    total.textContent = 'Rp ' + (harga * orang).toLocaleString('id-ID');
}

// Jalankan perhitungan setiap gunung atau jumlah peserta berubah.
pilihGunung.addEventListener('change', hitungTotal);
jumlah.addEventListener('input', hitungTotal);

// Mendukung pemilihan otomatis melalui URL,
// contoh: daftar-trip.php?gunung=prau.
const dariLink = new URLSearchParams(location.search).get('gunung');
if (dariLink) {
    pilihGunung.value = dariLink;
}

// Perhitungan awal dijalankan saat halaman dimuat.
hitungTotal();
