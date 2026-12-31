<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Tests\TestCase;

class AkunTest extends TestCase
{
    public function test_peserta_bisa_daftar_lalu_masuk(): void
    {
        $this->post('/daftar', ['name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect(route('peserta.pendaftaran.create'));

        $this->post('/keluar');
        $this->assertGuest();

        $this->post('/masuk', ['email' => 'budi@example.com', 'password' => 'rahasia123'])->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertRedirect(route('peserta.dashboard'));
    }

    public function test_role_dari_form_pendaftaran_diabaikan(): void
    {
        $this->post('/daftar', ['name' => 'X', 'email' => 'x@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'role' => 'admin']);

        $this->assertTrue(User::sole()->isPeserta());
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
        $this->actingAs($this->buatUser(Role::Admin))->put(route('admin.pengguna.update', $peserta), ['name' => 'A', 'email' => $peserta->email, 'role' => 'peserta', 'is_aktif' => 0]);

        $this->actingAs($peserta->fresh())->get('/peserta')->assertRedirect(route('masuk'));
        $this->assertGuest();
    }

    public function test_admin_dibuat_dari_terminal(): void
    {
        $this->artisan('admin:buat')
            ->expectsQuestion('Nama', 'Kepala Admin')
            ->expectsQuestion('Email', 'kepala@example.com')
            ->expectsQuestion('Password (minimal 10 karakter, tidak terlihat saat diketik)', 'sangat-rahasia')
            ->assertSuccessful();

        $this->assertTrue(User::where('email', 'kepala@example.com')->sole()->isAdmin());
    }
}
