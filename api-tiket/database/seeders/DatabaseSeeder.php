<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder {
    public function run() {
        // Data Kereta dari Soal [cite: 61-91]
        DB::table('kereta_tickets')->insert([
            ['tanggal' => '2026-01-05', 'rute' => 'Jakarta GMR -> Bandung BD', 'kereta' => 'Lokal Bandung Raya', 'kelas' => 'Ekonomi', 'berangkat' => '07:10', 'tiba' => '10:05', 'durasi' => '2j 55m', 'layanan' => 'Non-AC', 'harga_normal' => 75000, 'promo' => 65000, 'kursi_tersedia' => 48],
            ['tanggal' => '2026-01-05', 'rute' => 'Jakarta GMR -> Yogyakarta YK', 'kereta' => 'Taksaka', 'kelas' => 'Eksekutif', 'berangkat' => '08:30', 'tiba' => '15:45', 'durasi' => '7j 15m', 'layanan' => 'AC, Makan', 'harga_normal' => 650000, 'promo' => 599000, 'kursi_tersedia' => 12],
        ]);

        // Data Pesawat dari Soal [cite: 132-142]
        DB::table('pesawat_tickets')->insert([
            ['tanggal' => '2026-01-05', 'rute' => 'Jakarta CGK -> Denpasar DPS', 'maskapai' => 'Garuda Indonesia', 'kelas' => 'Ekonomi', 'berangkat' => '07:00', 'tiba' => '09:55', 'durasi' => '2j 55m', 'layanan' => 'Bagasi 20kg, Snack', 'harga_normal' => 1850000, 'promo' => 1650000, 'kursi_tersedia' => 22],
        ]);
    }
}