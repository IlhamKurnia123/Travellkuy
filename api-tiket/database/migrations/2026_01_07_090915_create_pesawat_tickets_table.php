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
    Schema::create('pesawat_tickets', function ($table) {
        $table->id();
        $table->date('tanggal'); // [cite: 92]
        $table->string('rute'); // [cite: 93]
        $table->string('maskapai'); // [cite: 94]
        $table->string('kelas'); // [cite: 95]
        $table->time('berangkat'); // [cite: 113]
        $table->time('tiba'); // [cite: 114]
        $table->string('durasi'); // [cite: 115]
        $table->string('layanan'); // [cite: 116]
        $table->integer('harga_normal'); // [cite: 117]
        $table->integer('promo'); // [cite: 118]
        $table->integer('kursi_tersedia'); // [cite: 119]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesawat_tickets');
    }
};
