<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pemesanans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_pelanggan',
        'id_jenis_pembayaran',
        'id_detail_jenis_pembayaran',
        'tanggal_pemesanan',
        'total_harga',
        'status_pembayaran',
        'payment_proof',
        'catatan_pelanggan',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'tanggal_pemesanan' => 'date',
        'total_harga' => 'integer',
    ];

    /**
     * Relasi: Pemesanan dimiliki oleh satu Pelanggan
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    /**
     * Relasi: Pemesanan menggunakan satu Jenis Pembayaran
     */
    public function jenisPembayaran()
    {
        return $this->belongsTo(JenisPembayaran::class, 'id_jenis_pembayaran');
    }

    /**
     * Relasi: Pemesanan menggunakan satu Detail Jenis Pembayaran
     */
    public function detailJenisPembayaran()
    {
        return $this->belongsTo(DetailJenisPembayaran::class, 'id_detail_jenis_pembayaran');
    }

    /**
     * Relasi: Pemesanan memiliki banyak Detail Pemesanan
     */
    public function detailPemesanans()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_pemesanan');
    }

    /**
     * Relasi: Pemesanan memiliki satu Pengiriman
     */
    public function pengiriman()
    {
        return $this->hasOne(Pengiriman::class, 'id_pemesanan');
    }

    /**
     * Accessor: URL bukti pembayaran lengkap
     */
    public function getPaymentProofUrlAttribute()
    {
        if ($this->payment_proof) {
            return asset('storage/payment_proof/' . $this->payment_proof);
        }
        return null;
    }

    /**
     * Accessor: Status pembayaran dengan label
     */
    public function getStatusPembayaranLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Lunas',
            'rejected' => 'Ditolak',
        ];
        return $labels[$this->status_pembayaran] ?? $this->status_pembayaran;
    }

    /**
     * Accessor: Total harga dengan format Rupiah
     */
    public function getTotalHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }
}