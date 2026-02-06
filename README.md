# 🍽️ Catering Online - Laravel Web Application

Aplikasi web berbasis Laravel untuk sistem catering online dengan fitur pemesanan, pembayaran manual, dan manajemen pengiriman.

## 📋 Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Requirements](#requirements)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Demo Credentials](#demo-credentials)
- [Struktur Folder](#struktur-folder)
- [License](#license)

## ✨ Fitur Utama

### 🎯 Role-Based System
- **Owner**: Dashboard laporan & statistik lengkap
- **Admin**: Kelola paket, validasi pembayaran, kelola metode pembayaran
- **Pelanggan**: Pilih paket, checkout, upload bukti pembayaran, lihat riwayat pesanan
- **Kurir**: Update status pengiriman

### 📦 Manajemen Paket
- CRUD paket catering
- Upload gambar paket
- Aktif/nonaktif paket
- Stok management

### 🛒 Sistem Pemesanan
- Shopping cart (session-based)
- Checkout dengan pilihan metode pembayaran
- Detail pesanan lengkap

### 💰 Pembayaran Manual
- Upload bukti transfer
- Validasi pembayaran oleh admin
- Multiple payment methods (Bank Transfer, E-Wallet)

### 🚚 Manajemen Pengiriman
- Assign kurir ke pesanan
- Update status pengiriman (pending, in_transit, delivered, failed)
- Tracking status pengiriman

### 📊 Dashboard Berbeda
- Dashboard khusus untuk setiap role
- Statistik real-time
- Quick actions

## 🛠️ Teknologi

- **Backend**: Laravel 11.x
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Breeze (Custom)
- **File Upload**: Laravel Storage

## 📦 Requirements

- PHP >= 8.2
- Composer >= 2.5
- MySQL >= 8.0
- Node.js >= 18.x (optional, untuk asset compilation)
- NPM atau Yarn

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/yourusername/catering-online.git
cd catering-online