<?php

namespace Database\Seeders;

use App\Enums\Konfirmasi;
use App\Enums\Role;
use App\Enums\StatusLamaran;
use App\Enums\StatusMagang;
use App\Enums\TipeAbsen;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Magang;
use App\Models\Perusahaan;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Data contoh supaya semua halaman langsung bisa dicoba. Semua nama fiktif. */
class ContohSeeder extends Seeder
{
    public function run(): void
    {
        // Perusahaan dan pembimbing
        $awan = $this->perusahaan('Awan Biru Digital', 'Teknologi', 'Bandung', 'Rina Kartika', 'rina@example.com', 'disetujui', [-6.9147, 107.6098]);
        $lentera = $this->perusahaan('Lentera Kreatif', 'Desain', 'Yogyakarta', 'Bagas Wicaksono', 'bagas@example.com', 'disetujui', [-7.7956, 110.3695]);
        $panen = $this->perusahaan('Panen Nusantara', 'Pertanian', 'Malang', 'Wulan Sari', 'wulan@example.com', 'disetujui', [-7.9666, 112.6326]);
        $this->perusahaan('Samudra Logistik', 'Logistik', 'Surabaya', 'Dimas Prakoso', 'dimas@example.com', 'menunggu');

        $hendra = User::create([
            'name' => 'Hendra Gunawan', 'email' => 'hendra@example.com', 'password' => $this->password(),
            'role' => Role::Pembimbing, 'perusahaan_id' => $awan->id,
        ]);

        // Lowongan: judul, bidang, sistem kerja, uang saku, durasi, kuota, maks. anggota, untuk kampus
        $web = $this->lowongan($awan, 'Web Developer', 'Teknologi', 'hybrid', 1500000, 3, 4, 3, true);
        $data = $this->lowongan($awan, 'Analis Data', 'Teknologi', 'wfo', 1200000, 4, 2, 1, true);
        $this->lowongan($awan, 'Mobile Developer', 'Teknologi', 'wfh', null, 3, 3, 2, true);
        $ui = $this->lowongan($lentera, 'UI Designer', 'Desain', 'hybrid', 1000000, 3, 2, 1, true);
        $this->lowongan($lentera, 'Ilustrator', 'Desain', 'wfh', 800000, 2, 2, 1, false);
        $this->lowongan($lentera, 'Penulis Konten', 'Pemasaran', 'wfo', null, 3, 2, 2, true);
        $this->lowongan($panen, 'Riset Lapangan', 'Pertanian', 'wfo', 900000, 3, 5, 5, true);
        $this->lowongan($panen, 'Admin Media Sosial', 'Pemasaran', 'hybrid', 750000, 3, 1, 1, true);

        // Peserta
        $sari = $this->peserta('Sari Dewi', 'sari@example.com', 'Informatika');
        $raka = $this->peserta('Raka Pratama', 'raka@example.com', 'Sistem Informasi');
        $nadia = $this->peserta('Nadia Putri', 'nadia@example.com', 'Desain Komunikasi Visual');
        $yoga = $this->peserta('Yoga Saputra', 'yoga@example.com', 'Informatika');
        $mega = $this->peserta('Mega Lestari', 'mega@example.com', 'Statistika');

        // Sari sedang magang, lengkap dengan absen dan logbook
        $lamaran = $this->lamaran($web, [$sari], 'diterima', today()->subDays(41), today()->addDays(48));
        $magang = $this->magang($lamaran, $sari, $hendra, StatusMagang::Aktif);
        $this->isiKegiatan($magang, sampai: today()->subDay());

        // Nadia sudah selesai magang, punya nilai dan ulasan
        $lamaran = $this->lamaran($ui, [$nadia], 'diterima', today()->subDays(120), today()->subDays(30));
        $magang = $this->magang($lamaran, $nadia, $lentera->pemilik, StatusMagang::Selesai);
        $this->isiKegiatan($magang, sampai: today()->subDays(30));
        $magang->penilaian()->create([
            'dinilai_oleh' => $lentera->pemilik_id, 'kedisiplinan' => 90, 'kerja_sama' => 92, 'komunikasi' => 85,
            'inisiatif' => 88, 'kemampuan_teknis' => 90, 'nilai_akhir' => 89,
            'catatan' => 'Hasil desainnya rapi dan terbuka pada masukan.',
        ]);
        $magang->ulasan()->create([
            'perusahaan_id' => $lentera->id, 'rating' => 5,
            'isi' => 'Dari minggu pertama sudah ikut proyek asli. Pembimbingnya rutin memberi masukan untuk desain yang saya buat.',
        ]);

        // Raka mengajak Yoga satu kelompok, Mega menunggu wawancara
        $this->lamaran($web, [$raka, $yoga], 'dikirim', today()->addDays(20), today()->addDays(110));
        $this->lamaran($data, [$mega], 'wawancara', today()->addDays(14), today()->addDays(134));
    }

