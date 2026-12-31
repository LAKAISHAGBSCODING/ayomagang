<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lamaran_id')->constrained('lamaran')->restrictOnDelete();
            $table->foreignId('lowongan_id')->constrained('lowongan')->restrictOnDelete();
            $table->foreignId('perusahaan_id')->constrained('perusahaan')->restrictOnDelete();
            $table->foreignId('peserta_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('pembimbing_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('status', 20)->default('aktif')->index();
            $table->timestamps();

            $table->unique(['lamaran_id', 'peserta_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magang');
    }
};
