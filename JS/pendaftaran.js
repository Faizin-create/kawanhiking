// pendaftaran.js : hitung total biaya + pilih gunung otomatis (Faiz)
const pilihGunung = document.getElementById('gunung');
const jumlah = document.getElementById('jumlah_peserta');
const total = document.getElementById('total');
const tanggal = document.getElementById('tanggal_berangkat');

// Tanggal berangkat tidak boleh sebelum hari ini
const hariIni = new Date();
hariIni.setMinutes(hariIni.getMinutes() - hariIni.getTimezoneOffset());
tanggal.min = hariIni.toISOString().split('T')[0];

// Hitung total = harga per orang x jumlah peserta
function hitungTotal() {
    const opsi = pilihGunung.options[pilihGunung.selectedIndex];
    const harga = Number(opsi.dataset.harga || 0);
    const orang = Number(jumlah.value) || 0;
    total.textContent = 'Rp ' + (harga * orang).toLocaleString('id-ID');
}
pilihGunung.addEventListener('change', hitungTotal);
jumlah.addEventListener('input', hitungTotal);

// Pilih gunung otomatis dari link: daftar-trip.php?gunung=prau
const dariLink = new URLSearchParams(location.search).get('gunung');
if (dariLink) {
    pilihGunung.value = dariLink;
}
hitungTotal();
