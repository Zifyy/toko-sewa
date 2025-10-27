<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $fillable = [
        'id_rental', 'metode_pembayaran',
        'status_pembayaran', 'total_bayar', 'bukti_pembayaran'
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class, 'id_rental');
    }

    public function detail()
    {
        return $this->hasMany(DetailPembayaran::class, 'id_pembayaran');
    }
}
