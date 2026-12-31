<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbook', function (Blueprint $table) {
            $table->id();
            $table->foreignId('magang_id')->constrained('magang')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('judul');
            $table->text('kegiatan');
            $table->text('kendala')->nullable();
            $table->string('foto_path')->nullable();
            $table->timestamps();

            $table->index(['magang_id', 'tanggal']);
        });

        Schema::create('komentar_logbook', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logbook_id')->constrained('logbook')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('isi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komentar_logbook');
        Schema::dropIfExists('logbook');
    }
};
