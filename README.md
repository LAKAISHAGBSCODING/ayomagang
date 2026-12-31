# ayomagang

Platform magang open source. Peserta mencari lowongan, melamar, absen, dan mengisi logbook. Perusahaan menyeleksi, membimbing, dan memberi nilai. Bisa dipakai banyak perusahaan sekaligus, atau dipasang sendiri untuk satu kantor.

## Fitur

| Peserta | Pembimbing | Admin |
|---|---|---|
| Cari dan saring lowongan | Kelola lowongan | Verifikasi perusahaan |
| Lamar sendiri atau berkelompok | Seleksi dan jadwal wawancara | Kelola pengguna |
| Lacak status lamaran | Atur lokasi, jam, dan hari WFH | Moderasi ulasan |
| Absen dengan kamera dan lokasi | Pantau absen, komentari logbook | |
| Logbook, nilai, laporan PDF | Beri nilai, tambah pembimbing lain | |
| Ulas tempat magang | | |

## Yang dibutuhkan

- PHP 8.3 atau lebih baru
- MySQL 8 atau MariaDB 10.6 ke atas
- Composer
- Node.js 20.19 atau 22.12 ke atas (hanya kalau mau mengubah tampilan)

## Pasang di Laragon

1. Pilih PHP 8.3+ di menu Laragon: **PHP > Version**. Lalu klik **Start All**.
2. Buka **Terminal** Laragon:

   ```bash
   cd C:\laragon\www
   git clone https://github.com/LAKAISHAGBSCODING/ayomagang.git
   cd ayomagang
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

3. Buat database dan data contohnya. Jawab **yes** kalau ditanya mau membuat database `ayomagang`:

   ```bash
   php artisan migrate --seed
   ```

4. Jalankan:

   ```bash
   php artisan serve
   ```

5. Buka **http://localhost:8000**.

> Browser hanya mengizinkan kamera dan lokasi di `localhost` atau `https`. Jadi untuk mencoba absen, pakai `http://localhost:8000`, bukan `http://ayomagang.test`.

### Akun contoh

Semua password-nya `password`.

| Role | Email | Isi |
|---|---|---|
| Admin | admin@example.com | Ada satu perusahaan menunggu verifikasi |
| Pembimbing (pemilik) | rina@example.com | Ada pelamar baru dan jadwal wawancara |
| Pembimbing | hendra@example.com | Sedang membimbing satu peserta |
| Peserta | sari@example.com | Sedang magang |
| Peserta | yoga@example.com | Diajak masuk satu kelompok |
| Peserta | nadia@example.com | Sudah selesai, punya nilai |

Untuk mengulang data contoh dari awal: `php artisan migrate:fresh --seed`. **Semua data di database akan terhapus.**

## Belajar dari kodenya

Mulai dari [docs/BELAJAR-BACKEND.md](docs/BELAJAR-BACKEND.md).

## Pengembangan

```bash
npm run dev           # tampilan diperbarui otomatis saat file diubah
php artisan test      # tes otomatis, memakai SQLite di memori
vendor/bin/pint       # merapikan format kode
```

Hasil `npm run build` ikut disimpan di repo, supaya hosting tidak perlu Node.js. Jalankan lagi setiap selesai mengubah tampilan.

## Pasang di hosting

Cocok untuk hosting yang punya SSH, PHP 8.3+, dan MySQL. Arahkan folder web ke `ayomagang/public`, bukan ke `ayomagang`.

```bash
git clone https://github.com/LAKAISHAGBSCODING/ayomagang.git
cd ayomagang
cp .env.example .env
nano .env                # isi APP_ENV, APP_DEBUG, APP_URL, dan DB_*
bash deploy.sh
php artisan admin:buat
```

Untuk memperbarui: `git pull && bash deploy.sh`.

## Sebelum dipakai sungguhan

- Isi `APP_ENV=production` dan `APP_DEBUG=false`, lalu pakai https.
- Buat akun admin dengan `php artisan admin:buat`.
- Data contoh hanya bisa dipasang kalau `CONTOH_PASSWORD` di `.env` sudah diisi password sendiri.
- Cadangkan database dan folder `storage/app/private`. CV, surat, dan foto absen ada di sana.
- Belum ada lupa password dan notifikasi email.

## Lisensi

[MIT](LICENSE). Ikon dari [Lucide](https://lucide.dev), font [Inter](https://rsms.me/inter), peta dari [OpenStreetMap](https://www.openstreetmap.org/copyright).
