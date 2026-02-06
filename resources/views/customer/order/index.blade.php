@extends('layouts.app')

@section('title', 'Pilih Paket')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Pilih Paket Catering</h1>
        <a href="{{ route('customer.order.checkout') }}" class="flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            Keranjang ({{ $cartCount ?? 0 }})
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($pakets as $paket)
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="p-4">
                    <h3 class="font-semibold text-lg text-gray-900">{{ $paket->nama_paket }}</h3>
                    <p class="text-sm text-gray-600 mt-2">{{ Str::limit($paket->deskripsi, 80) }}</p>
                    
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-lg font-bold text-green-600">{{ $paket->harga_formatted }}</span>
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">{{ number_format($paket->stok) }} tersedia</span>
                    </div>

                    <form action="{{ route('customer.order.add-to-cart', $paket) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="flex items-center space-x-2">
                            <input type="number" 
                                   name="quantity" 
                                   value="1" 
                                   min="1" 
                                   max="{{ $paket->stok }}" 
                                   class="w-16 px-2 py-1 border border-gray-300 rounded text-center">
                            <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Tambah ke Keranjang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                <p>Belum ada paket tersedia</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($pakets->hasPages())
    <div class="bg-white rounded-lg shadow p-4">
        {{ $pakets->links() }}
    </div>
    @endif
</div>
@endsection 