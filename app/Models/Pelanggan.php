<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_user',
        'no_telp',
        'alamat',
    ];

    /**
     * Relasi: Pelanggan dimiliki oleh satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Relasi: Pelanggan memiliki banyak Pemesanan
     */
    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'id_pelanggan');
    }

    /**
     * Accessor: Nama pelanggan dari relasi user
     */
    public function getNamaAttribute()
    {
        return $this->user->name ?? '';
    }

    /**
     * Accessor: Email pelanggan dari relasi user
     */
    public function getEmailAttribute()
    {
        return $this->user->email ?? '';
    }
}