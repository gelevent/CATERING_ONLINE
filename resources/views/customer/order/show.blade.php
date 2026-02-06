@extends('layouts.app')

@section('title', 'Detail Pesanan #' . str_pad($pemesanan->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('customer.order.history') }}" class="text-blue-600 hover:text-blue-800">&larr; Kembali ke Riwayat</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Detail Pesanan #{{ str_pad($pemesanan->id, 6, '0', STR_PAD_LEFT) }}</h1>
        <p class="mt-2 text-gray-600">Informasi lengkap pesanan Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Details (Left) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Status Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Status Pembayaran</p>
                        <p class="mt-1">
                            @php
                                $statusClass = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'paid' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                ][$pemesanan->status_pembayaran] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full {{ $statusClass }}">
                                {{ $pemesanan->status_pembayaran_label }}
                            </span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Tanggal Pesan</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->tanggal_pemesanan->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h2>
                
                <div class="space-y-4">
                    @foreach($pemesanan->detailPemesanans as $detail)
                        <div class="flex items-center justify-between border-b border-gray-200 pb-4 last:border-0">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $detail->paket->nama_paket }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($detail->paket->deskripsi, 50) }}</p>
                                <div class="mt-2">
                                    <span class="text-sm text-gray-600">Qty: {{ $detail->jumlah }}</span>
                                    <span class="mx-2 text-gray-400">|</span>
                                    <span class="text-sm text-gray-600">{{ $detail->paket->harga_formatted }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-gray-900">{{ $detail->subtotal_formatted }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h2>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Nama</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->pelanggan->nama }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->pelanggan->email }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-600">Alamat</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->pelanggan->alamat ?? '-' }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-600">No. Telepon</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->pelanggan->no_telp ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Delivery Status -->
            @if($pemesanan->pengiriman)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Pengiriman</h2>
                    
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="mt-1">
                                @php
                                    $deliveryStatusClass = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'in_transit' => 'bg-orange-100 text-orange-800',
                                        'delivered' => 'bg-green-100 text-green-800',
                                        'failed' => 'bg-red-100 text-red-800',
                                    ][$pemesanan->pengiriman->status_pengiriman] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full {{ $deliveryStatusClass }}">
                                    {{ $pemesanan->pengiriman->status_pengiriman_label }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Kurir</p>
                            <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->pengiriman->nama_kurir }}</p>
                        </div>
                        @if($pemesanan->pengiriman->tanggal_kirim)
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Kirim</p>
                                <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->pengiriman->tanggal_kirim->format('d/m/Y H:i') }}</p>
                            </div>
                        @endif
                        @if($pemesanan->pengiriman->tanggal_terima)
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Terima</p>
                                <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->pengiriman->tanggal_terima->format('d/m/Y H:i') }}</p>
                            </div>
                        @endif
                        @if($pemesanan->pengiriman->catatan_kurir)
                            <div>
                                <p class="text-sm text-gray-600">Catatan Kurir</p>
                                <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->pengiriman->catatan_kurir }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Payment & Actions (Right) -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Payment Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pembayaran</h2>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Metode Pembayaran</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->jenisPembayaran->nama_pembayaran ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Bank / E-Wallet</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->detailJenisPembayaran->nama_bank ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. Rekening</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->detailJenisPembayaran->nomor_rekening ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Atas Nama</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $pemesanan->detailJenisPembayaran->atas_nama ?? '-' }}</p>
                    </div>
                    <hr class="my-3">
                    <div>
                        <p class="text-sm text-gray-600">Total Pembayaran</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900">{{ $pemesanan->total_harga_formatted }}</p>
                    </div>
                </div>
            </div>

            <!-- Payment Proof Upload -->
            @if($pemesanan->status_pembayaran === 'pending')
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Upload Bukti Pembayaran</h2>
                    
                    @if($pemesanan->payment_proof)
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Bukti pembayaran saat ini:</p>
                            <a href="{{ $pemesanan->payment_proof_url }}" target="_blank" class="block">
                                <img src="{{ $pemesanan->payment_proof_url }}" alt="Bukti Pembayaran" class="w-full h-48 object-cover rounded-lg border">
                            </a>
                            <p class="mt-2 text-xs text-gray-500">Klik gambar untuk memperbesar</p>
                        </div>
                    @endif

                    <form action="{{ route('customer.order.upload-payment-proof', $pemesanan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <input type="file" 
                                   name="payment_proof" 
                                   id="payment_proof" 
                                   accept="image/*"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('payment_proof') border-red-500 @enderror">
                            @error('payment_proof')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Format: JPEG, PNG, JPG (Max 2MB)</p>
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Upload Bukti Pembayaran
                        </button>
                    </form>
                </div>
            @elseif($pemesanan->status_pembayaran === 'paid')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">Pembayaran telah divalidasi oleh admin.</p>
                            <p class="mt-1 text-sm text-green-700">Pesanan Anda akan segera diproses untuk pengiriman.</p>
                        </div>
                    </div>
                </div>
            @elseif($pemesanan->status_pembayaran === 'rejected')
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-red-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800">Pembayaran ditolak.</p>
                            <p class="mt-1 text-sm text-red-700">Silakan upload bukti pembayaran yang valid.</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Notes -->
            @if($pemesanan->catatan_pelanggan)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Catatan Pesanan</h2>
                    <p class="text-gray-700">{{ $pemesanan->catatan_pelanggan }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection