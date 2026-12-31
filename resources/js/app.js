/*
 * JavaScript dibuat sesedikit mungkin, tanpa framework.
 * Kode kamera dan peta baru diunduh browser kalau halamannya memang butuh.
 */

// Buka dan tutup dialog.
document.addEventListener('click', (event) => {
    const pembuka = event.target.closest('[data-buka]');
    if (pembuka) document.getElementById(pembuka.dataset.buka)?.showModal();

    if (event.target.closest('[data-tutup]') || event.target.matches('dialog')) {
        event.target.closest('dialog')?.close();
    }

    if (event.target.closest('[data-cetak]')) window.print();
});

// Kalau validasi gagal di dalam dialog, buka lagi dialognya.
document.querySelector('dialog:has([aria-invalid="true"], [data-galat])')?.showModal();

// Pesan hilang sendiri setelah beberapa detik.
document.querySelectorAll('[data-pesan]').forEach((pesan) => {
    setTimeout(() => { pesan.style.opacity = 0; }, 4500);
    setTimeout(() => pesan.remove(), 4900);
});

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (form.dataset.yakin && !confirm(form.dataset.yakin)) {
        event.preventDefault();
        return;
    }

    // Cegah form terkirim dua kali kalau tombolnya ditekan berkali-kali.
    if (form.method === 'post') {
        setTimeout(() => form.querySelectorAll('button:not([type="button"])').forEach((b) => { b.disabled = true; }));
    }
});

// Aktifkan lagi tombolnya saat pengguna menekan "kembali" di browser.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) document.querySelectorAll('button:disabled').forEach((b) => { b.disabled = false; });
});

// Saringan yang langsung terkirim saat diganti.
document.querySelectorAll('[data-langsung]').forEach((el) => el.addEventListener('change', () => el.form.requestSubmit()));

// Tampilkan bagian form sesuai pilihan: <div data-tampil="nama=nilai1,nilai2">
const bagianBersyarat = document.querySelectorAll('[data-tampil]');
function perbaruiBagian() {
    bagianBersyarat.forEach((bagian) => {
        const [nama, daftar] = bagian.dataset.tampil.split('=');
        const isian = [...bagian.closest('form').elements].filter((el) => el.name === nama && el.type !== 'hidden');
        const terpilih = isian.find((el) => el.checked) ?? isian.find((el) => el.tagName === 'SELECT');
        const cocok = daftar.split(',').includes(terpilih?.value);

        bagian.hidden = !cocok;
        bagian.querySelectorAll('input, select, textarea').forEach((el) => { el.disabled = !cocok; });
    });
}
if (bagianBersyarat.length) {
    perbaruiBagian();
    document.addEventListener('change', perbaruiBagian);
}

if (document.querySelector('[data-kamera]')) import('./absen.js');
if (document.querySelector('[data-peta]')) import('./peta.js');
