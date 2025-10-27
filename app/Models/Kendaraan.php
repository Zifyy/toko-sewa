<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';
    protected $fillable = [
        'id_kategori', 'nama_kendaraan', 'merk', 'plat_nomor',
        'tahun', 'status', 'gambar', 'deskripsi'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function harga()
    {
        return $this->hasOne(Harga::class, 'id_kendaraan');
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class, 'id_kendaraan');
    }
}
