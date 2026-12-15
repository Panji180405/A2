<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewan extends Model
{
    use HasFactory;

    protected $table = 'penyewans';
    protected $primaryKey = 'id_penyewan';

    protected $fillable = [
        'id_pelanggan',
        'id_mobil',
        'tanggal_sewa',
        'tanggal_kembali',
        'total_harga',
        'status_transaksi'
    ];

    // Relasi mengambil data Pelanggan yang menyewa
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    // Relasi mengambil data Mobil yang disewa
    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'id_mobil');
    }
}