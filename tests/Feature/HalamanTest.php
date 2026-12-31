<?php

namespace Tests\Feature;

use App\Models\Logbook;
use App\Models\Magang;
use App\Models\Pendaftaran;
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
        $magang = Magang::where('peserta_id', $sari->id)->sole();

        $halaman = [
            '' => ['/', '/masuk', '/daftar'],
            'sari' => ['/peserta', '/peserta/pendaftaran', '/peserta/absensi', '/peserta/logbook', '/peserta/logbook/create', '/peserta/magang', '/profil',
                route('laporan.show', $magang), route('peserta.logbook.show', Logbook::where('magang_id', $magang->id)->first()), route('peserta.logbook.edit', Logbook::where('magang_id', $magang->id)->first())],
            'nadia' => ['/peserta', '/peserta/pendaftaran', '/peserta/pendaftaran/baru', '/peserta/magang', '/peserta/absensi', '/peserta/logbook'],
            'yoga' => ['/peserta', route('peserta.pendaftaran.show', Pendaftaran::where('ketua_id', $user('raka')->id)->sole())],
            'mega' => [route('peserta.pendaftaran.show', Pendaftaran::where('ketua_id', $user('mega')->id)->sole())],
            'rina' => ['/pembimbing',
                '/pembimbing/pendaftaran', '/pembimbing/pendaftaran?status=dikirim', route('pembimbing.pendaftaran.show', Pendaftaran::where('ketua_id', $user('raka')->id)->sole()), '/pembimbing/magang?semua=1', route('pembimbing.magang.show', $magang)],
            'hendra' => ['/pembimbing', route('pembimbing.magang.show', $magang), route('laporan.show', $magang)],
            'admin' => ['/admin', '/admin/magang', '/admin/instansi', '/admin/aturan-absen', '/admin/tim', '/admin/pengguna', '/admin/pengguna?cari=sari', '/admin/pengguna/create', "/admin/pengguna/{$sari->id}/edit", '/admin/ulasan', '/profil'],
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
