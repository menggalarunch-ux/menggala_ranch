<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'Reservasi';
    protected $primaryKey = 'ID_Reservasi';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_Customer',
        'ID_Paket',
        'ID_Admin',
        'Tanggal_Reservasi',
        'Jumlah_Tiket',
        'Total_Harga',
        'Status',
        'Kode_Reservasi', // Untuk Midtrans order ID
        'Midtrans_Order_ID', // Untuk menyimpan order ID dari Midtrans
        'Midtrans_Transaction_Status', // Status transaksi Midtrans
        'Midtrans_Response', // Response dari Midtrans (JSON)
        'admin_viewed_at', // Timestamp ketika admin melihat reservasi
    ];

    protected $casts = [
        'Tanggal_Reservasi' => 'date',
        'Jumlah_Tiket' => 'integer',
        'Total_Harga' => 'integer',
        'admin_viewed_at' => 'datetime',
    ];

    // Relationship
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'ID_Customer', 'ID_Customer');
    }

    public function paketWisata()
    {
        return $this->belongsTo(PaketWisata::class, 'ID_Paket', 'ID_Paket');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'ID_Reservasi', 'ID_Reservasi');
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'ID_Reservasi', 'ID_Reservasi');
    }
}
