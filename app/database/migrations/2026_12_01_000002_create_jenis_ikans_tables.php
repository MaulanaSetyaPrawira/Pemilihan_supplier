<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_ikans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ikan', 10)->unique();
            $table->string('nama_ikan', 80);
            $table->timestamps();
        });

        Schema::create('supplier_ikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('jenis_ikan_id')->constrained('jenis_ikans')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['supplier_id', 'jenis_ikan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_ikan');
        Schema::dropIfExists('jenis_ikans');
    }
};
