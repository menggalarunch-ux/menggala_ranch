<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketWisata extends Model
{
    use HasFactory;

    protected $table = 'PaketWisata';
    protected $primaryKey = 'ID_Paket';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_Admin',
        'Nama_Paket',
        'Lokasi',
        'Deskripsi_Paket',
        'Deskripsi_Singkat',
        'Harga_Tiket',
        'Durasi_Kunjungan',
        'Gambar_Card',
        'Gambar_Detail',
        'Fasilitas',
        'Aktivitas',
        'Galeri',
        'FAQ',
        'Status',
        'Slug',
    ];

    protected $casts = [
        'Fasilitas' => 'array',
        'Aktivitas' => 'array',
        'Galeri' => 'array',
        'FAQ' => 'array',
        'Harga_Tiket' => 'integer',
    ];

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class, 'ID_Paket', 'ID_Paket');
    }
}
