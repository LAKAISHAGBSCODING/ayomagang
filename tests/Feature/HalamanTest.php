<?php

namespace Tests\Feature;

use App\Models\Lamaran;
use App\Models\Logbook;
use App\Models\Lowongan;
use App\Models\Magang;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    /** Buka semua halaman dengan data contoh, pastikan tidak ada yang error. */
    public function test_semua_halaman_terbuka(): void
    {
        $this->travelTo('2027-02-03 07:50:00');
        $this->seed(DatabaseSeeder::class);
        $user = fn (string $nama) => User::where('email', "{$nama}@example.com")->sole();
        $sari = $user('sari');
        $web = Lowongan::where('judul', 'iOS Developer')->sole();
        $magang = Magang::where('peserta_id', $sari->id)->sole();

        $halaman = [
            '' => ['/', '/lowongan', route('lowongan.show', $web), '/tentang', '/masuk', '/daftar'],
            'sari' => ['/peserta', '/peserta/lamaran', '/peserta/absensi', '/peserta/logbook', '/peserta/logbook/create', '/peserta/magang', '/profil',
                route('laporan.show', $magang), route('peserta.logbook.show', Logbook::where('magang_id', $magang->id)->first()), route('peserta.logbook.edit', Logbook::where('magang_id', $magang->id)->first())],
            'nadia' => ['/peserta', '/peserta/magang', '/peserta/absensi', '/peserta/logbook'],
            'yoga' => ['/peserta', route('peserta.lamaran.show', Lamaran::where('ketua_id', $user('raka')->id)->sole()), route('peserta.lamaran.create', $web)],
            'mega' => [route('peserta.lamaran.show', Lamaran::where('ketua_id', $user('mega')->id)->sole())],
            'rina' => ['/pembimbing', '/pembimbing/lowongan', '/pembimbing/lowongan/create', route('pembimbing.lowongan.edit', $web),
                '/pembimbing/lamaran', '/pembimbing/lamaran?status=dikirim', route('pembimbing.lamaran.show', Lamaran::where('ketua_id', $user('raka')->id)->sole()), '/pembimbing/magang?semua=1', route('pembimbing.magang.show', $magang)],
            'hendra' => ['/pembimbing', route('pembimbing.magang.show', $magang), route('laporan.show', $magang)],
            'admin' => ['/admin', '/admin/magang', '/admin/instansi', '/admin/aturan-absen', '/admin/tim', '/admin/pengguna', '/admin/pengguna?cari=sari', '/admin/ulasan', '/profil'],
        ];

        foreach ($halaman as $nama => $daftar) {
            if ($nama !== '') {
                $this->actingAs($user($nama));
            }

            foreach ($daftar as $url) {
                $this->assertSame(200, $this->get($url)->status(), "Gagal: {$nama} membuka {$url}");
            }
        }
    }
}
