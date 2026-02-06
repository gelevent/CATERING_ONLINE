<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use App\Models\Pengiriman;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    /**
     * Display deliveries assigned to current kurir.
     */
    public function index()
    {
        $pengirimen = Pengiriman::where('id_kurir', auth()->id())
            ->with(['pemesanan.pelanggan.user', 'pemesanan.jenisPembayaran'])
            ->latest()
            ->paginate(10);

        return view('kurir.delivery.index', compact('pengirimen'));
    }

    /**
     * Display specific delivery.
     */
    public function show(Pengiriman $pengiriman)
    {
        // Hanya kurir yang ditugaskan yang bisa lihat
        if ($pengiriman->id_kurir !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $pengiriman->load([
            'pemesanan.pelanggan.user',
            'pemesanan.detailPemesanans.paket',
            'pemesanan.jenisPembayaran',
            'kurir'
        ]);

        return view('kurir.delivery.show', compact('pengiriman'));
    }

    /**
     * Update delivery status.
     */
    public function updateStatus(Request $request, Pengiriman $pengiriman)
    {
        // Hanya kurir yang ditugaskan yang bisa update
        if ($pengiriman->id_kurir !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'status_pengiriman' => 'required|in:in_transit,delivered,failed',
            'catatan_kurir' => 'nullable|string|max:500',
        ]);

        $pengiriman->update([
            'status_pengiriman' => $request->status_pengiriman,
            'catatan_kurir' => $request->catatan_kurir,
            'tanggal_terima' => $request->status_pengiriman === 'delivered' ? now() : null,
        ]);

        $statusLabel = [
            'in_transit' => 'Dalam Pengiriman',
            'delivered' => 'Terkirim',
            'failed' => 'Gagal',
        ];

        return redirect()->route('kurir.delivery.show', $pengiriman)
            ->with('success', "Status pengiriman berhasil diupdate menjadi {$statusLabel[$request->status_pengiriman]}.");
    }

    /**
     * Display all deliveries (for admin/owner to assign).
     */
    public function allDeliveries()
    {
        $pengirimen = Pengiriman::with([
            'pemesanan.pelanggan.user',
            'kurir'
        ])->latest()->paginate(15);

        return view('kurir.delivery.all', compact('pengirimen'));
    }
}