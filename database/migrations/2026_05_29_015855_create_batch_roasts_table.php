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
    Schema::create('batch_roast', function (Blueprint $table) {
        $table->id();
        $table->string('kode_batch')->unique();
        $table->foreignId('roaster_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('panen_id')->constrained('batch_panen')->cascadeOnDelete();
        $table->string('level_sangrai'); 
        $table->date('tanggal_roast');
        $table->integer('suhu_roast')->nullable();
        $table->text('catatan')->nullable();
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_roasts');
    }
};
