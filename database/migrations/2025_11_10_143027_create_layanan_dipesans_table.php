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
        Schema::create('layanan_dipesans', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('jumlah')->default(1);
            $table->decimal('total_harga', 10, 2)->default(0);
            $table->foreignId('reservasi_id')
                ->constrained('reservasis')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('layanan_tambahan_id')
                ->constrained('layanan_tambahans')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_dipesans');
    }
};
