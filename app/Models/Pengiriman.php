<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengirimen';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_pemesanan',
        'id_kurir',
        'status_pengiriman',
        'tanggal_kirim',
        'tanggal_terima',
        'catatan_kurir',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'tanggal_kirim' => 'datetime',
        'tanggal_terima' => 'datetime',
    ];

    /**
     * Relasi: Pengiriman dimiliki oleh satu Pemesanan
     */
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan');
    }

    /**
     * Relasi: Pengiriman ditangani oleh satu Kurir (User)
     */
    public function kurir()
    {
        return $this->belongsTo(User::class, 'id_kurir');
    }

    /**
     * Accessor: Status pengiriman dengan label
     */
    public function getStatusPengirimanLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Pengiriman',
            'in_transit' => 'Dalam Pengiriman',
            'delivered' => 'Terkirim',
            'failed' => 'Gagal',
        ];
        return $labels[$this->status_pengiriman] ?? $this->status_pengiriman;
    }

    /**
     * Accessor: Nama kurir
     */
    public function getNamaKurirAttribute()
    {
        return $this->kurir->name ?? '-';
    }
}