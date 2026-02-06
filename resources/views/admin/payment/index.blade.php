@extends('layouts.app')

@section('title', 'Metode Pembayaran')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Metode Pembayaran</h1>
    </div>

    <!-- Jenis Pembayaran -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Daftar Jenis Pembayaran</h2>
        </div>
        
        <div class="p-6">
            <div class="space-y-6">
                @forelse($jenisPembayarans as $jenis)
                    <div class="border rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-900">{{ $jenis->nama_pembayaran }}</h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    @if($jenis->detailJenisPembayarans->count() > 0)
                                        {{ $jenis->detailJenisPembayarans->count() }} rekening tersedia
                                    @else
                                        Belum ada rekening
                                    @endif
                                </p>
                            </div>
                            <span class="{{ $jenis->aktif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-2 py-1 rounded text-sm">
                                {{ $jenis->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>

                        <!-- Detail Rekening -->
                        <div class="mt-4 space-y-3">
                            @forelse($jenis->detailJenisPembayarans as $detail)
                                <div class="bg-gray-50 p-3 rounded">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $detail->nama_bank }}</p>
                                            <p class="text-sm text-gray-600">No. Rek: {{ $detail->nomor_rekening }}</p>
                                            <p class="text-sm text-gray-600">Atas Nama: {{ $detail->atas_nama }}</p>
                                        </div>
                                        <span class="{{ $detail->aktif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-2 py-1 rounded text-xs">
                                            {{ $detail->aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">Belum ada detail rekening</p>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <p>Belum ada metode pembayaran</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection