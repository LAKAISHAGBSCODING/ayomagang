/*
 * Kamera dan lokasi untuk absen.
 * Fotonya dimasukkan ke <input type="file"> biasa, jadi di backend
 * diproses seperti upload file pada umumnya: $request->file('foto').
 */
const kotak = document.querySelector('[data-kamera]');
const form = kotak.closest('form');
const video = kotak.querySelector('video');
const hasil = kotak.querySelector('img');
const input = kotak.querySelector('input[type="file"]');
const status = kotak.querySelector('[data-status-kamera]');
const [nyalakan, ambil, ulangi] = ['nyalakan', 'ambil', 'ulangi'].map((n) => kotak.querySelector(`[data-${n}]`));
let aliran = null;

function tampilkan({ rekam = false, foto = false } = {}) {
    video.hidden = !rekam;
    hasil.hidden = !foto;
    nyalakan.hidden = rekam || foto;
    ambil.hidden = !rekam;
    ulangi.hidden = !foto;
    status.hidden = rekam || foto;
}

function matikan() {
    aliran?.getTracks().forEach((t) => t.stop());
    aliran = null;
}

nyalakan.addEventListener('click', async () => {
    // Browser hanya mengizinkan kamera di https atau localhost.
    if (!navigator.mediaDevices?.getUserMedia) {
        input.click();
        return;
    }

    try {
        aliran = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 960 } } });
        video.srcObject = aliran;
        await video.play();
        tampilkan({ rekam: true });
    } catch {
        status.textContent = 'Kamera tidak bisa dibuka. Izinkan akses kamera di browser, atau pilih foto dari perangkat.';
        input.click();
    }
});

ambil.addEventListener('click', () => {
    const lebar = Math.min(960, video.videoWidth);
    const kanvas = document.createElement('canvas');
    kanvas.width = lebar;
    kanvas.height = Math.round(video.videoHeight * (lebar / video.videoWidth));
    kanvas.getContext('2d').drawImage(video, 0, 0, kanvas.width, kanvas.height);

    kanvas.toBlob((blob) => {
        const berkas = new DataTransfer();
        berkas.items.add(new File([blob], 'absen.jpg', { type: 'image/jpeg' }));
        input.files = berkas.files;
        lihatHasil();
        matikan();
    }, 'image/jpeg', 0.8);
});

function lihatHasil() {
    if (!input.files.length) return;
    URL.revokeObjectURL(hasil.src);
    hasil.src = URL.createObjectURL(input.files[0]);
    tampilkan({ foto: true });
}

input.addEventListener('change', lihatHasil);
ulangi.addEventListener('click', () => { input.value = ''; tampilkan(); nyalakan.click(); });
window.addEventListener('pagehide', matikan);

// Lokasi
const teksLokasi = form.querySelector('[data-status-lokasi]');
const tombolLokasi = form.querySelector('[data-cari-lokasi]');

function cariLokasi() {
    if (!window.isSecureContext || !navigator.geolocation) {
        teksLokasi.textContent = 'Lokasi hanya bisa dibaca lewat https atau localhost.';
        return;
    }

    teksLokasi.textContent = 'Mencari lokasi…';
    navigator.geolocation.getCurrentPosition(({ coords }) => {
        form.elements.latitude.value = coords.latitude.toFixed(7);
        form.elements.longitude.value = coords.longitude.toFixed(7);
        teksLokasi.textContent = `Lokasi terbaca, akurasi sekitar ${Math.round(coords.accuracy)} meter.`;
        document.dispatchEvent(new CustomEvent('lokasi', { detail: [coords.latitude, coords.longitude] }));
    }, () => {
        teksLokasi.textContent = 'Lokasi belum terbaca. Izinkan akses lokasi di browser, lalu coba lagi.';
    }, { enableHighAccuracy: true, timeout: 15000 });
}

tombolLokasi.addEventListener('click', cariLokasi);
cariLokasi();
