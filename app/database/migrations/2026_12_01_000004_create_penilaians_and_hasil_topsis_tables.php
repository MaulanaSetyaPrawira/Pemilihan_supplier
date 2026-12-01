<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 50);
            $table->foreignId('jenis_ikan_id')->constrained('jenis_ikans')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriterias')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedTinyInteger('nilai');
            $table->timestamps();

            $table->unique(['periode', 'jenis_ikan_id', 'supplier_id', 'kriteria_id'], 'penilaian_unique');
        });

        Schema::create('hasil_topsis', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 50);
            $table->foreignId('jenis_ikan_id')->constrained('jenis_ikans')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->decimal('d_plus', 10, 6);
            $table->decimal('d_minus', 10, 6);
            $table->decimal('nilai_preferensi', 10, 6);
            $table->unsignedInteger('peringkat');
            $table->json('bobot_snapshot');
            $table->timestamps();

            $table->unique(['periode', 'jenis_ikan_id', 'supplier_id'], 'hasil_topsis_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_topsis');
        Schema::dropIfExists('penilaians');
    }
};
