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
        Schema::create('produk', function (Blueprint $table) {
            $table->string('produk_id')->primary();
            $table->string('nama_produk', 100);
            $table->string('admin_id')->unsigned()->nullable();
            $table->string('kategori_id')->unsigned();
            $table->string('cabang_id')->unsigned()->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 10, 2);
            $table->integer('stok');
            $table->string('gambar', 255)->nullable();
            $table->string('slug')->unique()->nullable();
            $table->timestamps();

            $table->foreign('admin_id')->references('admin_id')->on('admin')->onDelete('set null');
            $table->foreign('kategori_id')->references('kategori_id')->on('kategori_produk')->onDelete('restrict');
            $table->foreign('cabang_id')->references('cabang_id')->on('cabang')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
