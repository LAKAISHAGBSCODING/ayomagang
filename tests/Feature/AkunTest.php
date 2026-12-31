<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Tests\TestCase;

class AkunTest extends TestCase
{
    public function test_peserta_bisa_daftar_lalu_masuk(): void
    {
        $this->post('/daftar', ['name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'role' => 'peserta'])
            ->assertRedirect(route('profil.edit'));

        $this->post('/keluar');
        $this->assertGuest();

        $this->post('/masuk', ['email' => 'budi@example.com', 'password' => 'rahasia123'])->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertRedirect(route('peserta.dashboard'));
    }

    public function test_tidak_bisa_daftar_sebagai_admin(): void
    {
        $this->post('/daftar', ['name' => 'X', 'email' => 'x@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'role' => 'admin'])
            ->assertSessionHasErrors('role');

        $this->assertSame(0, User::count());
    }

    public function test_halaman_role_lain_ditolak(): void
    {
        $peserta = $this->buatPeserta();

        $this->actingAs($peserta)->get('/admin')->assertForbidden();
        $this->actingAs($peserta)->get('/pembimbing')->assertForbidden();
        $this->actingAs($this->buatUser(Role::Admin))->get('/admin')->assertOk();
    }

    public function test_akun_nonaktif_dikeluarkan(): void
    {
        $peserta = $this->buatPeserta();
        $this->actingAs($this->buatUser(Role::Admin))->put(route('admin.pengguna.update', $peserta));

        $this->actingAs($peserta->fresh())->get('/peserta')->assertRedirect(route('masuk'));
        $this->assertGuest();
    }
}
