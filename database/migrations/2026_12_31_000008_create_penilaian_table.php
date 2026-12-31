<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('magang_id')->unique()->constrained('magang')->cascadeOnDelete();
            $table->foreignId('dinilai_oleh')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('kedisiplinan');
            $table->unsignedTinyInteger('kerja_sama');
            $table->unsignedTinyInteger('komunikasi');
            $table->unsignedTinyInteger('inisiatif');
            $table->unsignedTinyInteger('kemampuan_teknis');
            $table->decimal('nilai_akhir', 5, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
