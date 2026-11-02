<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kib_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('unit_id')->constrained()->restrictOnDelete();
            $table->string('kode_barang', 30);
            $table->unsignedInteger('nup');
            $table->string('nama_barang');
            $table->unsignedSmallInteger('tahun_perolehan');
            $table->decimal('nilai_perolehan', 20, 2);
            $table->string('asal_usul', 50);
            $table->string('kondisi', 20);
            $table->string('status', 20)->default('aktif');
            $table->json('atribut')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
