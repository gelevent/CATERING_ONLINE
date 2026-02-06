@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('customer.order.index') }}" class="text-blue-600 hover:text-blue-800">&larr; Kembali ke Paket</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Checkout Pesanan</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Summary -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                
                @php $totalItems = 0; @endphp
                @foreach($cart as $paketId => $quantity)
                    @php
                        $paket = $pakets[$paketId] ?? null;
                        if (!$paket) continue;
                        $subtotal = $paket->harga * $quantity;
                        $totalItems += $quantity;
                    @endphp

                    <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4 last:border-0 last:mb-0">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">{{ $paket->nama_paket }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($paket->deskripsi, 50) }}</p>
                            <div class="mt-2 flex items-center space-x-4">
                                <span class="text-sm text-gray-600">Qty: {{ $quantity }}</span>
                                <span class="text-sm text-gray-600">x {{ 'Rp ' . number_format($paket->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-gray-900">{{ 'Rp ' . number_format($subtotal, 0, ',', '.') }}</span>
                            <form action="{{ route('customer.order.remove-from-cart', $paketId) }}" method="POST" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                @if($totalItems === 0)
                    <div class="text-center py-8 text-gray-500">
                        <p>Keranjang belanja kosong</p>
                        <a href="{{ route('customer.order.index') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Pilih paket dulu</a>
                    </div>
                @endif
            </div>

            <!-- Payment Method -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Metode Pembayaran</h2>
                
                <div class="space-y-4">
                    @foreach($jenisPembayarans as $jenis)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ $jenis->nama_pembayaran }}</label>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @forelse($jenis->detailJenisPembayarans as $detail)
                                    <label class="flex items-start p-3 border border-gray-300 rounded-lg cursor-pointer hover:border-blue-500">
                                        <input type="radio" 
                                               name="payment_method" 
                                               value="{{ $detail->id }}"
                                               data-jenis="{{ $jenis->id }}"
                                               class="form-radio h-5 w-5 text-blue-600 mt-1 payment-radio">
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-900">{{ $detail->nama_bank }}</p>
                                            <p class="text-sm text-gray-600">No. Rek: {{ $detail->nomor_rekening }}</p>
                                            <p class="text-sm text-gray-600">a/n: {{ $detail->atas_nama }}</p>
                                        </div>
                                    </label>
                                @empty
                                    <p class="text-sm text-gray-500 col-span-full">Tidak ada rekening tersedia</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Details -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-600">
                        <span>Total Item</span>
                        <span class="font-medium">{{ $totalItems }} item</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Total Harga</span>
                        <span class="font-bold text-lg text-gray-900">{{ 'Rp ' . number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>
                </div>

                <hr class="my-4">

                <div class="mb-4">
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Catatan Pesanan (Opsional)</label>
                    <textarea id="catatan" 
                              name="catatan" 
                              rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: Alamat lengkap, jam pengiriman, dll."></textarea>
                </div>

                <form id="checkoutForm" method="POST" action="{{ route('customer.order.store') }}">
                    @csrf
                    <input type="hidden" name="id_jenis_pembayaran" id="hidden_jenis_pembayaran">
                    <input type="hidden" name="id_detail_jenis_pembayaran" id="hidden_detail_pembayaran">
                    <input type="hidden" name="catatan_pelanggan" id="hidden_catatan">

                    <button type="submit" id="checkoutButton" disabled 
                            class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:bg-gray-400 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Bayar Sekarang ({{ 'Rp ' . number_format($totalHarga, 0, ',', '.') }})
                    </button>
                </form>

                <p class="mt-3 text-xs text-gray-500 text-center">
                    Setelah bayar, Anda akan diarahkan untuk upload bukti transfer.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentRadios = document.querySelectorAll('.payment-radio');
        const checkoutButton = document.getElementById('checkoutButton');
        const checkoutForm = document.getElementById('checkoutForm');
        const catatanTextarea = document.getElementById('catatan');

        // Enable button when payment selected
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                checkoutButton.disabled = false;
            });
        });

        // Form submit handler
        checkoutForm.addEventListener('submit', function(e) {
            const selectedRadio = document.querySelector('input[name="payment_method"]:checked');
            
            if (!selectedRadio) {
                e.preventDefault();
                alert('Pilih metode pembayaran terlebih dahulu!');
                return;
            }

            // Set hidden values
            document.getElementById('hidden_jenis_pembayaran').value = selectedRadio.getAttribute('data-jenis');
            document.getElementById('hidden_detail_pembayaran').value = selectedRadio.value;
            document.getElementById('hidden_catatan').value = catatanTextarea.value;
        });
    });
</script>
@endpush