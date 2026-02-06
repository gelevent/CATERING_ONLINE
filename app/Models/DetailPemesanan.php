<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'detail_pemesanans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_pemesanan',
        'id_paket',
        'jumlah',
        'subtotal',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'jumlah' => 'integer',
        'subtotal' => 'integer',
    ];

    /**
     * Relasi: Detail Pemesanan dimiliki oleh satu Pemesanan
     */
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan');
    }

    /**
     * Relasi: Detail Pemesanan menggunakan satu Paket
     */
    public function paket()
    {
        return $this->belongsTo(Paket::class, 'id_paket');
    }

    /**
     * Accessor: Subtotal dengan format Rupiah
     */
    public function getSubtotalFormattedAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
}