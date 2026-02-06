<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'aktif',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'harga' => 'integer',
        'stok' => 'integer',
        'aktif' => 'boolean',
    ];

    /**
     * Relasi: Paket memiliki banyak Detail Pemesanan
     */
    public function detailPemesanans()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_paket');
    }

    /**
     * Scope: Hanya paket yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Accessor: Harga dengan format Rupiah
     */
    public function getHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Accessor: URL gambar lengkap
     */
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/paket/' . $this->gambar);
        }
        return asset('images/default-paket.jpg');
    }
}