<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'Pembayaran';
    protected $primaryKey = 'ID_Pembayaran';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_Reservasi',
        'Tanggal_Pembayaran',
        'Metode_Pembayaran',
        'Jumlah_Pembayaran',
        'Status_Pembayaran',
    ];

    protected $casts = [
        'Tanggal_Pembayaran' => 'datetime',
        'Jumlah_Pembayaran' => 'integer',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'ID_Reservasi', 'ID_Reservasi');
    }
}
