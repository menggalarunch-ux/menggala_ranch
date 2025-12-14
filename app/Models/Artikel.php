<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Artikel extends Model
{
    protected $table = 'Artikel';
    protected $primaryKey = 'ID_Artikel';
    public $timestamps = false;

    protected $fillable = [
        'ID_Admin',
        'Judul_Artikel',
        'Slug',
        'Deskripsi_Singkat',
        'Isi_Artikel',
        'Gambar_Utama',
        'Galeri_Gambar',
        'Nama_Event',
        'Tanggal_Event',
        'Waktu_Event',
        'Lokasi_Event',
        'Status_Event',
        'Apakah_Sudah_Dilakukan',
        'Kategori',
        'Status',
        'Tanggal_Dibuat',
        'Tanggal_Diupdate',
        'Tanggal_Publish',
        'Jumlah_Dilihat',
    ];

    protected $casts = [
        'Galeri_Gambar' => 'array',
        'Apakah_Sudah_Dilakukan' => 'boolean',
        'Tanggal_Event' => 'date',
        'Waktu_Event' => 'datetime',
        'Tanggal_Dibuat' => 'datetime',
        'Tanggal_Diupdate' => 'datetime',
        'Tanggal_Publish' => 'datetime',
        'Jumlah_Dilihat' => 'integer',
    ];

    // Relasi ke Admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'ID_Admin', 'ID_Admin');
    }

    // Helper method untuk generate slug
    public static function generateSlug($judul)
    {
        $slug = strtolower($judul);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Cek apakah slug sudah ada, jika ya tambahkan angka
        $originalSlug = $slug;
        $counter = 1;
        while (self::where('Slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    // Scope untuk artikel yang published
    public function scopePublished($query)
    {
        return $query->where('Status', 'Published');
    }

    // Scope untuk artikel yang sudah dilakukan
    public function scopeSudahDilakukan($query)
    {
        return $query->where('Apakah_Sudah_Dilakukan', true);
    }

    // Scope untuk artikel yang akan datang
    public function scopeAkanDatang($query)
    {
        return $query->where('Apakah_Sudah_Dilakukan', false);
    }
}
