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
        Schema::create('pelunasans', function (Blueprint $table) {
            $table->id();
            $table->decimal('bayar_sisa', 10, 2)->default(0);
            $table->date('tgl_pelunasan')->nullable();
            $table->string('bukti_pelunasan', 255)->nullable();
            // metode pelunasan: cash di tempat atau transfer
            $table->enum('metode', ['bayar_sisa_ditempat', 'transfer_sisa']);

            $table->foreignId('pembayaran_id')
                ->constrained('pembayarans')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->timestamps();

            $table->index(['metode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelunasans');
    }
};
