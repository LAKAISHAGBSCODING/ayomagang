<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Web ini dipakai satu instansi, jadi tabelnya selalu berisi satu baris.
        Schema::create('instansi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('bidang');
            $table->string('kota');
            $table->string('alamat');
            $table->string('website')->nullable();
            $table->text('deskripsi');

            // Pendaftaran
            $table->boolean('is_pendaftaran_buka')->default(true);
            $table->text('syarat')->nullable();
            $table->unsignedTinyInteger('maks_anggota')->default(5); // 1 = tidak menerima kelompok

            // Aturan absen
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('radius_meter')->default(300);
            $table->time('jam_masuk')->default('08:00:00');
            $table->time('jam_pulang')->default('16:00:00');
            $table->unsignedSmallInteger('toleransi_menit')->default(15);
            $table->json('hari_kerja'); // 1 = Senin ... 7 = Minggu
            $table->json('hari_wfh');
            $table->timestamps();
        });

        // Isi awal, supaya web langsung jalan. Admin menggantinya di menu Instansi.
        DB::table('instansi')->insert([
            'nama' => 'Nama Instansi',
            'bidang' => 'Bidang instansi',
            'kota' => 'Kota',
            'alamat' => 'Alamat instansi',
            'deskripsi' => 'Ceritakan instansi ini di menu Instansi.',
            'hari_kerja' => json_encode([1, 2, 3, 4, 5]),
            'hari_wfh' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('instansi');
    }
};
