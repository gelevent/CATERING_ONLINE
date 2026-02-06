<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\JenisPembayaran;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Display available packages.
     */
    public function index()
    {
        $pakets = Paket::where('aktif', true)->latest()->paginate(12);
        
        // Ambil cart dari session untuk tampilkan badge quantity
        $cart = session()->get('cart', []);
        $cartCount = array_sum($cart);

        return view('customer.order.index', compact('pakets', 'cartCount'));
    }

    /**
     * Show cart/checkout page.
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('customer.order.index')
                ->with('error', 'Keranjang belanja kosong.');
        }

        // Ambil data paket
        $paketIds = array_keys($cart);
        $pakets = Paket::whereIn('id', $paketIds)->get()->keyBy('id');

        // Hitung total
        $totalHarga = 0;
        foreach ($cart as $paketId => $qty) {
            if (isset($pakets[$paketId])) {
                $totalHarga += $pakets[$paketId]->harga * $qty;
            }
        }

        // Ambil metode pembayaran aktif
        $jenisPembayarans = JenisPembayaran::where('aktif', true)
            ->with(['detailJenisPembayarans' => function($q) {
                $q->where('aktif', true);
            }])
            ->get();

        return view('customer.order.checkout', compact('cart', 'pakets', 'totalHarga', 'jenisPembayarans'));
    }

    /**
     * Add to cart.
     */
    public function addToCart(Request $request, Paket $paket)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        // Pastikan stok cukup
        if ($request->quantity > $paket->stok) {
            return back()->with('error', 'Stok tidak mencukupi. Tersedia: ' . $paket->stok);
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$paket->id])) {
            $cart[$paket->id] += $request->quantity;
        } else {
            $cart[$paket->id] = $request->quantity;
        }

        session()->put('cart', $cart);

        return redirect()->route('customer.order.checkout')
            ->with('success', 'Paket berhasil ditambahkan ke keranjang.');
    }

    /**
     * Remove from cart.
     */
    public function removeFromCart($paketId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$paketId])) {
            unset($cart[$paketId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('customer.order.checkout')
            ->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Store order.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_jenis_pembayaran' => 'required|exists:jenis_pembayarans,id',
            'id_detail_jenis_pembayaran' => 'required|exists:detail_jenis_pembayarans,id',
            'catatan_pelanggan' => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('customer.order.index')
                ->with('error', 'Keranjang belanja kosong.');
        }

        DB::beginTransaction();
        try {
            // Ambil data paket
            $pakets = Paket::whereIn('id', array_keys($cart))->get()->keyBy('id');
            $totalHarga = 0;
            
            // Validasi stok & hitung total
            foreach ($cart as $paketId => $qty) {
                if (!isset($pakets[$paketId])) {
                    throw new \Exception("Paket ID $paketId tidak ditemukan.");
                }
                if ($pakets[$paketId]->stok < $qty) {
                    throw new \Exception("Stok {$pakets[$paketId]->nama_paket} tidak mencukupi.");
                }
                $totalHarga += $pakets[$paketId]->harga * $qty;
            }

            // Buat pesanan
            $pemesanan = Pemesanan::create([
                'id_pelanggan' => auth()->user()->pelanggan->id,
                'id_jenis_pembayaran' => $request->id_jenis_pembayaran,
                'id_detail_jenis_pembayaran' => $request->id_detail_jenis_pembayaran,
                'tanggal_pemesanan' => now(),
                'total_harga' => $totalHarga,
                'status_pembayaran' => 'pending',
                'catatan_pelanggan' => $request->catatan_pelanggan,
            ]);

            // Buat detail pesanan & kurangi stok
            foreach ($cart as $paketId => $qty) {
                DetailPemesanan::create([
                    'id_pemesanan' => $pemesanan->id,
                    'id_paket' => $paketId,
                    'jumlah' => $qty,
                    'subtotal' => $pakets[$paketId]->harga * $qty,
                ]);

                // Kurangi stok paket
                $pakets[$paketId]->decrement('stok', $qty);
            }

            // Kosongkan cart
            session()->forget('cart');

            DB::commit();

            return redirect()->route('customer.order.show', $pemesanan)
                ->with('success', 'Pesanan berhasil dibuat! Silakan upload bukti pembayaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Order history.
     */
    public function history()
    {
        $pemesanans = Pemesanan::where('id_pelanggan', auth()->user()->pelanggan->id)
            ->with(['jenisPembayaran', 'pengiriman'])
            ->latest()
            ->paginate(10);

        return view('customer.order.history', compact('pemesanans'));
    }

    /**
     * Show order detail.
     */
    public function show(Pemesanan $pemesanan)
    {
        // Hanya pelanggan sendiri yang bisa akses
        if ($pemesanan->id_pelanggan !== auth()->user()->pelanggan->id) {
            abort(403);
        }

        $pemesanan->load([
            'jenisPembayaran',
            'detailJenisPembayaran',
            'detailPemesanans.paket',
            'pengiriman.kurir'
        ]);

        return view('customer.order.show', compact('pemesanan'));
    }

    /**
     * Upload payment proof.
     */
    public function uploadPaymentProof(Request $request, Pemesanan $pemesanan)
    {
        // Validasi akses
        if ($pemesanan->id_pelanggan !== auth()->user()->pelanggan->id) {
            abort(403);
        }

        // Hanya bisa upload jika status pending
        if ($pemesanan->status_pembayaran !== 'pending') {
            return back()->with('error', 'Bukti pembayaran hanya bisa diupload saat status menunggu pembayaran.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::beginTransaction();
        try {
            // Hapus bukti lama jika ada
            if ($pemesanan->payment_proof) {
                Storage::disk('public')->delete('payment_proof/' . $pemesanan->payment_proof);
            }

            // Upload baru
            $fileName = 'payment_' . $pemesanan->id . '_' . time() . '.' . 
                        $request->file('payment_proof')->getClientOriginalExtension();
            $request->file('payment_proof')->storeAs('payment_proof', $fileName, 'public');

            $pemesanan->update(['payment_proof' => $fileName]);

            DB::commit();

            return back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu validasi admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal upload bukti: ' . $e->getMessage());
        }
    }
}