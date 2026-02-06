<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPembayaran extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jenis_pembayarans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_pembayaran',
        'aktif',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'aktif' => 'boolean',
    ];

    /**
     * Relasi: Jenis Pembayaran memiliki banyak Detail Jenis Pembayaran
     */
    public function detailJenisPembayarans()
    {
        return $this->hasMany(DetailJenisPembayaran::class, 'id_jenis_pembayaran');
    }

    /**
     * Relasi: Jenis Pembayaran digunakan di banyak Pemesanan
     */
    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'id_jenis_pembayaran');
    }

    /**
     * Scope: Hanya metode pembayaran yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }
}