<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kriteria', 10)->unique();
            $table->string('nama_kriteria', 120);
            $table->enum('tipe', ['benefit', 'cost']);
            $table->unsignedTinyInteger('skor_kepentingan');
            $table->decimal('bobot_normalisasi', 8, 4);
            $table->timestamps();
        });

        Schema::create('sub_kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id')->constrained('kriterias')->onDelete('cascade');
            $table->unsignedTinyInteger('nilai');
            $table->string('keterangan', 255);
            $table->timestamps();

            $table->unique(['kriteria_id', 'nilai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_kriterias');
        Schema::dropIfExists('kriterias');
    }
};
