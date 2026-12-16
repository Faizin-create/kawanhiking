const cari = document.getElementById('cari');
const filterGunung = document.getElementById('filter-gunung');
const kartuKartu = document.querySelectorAll('#daftar-trip .kartu');
const kosong = document.getElementById('kosong');

// Tampilkan hanya kartu yang cocok dengan kata kunci dan gunung
function saring() {
    const kata = cari.value.trim().toLowerCase();
    const gunung = filterGunung.value;
    let tampil = 0;

    kartuKartu.forEach((kartu) => {
        const cocokKata = kartu.textContent.toLowerCase().includes(kata);
        const cocokGunung = gunung === '' || kartu.dataset.gunung === gunung;
        const terlihat = cocokKata && cocokGunung;
        kartu.hidden = !terlihat;
        if (terlihat) tampil++;
    });

    kosong.hidden = tampil > 0;
}
cari.addEventListener('input', saring);
filterGunung.addEventListener('change', saring);

// Tombol gabung (contoh tampilan saja, belum menyimpan ke database)
kartuKartu.forEach((kartu) => {
    const tombol = kartu.querySelector('.btn-gabung');
    const terisi = kartu.querySelector('.terisi');
    const kuota = Number(kartu.dataset.kuota);

    function periksaPenuh() {
        if (Number(terisi.textContent) >= kuota) {
            tombol.textContent = 'Penuh';
            tombol.disabled = true;
        }
    }
    periksaPenuh();

    tombol.addEventListener('click', () => {
        terisi.textContent = Number(terisi.textContent) + 1;
        tombol.textContent = 'Sudah Bergabung';
        tombol.disabled = true;
    });
});