<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Customer extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $table = 'Customer';
    protected $primaryKey = 'ID_Customer';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'Nama_Customer',
        'Email',
        'No_HP',
        'Tanggal_Daftar',
        'Password',
        'Status',
        'Foto_Customer',
    ];

    protected $hidden = [
        'Password',
    ];

    protected $casts = [
        'Tanggal_Daftar' => 'date',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [
            'type' => 'customer',
            'email' => $this->Email,
        ];
    }

    /**
     * Get the password for authentication.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class, 'ID_Customer', 'ID_Customer');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'ID_Customer', 'ID_Customer');
    }
}