    private function password(): string
    {
        return config('app.contoh_password') ?: 'password';
    }

    /** @param array{0: float, 1: float}|null $lokasi */
    private function perusahaan(string $nama, string $bidang, string $kota, string $pemilik, string $email, string $status, ?array $lokasi = null): Perusahaan
    {
        $user = User::create(['name' => $pemilik, 'email' => $email, 'password' => $this->password(), 'role' => Role::Pembimbing]);

        $perusahaan = Perusahaan::create([
            'pemilik_id' => $user->id,
            'nama' => $nama,
            'slug' => Str::slug($nama),
            'bidang' => $bidang,
            'kota' => $kota,
            'alamat' => 'Jalan Contoh No. 10',
            'website' => 'https://example.com',
            'deskripsi' => "{$nama} bergerak di bidang ".Str::lower($bidang).'. Peserta magang bekerja langsung bersama tim dan didampingi pembimbing dari awal sampai selesai.',
            'status' => $status,
            'latitude' => $lokasi[0] ?? null,
            'longitude' => $lokasi[1] ?? null,
            'hari_kerja' => [1, 2, 3, 4, 5],
            'hari_wfh' => [5],
        ]);

        $user->update(['perusahaan_id' => $perusahaan->id]);

        return $perusahaan;
    }

    private function lowongan(Perusahaan $perusahaan, string $judul, string $bidang, string $sistem, ?int $uangSaku, int $durasi, int $kuota, int $maks, bool $kampus): Lowongan
    {
        return Lowongan::create([
            'perusahaan_id' => $perusahaan->id,
            'dibuat_oleh' => $perusahaan->pemilik_id,
            'judul' => $judul,
            'slug' => Str::slug("{$judul} {$perusahaan->nama}"),
            'bidang' => $bidang,
            'kota' => $perusahaan->kota,
            'sistem_kerja' => $sistem,
            'uang_saku' => $uangSaku,
            'durasi_bulan' => $durasi,
            'kuota' => $kuota,
            'maks_anggota' => $maks,
            'bisa_untuk_kampus' => $kampus,
            'deskripsi' => "Kamu membantu tim mengerjakan proyek sebagai {$judul}, mulai dari memahami kebutuhan sampai hasilnya dipakai.\n\nSetiap minggu ada sesi bersama pembimbing untuk membahas progres dan kendala.",
            'persyaratan' => "Mahasiswa aktif atau siswa SMK.\nPunya laptop sendiri.\nMau belajar dan bisa bekerja dalam tim.",
            'batas_lamar' => today()->addDays(30),
            'status' => 'buka',
        ]);
    }

    private function peserta(string $nama, string $email, string $jurusan): User
    {
        $user = User::create(['name' => $nama, 'email' => $email, 'password' => $this->password(), 'role' => Role::Peserta]);

        $cv = 'cv/contoh-'.Str::slug($nama).'.pdf';
        Storage::put($cv, $this->pdf("CV contoh {$nama}"));

        $user->profil()->create([
            'kampus' => 'Universitas Contoh',
            'jurusan' => $jurusan,
            'nim' => '24'.str_pad((string) $user->id, 6, '0', STR_PAD_LEFT),
            'tentang' => "Mahasiswa {$jurusan} yang suka belajar lewat proyek.",
            'cv_path' => $cv,
        ]);

        return $user;
    }

    /** @param array<int, User> $orang orang pertama menjadi ketua */
    private function lamaran(Lowongan $lowongan, array $orang, string $status, $mulai, $selesai): Lamaran
    {
        $lamaran = $lowongan->lamaran()->create([
            'kode' => 'AM-'.Str::upper(Str::random(8)),
            'ketua_id' => $orang[0]->id,
            'motivasi' => 'Saya sudah mengerjakan beberapa proyek kuliah di bidang ini dan ingin tahu cara kerjanya di tim yang sebenarnya.',
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'status' => $status,
            'wawancara_pada' => $status === 'wawancara' ? today()->addDays(3)->setTime(10, 0) : null,
            'wawancara_tempat' => $status === 'wawancara' ? 'Kantor, ruang rapat lantai 2' : null,
        ]);

        foreach ($orang as $urutan => $user) {
            $lamaran->anggota()->create([
                'user_id' => $user->id,
                'konfirmasi' => $urutan === 0 ? Konfirmasi::Setuju : Konfirmasi::Menunggu,
            ]);
        }

        $lamaran->riwayat()->create(['user_id' => $orang[0]->id, 'status' => StatusLamaran::Dikirim, 'catatan' => 'Lamaran dikirim.']);

        if ($status !== 'dikirim') {
            $lamaran->riwayat()->create(['user_id' => $lowongan->dibuat_oleh, 'status' => $status]);
        }

        return $lamaran;
    }

