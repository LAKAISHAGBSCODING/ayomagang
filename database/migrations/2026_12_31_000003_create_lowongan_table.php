<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained('perusahaan')->cascadeOnDelete();
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('bidang')->index();
            $table->string('kota')->index();
            $table->string('sistem_kerja', 20);
            $table->unsignedInteger('uang_saku')->nullable(); // null = tidak dibayar
            $table->unsignedTinyInteger('durasi_bulan');
            $table->unsignedSmallInteger('kuota');
            $table->unsignedTinyInteger('maks_anggota')->default(1); // 1 = perorangan
            $table->boolean('bisa_untuk_kampus')->default(true);
            $table->text('deskripsi');
            $table->text('persyaratan');
            $table->date('batas_lamar')->index();
            $table->string('status', 20)->default('draf')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};
