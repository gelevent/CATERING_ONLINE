<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisPembayaran;
use App\Models\DetailJenisPembayaran;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    /**
     * Display payment methods.
     */
    public function index()
    {
        $jenisPembayarans = JenisPembayaran::with('detailJenisPembayarans')->latest()->get();
        return view('admin.payment.index', compact('jenisPembayarans'));
    }

    /**
     * Store a new payment method.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pembayaran' => 'required|string|max:255|unique:jenis_pembayarans,nama_pembayaran',
            'aktif' => 'boolean',
        ]);

        JenisPembayaran::create([
            'nama_pembayaran' => $request->nama_pembayaran,
            'aktif' => $request->has('aktif'),
        ]);

        return redirect()->route('admin.payment.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    /**
     * Update payment method.
     */
    public function update(Request $request, JenisPembayaran $jenisPembayaran)
    {
        $request->validate([
            'nama_pembayaran' => 'required|string|max:255|unique:jenis_pembayarans,nama_pembayaran,' . $jenisPembayaran->id,
            'aktif' => 'boolean',
        ]);

        $jenisPembayaran->update([
            'nama_pembayaran' => $request->nama_pembayaran,
            'aktif' => $request->has('aktif'),
        ]);

        return redirect()->route('admin.payment.index')
            ->with('success', 'Metode pembayaran berhasil diupdate.');
    }

    /**
     * Store detail payment method (bank account).
     */
    public function storeDetail(Request $request)
    {
        $request->validate([
            'id_jenis_pembayaran' => 'required|exists:jenis_pembayarans,id',
            'nama_bank' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:50',
            'atas_nama' => 'required|string|max:255',
            'aktif' => 'boolean',
        ]);

        DetailJenisPembayaran::create([
            'id_jenis_pembayaran' => $request->id_jenis_pembayaran,
            'nama_bank' => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
            'atas_nama' => $request->atas_nama,
            'aktif' => $request->has('aktif'),
        ]);

        return redirect()->route('admin.payment.index')
            ->with('success', 'Detail pembayaran berhasil ditambahkan.');
    }

    /**
     * Update detail payment method.
     */
    public function updateDetail(Request $request, DetailJenisPembayaran $detail)
    {
        $request->validate([
            'nama_bank' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:50',
            'atas_nama' => 'required|string|max:255',
            'aktif' => 'boolean',
        ]);

        $detail->update([
            'nama_bank' => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
            'atas_nama' => $request->atas_nama,
            'aktif' => $request->has('aktif'),
        ]);

        return redirect()->route('admin.payment.index')
            ->with('success', 'Detail pembayaran berhasil diupdate.');
    }

    /**
     * Destroy detail payment method.
     */
    public function destroyDetail(DetailJenisPembayaran $detail)
    {
        $detail->delete();
        return redirect()->route('admin.payment.index')
            ->with('success', 'Detail pembayaran berhasil dihapus.');
    }
}