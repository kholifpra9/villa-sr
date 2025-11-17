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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->decimal('total_bayar', 10, 2)->default(0);
            $table->date('tgl_bayar')->nullable();
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->enum('metode', ['bayar_lunas_ditempat', 'bayar_dp_ditempat', 'transfer_dp','transfer_lunas']);
            $table->enum('status_lunas', ['belum_lunas','lunas'])->default('belum_lunas');
            $table->enum('status_bayar', ['belum_bayar', 'menunggu','terverifikasi','ditolak'])->default('belum_bayar');
            $table->foreignId('reservasi_id')
                ->constrained('reservasis')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->timestamps();

            $table->index(['status_bayar']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
