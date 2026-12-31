<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perusahaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemilik_id')->constrained('users')->restrictOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('bidang');
            $table->string('kota')->index();
            $table->string('alamat');
            $table->string('website')->nullable();
            $table->text('deskripsi');

            // Verifikasi oleh admin
            $table->string('status', 20)->default('menunggu')->index();
            $table->string('catatan_verifikasi')->nullable();

            // Aturan absen, diatur oleh masing-masing perusahaan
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

        // Satu perusahaan punya banyak pembimbing.
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('perusahaan_id')->nullable()->after('role')
                ->constrained('perusahaan')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('perusahaan_id');
        });

        Schema::dropIfExists('perusahaan');
    }
};
