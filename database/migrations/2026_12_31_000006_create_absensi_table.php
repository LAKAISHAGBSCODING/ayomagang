<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('magang_id')->constrained('magang')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('tipe', 20); // lihat App\Enums\TipeAbsen
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->boolean('is_terlambat')->default(false);
            $table->string('foto_path')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('jarak_meter')->nullable();
            $table->boolean('is_luar_area')->default(false);
            $table->string('keterangan', 500)->nullable();
            $table->timestamps();

            // Satu peserta hanya boleh punya satu absen per hari.
            $table->unique(['magang_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
