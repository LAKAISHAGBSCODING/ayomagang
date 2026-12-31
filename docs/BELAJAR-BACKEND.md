# Belajar backend ayomagang

Semua modul memakai alur yang sama. Hafalkan alurnya sekali, sisanya tinggal mengulang.

```
Route -> Middleware -> Request -> Controller -> (Service) -> Model -> View
```

| Bagian | Tugasnya | Folder |
|---|---|---|
| Route | Menentukan URL ini ditangani siapa | `routes/web.php` |
| Middleware | Penjaga pintu: sudah login? role-nya benar? | `app/Http/Middleware` |
| Request | Memeriksa isian form | `app/Http/Requests` |
| Policy | Memeriksa kepemilikan: apakah data ini boleh dibuka orang ini? | `app/Policies` |
| Controller | Mengatur jalannya, dibuat pendek | `app/Http/Controllers` |
| Service | Aturan yang panjang (absen, lamaran) | `app/Services` |
| Model | Tabel dan relasinya | `app/Models` |
| Enum | Daftar status yang sah | `app/Enums` |
| View | Tampilan | `resources/views` |

**Middleware dan Policy itu beda.** Middleware memeriksa *role*: "kamu pembimbing?". Policy memeriksa *datanya*: "magang ini memang kamu yang membimbing?". Keduanya harus ada.

## Hubungan antar tabel

```mermaid
erDiagram
    users ||--o| profil_peserta : "punya"
    users ||--o{ lowongan : "membuat"
    users ||--o{ magang : "membimbing"
    lowongan ||--o{ lamaran : "menerima"
    lamaran ||--o{ anggota_lamaran : "berisi"
    lamaran ||--o{ riwayat_lamaran : "mencatat"
    lamaran ||--o{ magang : "menjadi"
    magang ||--o{ absensi : "punya"
    magang ||--o{ logbook : "punya"
    logbook ||--o{ komentar_logbook : "punya"
    magang ||--o| penilaian : "punya"
    magang ||--o| ulasan : "punya"
```

Tabel `instansi` berdiri sendiri dan selalu berisi satu baris: nama, alamat, dan aturan absen.

`lamaran` adalah proses seleksi. `magang` baru dibuat setelah diterima, satu baris per orang. Absen, logbook, dan nilai menempel ke `magang`.

## Contoh lengkap: absen masuk

Buka filenya satu per satu sesuai urutan ini.

1. **Route.** `POST /peserta/absensi` menuju `Peserta\AbsensiController@store`. Grupnya memakai middleware `auth`, `aktif`, dan `role:peserta`.
2. **Request.** `AbsenMasukRequest` memeriksa foto, lokasi, dan keterangan.
3. **Controller.** `store()` mencari magang aktif, lalu menyerahkan datanya ke service.
4. **Service.** `AbsensiService::masuk()` memeriksa periode, hari kerja, absen ganda, dan jadwal WFH. Setelah itu menghitung keterlambatan dan jarak ke kantor.
5. **Model.** `$magang->absensi()->save($absensi)` menyimpan datanya. `magang_id` terisi otomatis lewat relasi.
6. **Kembali.** `back()->with('sukses', ...)` menampilkan pesan.

## Urutan belajar

| No | Modul | Baca dulu | Yang dipelajari |
|---|---|---|---|
| 1 | Login dan role | `Auth/MasukController`, `CekRole` | Session, middleware |
| 2 | Instansi dan tim | `Admin/InstansiController`, `Admin/TimController`, `Instansi::utama` | Tabel satu baris, form edit |
| 3 | Lowongan | `Pembimbing/LowonganController`, `Lowongan::scopeSaring` | CRUD, scope, pencarian |
| 4 | Lamaran | `Peserta/LamaranController`, `LamaranService::kirim` | Upload file, transaction |
| 5 | Seleksi | `Pembimbing/LamaranController`, `StatusLamaran::bisaPindahKe` | Alur status, policy, lock |
| 6 | Absen | `Peserta/AbsensiController`, `AbsensiService` | Service, tanggal, jarak |
| 7 | Logbook | `Peserta/LogbookController`, `KomentarLogbookController` | CRUD, one-to-many |
| 8 | Nilai dan laporan | `PenilaianController`, `LaporanController` | `updateOrCreate`, rekap |

## Cara menghafalnya

1. Baca satu modul dengan urutan route sampai view.
2. Buat branch baru: `git switch -c latihan-lowongan`.
3. Kosongkan isi method controllernya, lalu tulis ulang tanpa melihat.
4. Jalankan tesnya, misalnya `php artisan test --filter=Lamaran`. Kalau hijau, berarti benar.
5. Bandingkan dengan versi asli: `git diff main`.

## Pertanyaan untuk menguji diri

- Kenapa `LamaranService::kirim()` memakai `DB::transaction()`?
- Apa yang terjadi kalau dua pembimbing menerima dua lamaran untuk satu kuota terakhir pada saat bersamaan?
- Kenapa CV disimpan di `storage/app/private`, bukan di `public`?
- Kenapa `DaftarController` mengisi role sendiri, bukan mengambilnya dari form?
- Apa bedanya `with('lowongan')` dan memanggil `$lamaran->lowongan` di dalam perulangan?
