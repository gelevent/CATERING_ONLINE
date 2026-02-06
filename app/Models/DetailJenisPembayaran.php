<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailJenisPembayaran extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'detail_jenis_pembayarans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_jenis_pembayaran',
        'nama_bank',
        'nomor_rekening',
        'atas_nama',
        'aktif',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'aktif' => 'boolean',
    ];

    /**
     * Relasi: Detail Jenis Pembayaran dimiliki oleh Jenis Pembayaran
     */
    public function jenisPembayaran()
    {
        return $this->belongsTo(JenisPembayaran::class, 'id_jenis_pembayaran');
    }

    /**
     * Relasi: Detail Jenis Pembayaran digunakan di banyak Pemesanan
     */
    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'id_detail_jenis_pembayaran');
    }

    /**
     * Scope: Hanya detail pembayaran yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Accessor: Format nomor rekening (masking)
     */
    public function getNomorRekeningMaskedAttribute()
    {
        $length = strlen($this->nomor_rekening);
        if ($length <= 4) {
            return $this->nomor_rekening;
        }
        return str_repeat('*', $length - 4) . substr($this->nomor_rekening, -4);
    }
}