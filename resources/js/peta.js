/*
 * Peta memakai Leaflet dan OpenStreetMap, gratis dan tanpa API key.
 * Mode "atur": geser titik kantor. Mode "lihat": tampilkan kantor dan posisi peserta.
 */
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const el = document.querySelector('[data-peta]');
const warna = getComputedStyle(document.documentElement).getPropertyValue('--color-biru').trim();
const adaKantor = el.dataset.lat !== '';
const kantor = adaKantor ? [Number(el.dataset.lat), Number(el.dataset.lng)] : [-2.5, 118];

const peta = L.map(el, { scrollWheelZoom: false }).setView(kantor, adaKantor ? 16 : 4);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
}).addTo(peta);

const lingkaran = L.circle(kantor, { radius: Number(el.dataset.radius), color: warna, weight: 2, fillOpacity: 0.12 });
const titik = L.circleMarker(kantor, { radius: 8, color: '#fff', weight: 3, fillColor: warna, fillOpacity: 1 });
if (adaKantor) { lingkaran.addTo(peta); titik.addTo(peta); }

if (el.dataset.peta === 'atur') {
    const { latitude, longitude, radius_meter: radius } = el.closest('form').elements;

    const pindah = (lat, lng) => {
        latitude.value = lat.toFixed(7);
        longitude.value = lng.toFixed(7);
        lingkaran.setLatLng([lat, lng]).addTo(peta);
        titik.setLatLng([lat, lng]).addTo(peta);
    };

    peta.on('click', ({ latlng }) => pindah(latlng.lat, latlng.lng));
    radius.addEventListener('input', () => lingkaran.setRadius(Number(radius.value) || 0));

    document.querySelector('[data-lokasi-saya]').addEventListener('click', () => {
        navigator.geolocation?.getCurrentPosition(({ coords }) => {
            pindah(coords.latitude, coords.longitude);
            peta.setView([coords.latitude, coords.longitude], 17);
        }, () => alert('Lokasi belum terbaca. Klik langsung titik kantornya di peta.'));
    });
}

// Posisi peserta, dikirim oleh absen.js
document.addEventListener('lokasi', ({ detail }) => {
    L.circleMarker(detail, { radius: 8, color: '#fff', weight: 3, fillColor: '#f5a400', fillOpacity: 1 }).addTo(peta);
    if (adaKantor) peta.fitBounds(lingkaran.getBounds().extend(detail).pad(0.1), { maxZoom: 17 });
    else peta.setView(detail, 16);
});
