<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    private function isi(User $user, array $data = []): array
    {
        return ['name' => $user->name, 'email' => $user->email, 'role' => $user->role->value, 'is_aktif' => 1, ...$data];
    }

    public function test_admin_mengubah_role_dan_password(): void
    {
        $admin = $this->buatUser(Role::Admin);
        $user = $this->buatPeserta();
        $url = route('admin.pengguna.update', $user);

        $this->actingAs($admin)->put($url, $this->isi($user, ['role' => 'pembimbing', 'password' => 'sandi-baru-1']))->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->isPembimbing());
        $this->assertTrue(Hash::check('sandi-baru-1', $user->fresh()->password));

        // Password dikosongkan berarti tidak berubah.
        $this->put($url, $this->isi($user, ['name' => 'Nama Baru', 'password' => '']))->assertSessionHasNoErrors();
        $this->assertSame('Nama Baru', $user->fresh()->name);
        $this->assertTrue(Hash::check('sandi-baru-1', $user->fresh()->password));
    }

    public function test_admin_tidak_bisa_mengunci_dirinya_sendiri(): void
    {
        $admin = $this->buatUser(Role::Admin);

        $this->actingAs($admin)->put(route('admin.pengguna.update', $admin), $this->isi($admin, ['role' => 'peserta', 'is_aktif' => 0]))->assertSessionHasNoErrors();
        $this->assertTrue($admin->fresh()->isAdmin());
        $this->assertTrue($admin->fresh()->is_aktif);

        $this->delete(route('admin.pengguna.destroy', $admin))->assertForbidden();
    }

    public function test_akun_yang_terhubung_ke_magang_dijaga(): void
    {
        $magang = $this->buatMagang();
        $this->actingAs($this->buatUser(Role::Admin));

        foreach ([$magang->peserta, $magang->pembimbing] as $user) {
            $this->put(route('admin.pengguna.update', $user), $this->isi($user, ['role' => 'admin']))->assertSessionHasErrors('role');
            $this->delete(route('admin.pengguna.destroy', $user))->assertSessionHas('gagal');
            $this->assertNotNull($user->fresh());
        }
    }

    public function test_akun_tanpa_riwayat_magang_bisa_dihapus(): void
    {
        $peserta = $this->buatPeserta();
        $this->kirimPendaftaran($peserta);

        $this->actingAs($this->buatUser(Role::Admin))->delete(route('admin.pengguna.destroy', $peserta))->assertSessionHas('sukses');
        $this->assertNull($peserta->fresh());
    }

    public function test_selain_admin_ditolak(): void
    {
        $peserta = $this->buatPeserta();

        $this->actingAs($this->buatUser(Role::Pembimbing))->put(route('admin.pengguna.update', $peserta), $this->isi($peserta))->assertForbidden();
        $this->actingAs($peserta)->get(route('admin.pengguna.edit', $peserta))->assertForbidden();
    }

    public function test_ganti_password_mengeluarkan_perangkat_lain(): void
    {
        $peserta = $this->buatPeserta();
        $this->post('/masuk', ['email' => $peserta->email, 'password' => 'password']);
        $this->get('/peserta')->assertOk();

        // Seolah-olah admin mengganti password dari perangkat lain.
        User::whereKey($peserta->id)->update(['password' => Hash::make('sandi-baru-1')]);
        $this->app['auth']->forgetGuards();

        $this->get('/peserta')->assertRedirect(route('masuk'));
    }

    public function test_tombol_perbarui_database_muncul_kalau_ada_migration_baru(): void
    {
        $this->actingAs($this->buatUser(Role::Admin))->get('/admin')->assertDontSee('Database perlu diperbarui');

        DB::table('migrations')->where('migration', 'like', '%create_ulasan_table')->delete();
        $this->get('/admin')->assertSee('Database perlu diperbarui');
    }
}
