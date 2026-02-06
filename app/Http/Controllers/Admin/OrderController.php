<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pengiriman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Pemesanan::with(['pelanggan.user', 'jenisPembayaran', 'pengiriman.kurir'])
            ->latest();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->status);
        }

        $pemesanans = $query->paginate(10);
        $statusOptions = ['pending', 'paid', 'rejected'];

        return view('admin.order.index', compact('pemesanans', 'statusOptions'));
    }

    /**
     * Display the specified order.
     */
    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load([
            'pelanggan.user',
            'jenisPembayaran',
            'detailJenisPembayaran',
            'detailPemesanans.paket',
            'pengiriman.kurir'
        ]);

        // Ambil kurir yang tersedia (role = kurir)
        $availableKurirs = User::where('role', 'kurir')->get();

        return view('admin.order.show', compact('pemesanan', 'availableKurirs'));
    }

    /**
     * Validate payment proof.
     */
    public function validatePayment(Request $request, Pemesanan $pemesanan)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:paid,rejected',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            // Update status pembayaran
            $pemesanan->update([
                'status_pembayaran' => $request->status_pembayaran,
                'catatan_pelanggan' => $request->catatan_admin ?? $pemesanan->catatan_pelanggan,
            ]);

            // Jika pembayaran valid (paid), buat record pengiriman
            if ($request->status_pembayaran === 'paid' && !$pemesanan->pengiriman) {
                Pengiriman::create([
                    'id_pemesanan' => $pemesanan->id,
                    'status_pengiriman' => 'pending',
                ]);
            }

            DB::commit();

            return redirect()->route('admin.order.show', $pemesanan)
                ->with('success', 'Pembayaran berhasil divalidasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Assign kurir to delivery.
     */
    public function assignKurir(Request $request, Pengiriman $pengiriman)
    {
        $request->validate([
            'id_kurir' => 'required|exists:users,id',
        ]);

        // Pastikan kurir yang dipilih benar-benar role kurir
        $kurir = User::where('id', $request->id_kurir)
            ->where('role', 'kurir')
            ->first();

        if (!$kurir) {
            return back()->with('error', 'Kurir tidak valid.');
        }

        DB::beginTransaction();
        try {
            $pengiriman->update([
                'id_kurir' => $request->id_kurir,
                'tanggal_kirim' => now(),
                'status_pengiriman' => 'pending', // Reset ke pending jika perlu
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Kurir berhasil ditugaskan ke pesanan ini.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal assign kurir: ' . $e->getMessage());
        }
    }

    /**
     * Get available kurir for assignment.
     */
    public function getAvailableKurir()
    {
        $kurirs = User::where('role', 'kurir')->where('active', 1)->get();
        return response()->json($kurirs);
    }
}