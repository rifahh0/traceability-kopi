<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up() {
    Schema::create('produk_toko', function (Blueprint $table) {
        $table->id();
        $table->string('kode_produk')->unique();
        $table->foreignId('toko_id')->constrained('users')->cascadeOnDelete();
        // Menghubungkan ke hasil sangrai roaster
        $table->foreignId('roast_id')->constrained('batch_roast')->cascadeOnDelete();
        $table->date('tanggal_kemas');
        $table->string('lokasi_rak');
        $table->decimal('harga', 12, 2);
        $table->string('status')->default('available');
        $table->string('qr_path')->nullable(); // Tempat menyimpan gambar QR Code
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_tokos');
    }
};
