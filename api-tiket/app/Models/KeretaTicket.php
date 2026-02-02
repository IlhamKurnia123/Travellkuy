<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class KeretaTicket extends Model {
    protected $table = 'kereta_tickets';
    protected $fillable = ['tanggal', 'rute', 'kereta', 'kelas', 'berangkat', 'tiba', 'durasi', 'layanan', 'harga_normal', 'promo', 'kursi_tersedia'];
}