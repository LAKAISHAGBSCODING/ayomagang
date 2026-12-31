<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamaran', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 12)->unique();
            $table->foreignId('lowongan_id')->constrained('lowongan')->cascadeOnDelete();
            $table->foreignId('ketua_id')->constrained('users')->cascadeOnDelete();
            $table->text('motivasi');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('surat_pengantar_path')->nullable();
            $table->string('status', 20)->default('dikirim')->index();
            $table->string('alasan_tolak', 500)->nullable();

            $table->dateTime('wawancara_pada')->nullable();
            $table->string('wawancara_tempat')->nullable();
            $table->timestamps();
        });

        Schema::create('anggota_lamaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lamaran_id')->constrained('lamaran')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('konfirmasi', 20)->default('menunggu'); // menunggu, setuju, menolak
            $table->timestamps();

            $table->unique(['lamaran_id', 'user_id']);
        });

        Schema::create('riwayat_lamaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lamaran_id')->constrained('lamaran')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20);
            $table->string('catatan', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_lamaran');
        Schema::dropIfExists('anggota_lamaran');
        Schema::dropIfExists('lamaran');
    }
};
