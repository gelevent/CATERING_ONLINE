<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relasi: User (pelanggan) memiliki satu profil pelanggan
     */
    public function pelanggan()
    {
        return $this->hasOne(Pelanggan::class, 'id_user');
    }

    /**
     * Relasi: User (kurir) memiliki banyak pengiriman
     */
    public function pengirimen()
    {
        return $this->hasMany(Pengiriman::class, 'id_kurir');
    }

    /**
     * Cek apakah user adalah admin atau owner
     */
    public function isAdmin()
    {
        return in_array($this->role, ['admin', 'owner']);
    }

    /**
     * Cek apakah user adalah pelanggan
     */
    public function isCustomer()
    {
        return $this->role === 'pelanggan';
    }

    /**
     * Cek apakah user adalah kurir
     */
    public function isKurir()
    {
        return $this->role === 'kurir';
    }
}