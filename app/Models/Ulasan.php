<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    use HasFactory;

    protected $table = 'Ulasan';
    protected $primaryKey = 'ID_Ulasan';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID_Customer',
        'ID_Paket',
        'Rating',
        'Aspek_Dinilai',
        'Komentar',
        'Tanggal_Ulasan',
        'Status',
        'admin_viewed_at', // Timestamp ketika admin melihat ulasan
    ];

    protected $casts = [
        'Tanggal_Ulasan' => 'date',
        'Rating' => 'integer',
        'admin_viewed_at' => 'datetime',
        'Aspek_Dinilai' => 'string', // varchar(255), bukan text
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
    
    public function reservasi()
    {
        // Optional: jika ada relasi melalui customer dan reservasi
        return $this->hasOneThrough(
            Reservasi::class,
            Customer::class,
            'ID_Customer', // Foreign key on customer table
            'ID_Customer', // Foreign key on reservasi table
            'ID_Customer', // Local key on ulasan table
            'ID_Customer'  // Local key on customer table
        );
    }
}

