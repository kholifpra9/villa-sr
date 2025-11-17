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
        Schema::create('propertis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_properti', 10)->unique();
            $table->string('nama_properti', 60);
            $table->string('deskripsi_properti', 255)->nullable();
            $table->string('gambar_properti', 255)->nullable();
            $table->string('tipe_properti', 60);
            $table->decimal('tarif_weekend', 10, 2)->default(0);
            $table->decimal('tarif_weekday', 10, 2)->default(0);
            $table->unsignedInteger('jumlah_unit')->default(0);
            $table->unsignedInteger('kapasitas')->default(2);
            $table->enum('status', ['tersedia','tidak_tersedia'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propertis');
    }
};
