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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('transaksi_id')->primary();
            $table->string('pesanan_id')->unsigned();
            $table->string('metode', 50);
            $table->enum('status', ['pending', 'menunggu_konfirmasi', 'paid', 'cancelled'])->default('pending');
            $table->timestamp('tanggal_transaksi')->nullable();
            $table->string('bukti_pembayaran')->nullable();

            $table->foreign('pesanan_id')->references('pesanan_id')->on('pesanan')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
