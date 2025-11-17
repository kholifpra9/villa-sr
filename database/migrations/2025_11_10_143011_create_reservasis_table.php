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
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->date('tgl_checkin');
            $table->date('tgl_checkout');
            $table->unsignedTinyInteger('jumlah_malam')->default(1);
            $table->unsignedInteger('jumlah_tamu')->default(1);
            $table->decimal('total_bayar', 10, 2)->default(0);
            $table->enum('status', ['pending','confirmed', 'checkin', 'selesai', 'dibatalkan'])->default('pending');
            $table->string('nama_tamu')->nullable();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('properti_id')
                ->constrained('propertis')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->timestamps();

            $table->index(['tgl_checkin','tgl_checkout']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
