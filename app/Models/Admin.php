<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Admin extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $table = 'Admin';
    protected $primaryKey = 'ID_Admin';
    public $incrementing = false; // ID_Admin tidak auto_increment
    public $timestamps = false;

    protected $fillable = [
        'Nama_Admin',
        'Username',
        'Password',
        'Foto_Admin',
    ];

    protected $hidden = [
        'Password',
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
            'type' => 'admin',
            'username' => $this->Username,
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
}

