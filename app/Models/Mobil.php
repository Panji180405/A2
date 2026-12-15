<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database
    protected $table = 'mobils';

    // Menentukan primary key tabel
    protected $primaryKey = 'id_mobil';

    // Kolom yang boleh diisi (mass assignable)
    protected $fillable = [
        'nama_mobil',
        'merek',
        'plat_nomor',
        'harga_sewa',
        'status'
    ];
}