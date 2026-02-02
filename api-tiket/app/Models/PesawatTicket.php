<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PesawatTicket extends Model {
    protected $table = 'pesawat_tickets';
    protected $fillable = ['tanggal', 'rute', 'maskapai', 'kelas', 'berangkat', 'tiba', 'durasi', 'layanan', 'harga_normal', 'promo', 'kursi_tersedia'];
}