<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\JenisPembayaran;
use App\Models\DetailJenisPembayaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Users
        $owner = User::create([
            'name' => 'Owner Catering',
            'email' => 'owner@catering.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $admin = User::create([
            'name' => 'Admin Catering',
            'email' => 'admin@catering.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $kurir = User::create([
            'name' => 'Kurir 1',
            'email' => 'kurir@catering.com',
            'password' => Hash::make('password123'),
            'role' => 'kurir',
        ]);

        $pelangganUser = User::create([
            'name' => 'Pelanggan Satu',
            'email' => 'pelanggan@catering.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);

        // Create Pelanggan Profile
        Pelanggan::create([
            'id_user' => $pelangganUser->id,
            'no_telp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 123, Jakarta Pusat',
        ]);

        // Create Paket
        Paket::create([
            'nama_paket' => 'Nasi Box A',
            'deskripsi' => 'Nasi putih, ayam goreng, sayur asem, sambal, kerupuk',
            'harga' => 25000,
            'stok' => 100,
            'gambar' => null,
            'aktif' => true,
        ]);

        Paket::create([
            'nama_paket' => 'Nasi Box B',
            'deskripsi' => 'Nasi putih, rendang, tumis kangkung, sambal, kerupuk',
            'harga' => 35000,
            'stok' => 50,
            'gambar' => null,
            'aktif' => true,
        ]);

        Paket::create([
            'nama_paket' => 'Prasmanan Standar',
            'deskripsi' => 'Menu prasmanan untuk 50 orang: nasi, 2 menu utama, 2 sayur, sambal, kerupuk',
            'harga' => 2500000,
            'stok' => 20,
            'gambar' => null,
            'aktif' => true,
        ]);

        // Create Jenis Pembayaran
        $transferBank = JenisPembayaran::create([
            'nama_pembayaran' => 'Transfer Bank',
            'aktif' => true,
        ]);

        $eWallet = JenisPembayaran::create([
            'nama_pembayaran' => 'E-Wallet',
            'aktif' => true,
        ]);

        // Create Detail Jenis Pembayaran
        DetailJenisPembayaran::create([
            'id_jenis_pembayaran' => $transferBank->id,
            'nama_bank' => 'BCA',
            'nomor_rekening' => '1234567890',
            'atas_nama' => 'PT Catering Online',
            'aktif' => true,
        ]);

        DetailJenisPembayaran::create([
            'id_jenis_pembayaran' => $transferBank->id,
            'nama_bank' => 'Mandiri',
            'nomor_rekening' => '0987654321',
            'atas_nama' => 'PT Catering Online',
            'aktif' => true,
        ]);

        DetailJenisPembayaran::create([
            'id_jenis_pembayaran' => $eWallet->id,
            'nama_bank' => 'GoPay',
            'nomor_rekening' => '081234567890',
            'atas_nama' => 'PT Catering Online',
            'aktif' => true,
        ]);

        DetailJenisPembayaran::create([
            'id_jenis_pembayaran' => $eWallet->id,
            'nama_bank' => 'OVO',
            'nomor_rekening' => '081234567890',
            'atas_nama' => 'PT Catering Online',
            'aktif' => true,
        ]);
    }
}