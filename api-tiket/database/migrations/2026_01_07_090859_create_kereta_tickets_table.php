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
    Schema::create('kereta_tickets', function ($table) {
        $table->id();
        $table->date('tanggal'); // [cite: 53]
        $table->string('rute'); // [cite: 54]
        $table->string('kereta'); // [cite: 55]
        $table->string('kelas'); // [cite: 56]
        $table->time('berangkat'); // [cite: 56]
        $table->time('tiba'); // [cite: 56]
        $table->string('durasi'); // [cite: 56]
        $table->string('layanan'); // [cite: 57]
        $table->integer('harga_normal'); // [cite: 58]
        $table->integer('promo'); // [cite: 59]
        $table->integer('kursi_tersedia'); // [cite: 60]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kereta_tickets');
    }
};
