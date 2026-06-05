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
        Schema::create('batch_panen', function (Blueprint $table) {
            $table->id();
            $table->string('kode_batch')->unique();
            $table->foreignId('petani_id')->constrained('users')->cascadeOnDelete();
            $table->string('varietas');
            $table->string('lokasi');   
            $table->date('tanggal_panen');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_panens');
    }
};