    private function magang(Lamaran $lamaran, User $peserta, User $pembimbing, StatusMagang $status): Magang
    {
        return Magang::create([
            'lamaran_id' => $lamaran->id,
            'lowongan_id' => $lamaran->lowongan_id,
            'perusahaan_id' => $lamaran->lowongan->perusahaan_id,
            'peserta_id' => $peserta->id,
            'pembimbing_id' => $pembimbing->id,
            'tanggal_mulai' => $lamaran->tanggal_mulai,
            'tanggal_selesai' => $lamaran->tanggal_selesai,
            'status' => $status,
        ]);
    }

    private function isiKegiatan(Magang $magang, $sampai): void
    {
        $kegiatan = [
            ['Kenalan dengan tim dan proyek', 'Ikut perkenalan tim, memasang alat kerja, dan membaca dokumentasi proyek yang sedang berjalan.'],
            ['Membuat rancangan halaman daftar', 'Membuat dua pilihan rancangan, lalu memilih satu setelah berdiskusi dengan pembimbing.'],
            ['Memperbaiki tampilan di HP', 'Menemukan tombol yang terlalu kecil di layar sempit dan merapikan jarak antar bagian.'],
            ['Menguji alur pendaftaran', 'Mencoba pendaftaran dari awal sampai akhir dan mencatat tiga masalah yang perlu diperbaiki.'],
        ];

        $ke = 0;

        for ($hari = CarbonImmutable::parse($magang->tanggal_mulai); $hari->lte($sampai); $hari = $hari->addDay()) {
            if (! $magang->perusahaan->isHariKerja($hari)) {
                continue;
            }

            $ke++;
            $tipe = match (true) {
                $ke === 9 => TipeAbsen::Sakit,
                $magang->perusahaan->isHariWfh($hari) => TipeAbsen::Wfh,
                default => TipeAbsen::Wfo,
            };
            $terlambat = $ke % 11 === 0;

            $magang->absensi()->create([
                'tanggal' => $hari,
                'tipe' => $tipe,
                'jam_masuk' => $tipe->isBekerja() ? ($terlambat ? '08:27:00' : '07:5'.($ke % 10).':00') : null,
                'jam_pulang' => $tipe->isBekerja() ? '16:0'.($ke % 10).':00' : null,
                'is_terlambat' => $terlambat && $tipe->isBekerja(),
                'jarak_meter' => $tipe === TipeAbsen::Wfo ? 40 + $ke : null,
                'keterangan' => match ($tipe) {
                    TipeAbsen::Sakit => 'Demam, istirahat di rumah.',
                    TipeAbsen::Wfh => 'Melanjutkan tugas dari rumah.',
                    default => null,
                },
            ]);

            if ($ke % 3 === 1) {
                [$judul, $isi] = $kegiatan[intdiv($ke, 3) % count($kegiatan)];
                $logbook = $magang->logbook()->create(['tanggal' => $hari, 'judul' => $judul, 'kegiatan' => $isi]);

                if ($ke % 2 === 1) {
                    $logbook->komentar()->create(['user_id' => $magang->pembimbing_id, 'isi' => 'Bagus. Lanjutkan, dan catat juga alasan di balik pilihanmu.']);
                }
            }
        }
    }

    /** PDF satu halaman yang sangat sederhana, cukup untuk contoh. */
    private function pdf(string $teks): string
    {
        $isi = "BT /F1 24 Tf 72 740 Td ({$teks}) Tj ET";
        $objek = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($isi)." >>\nstream\n{$isi}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $posisi = [];

        foreach ($objek as $i => $o) {
            $posisi[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$o}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";

        foreach ($posisi as $p) {
            $pdf .= sprintf("%010d 00000 n \n", $p);
        }

        return $pdf."trailer << /Size 6 /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
