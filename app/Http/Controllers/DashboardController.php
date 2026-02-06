<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pengiriman;
use App\Models\Paket;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display dashboard based on user role.
     */
    public function index()
    {
        $user = auth()->user();

        return match ($user->role) {
            'owner' => $this->ownerDashboard(),
            'admin' => $this->adminDashboard(),
            'pelanggan' => $this->customerDashboard(),
            'kurir' => $this->kurirDashboard(),
            default => redirect()->route('login')
        };
    }

    /**
     * Owner dashboard.
     */
    private function ownerDashboard()
    {
        $stats = [
            'total_orders' => Pemesanan::count(),
            'pending_orders' => Pemesanan::where('status_pembayaran', 'pending')->count(),
            'paid_orders' => Pemesanan::where('status_pembayaran', 'paid')->count(),
            'total_revenue' => Pemesanan::where('status_pembayaran', 'paid')->sum('total_harga'),
            'total_packages' => Paket::count(),
            'active_packages' => Paket::where('aktif', true)->count(),
            'total_customers' => User::where('role', 'pelanggan')->count(),
            'total_couriers' => User::where('role', 'kurir')->count(),
        ];

        // Chart: Orders per month (FIXED QUERY)
        $monthlyOrders = Pemesanan::selectRaw('MONTH(tanggal_pemesanan) as month, COUNT(*) as count')
            ->whereYear('tanggal_pemesanan', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Create array with all 12 months (even if count is 0)
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyData = [];
        $monthlyCounts = [];

        for ($i = 1; $i <= 12; $i++) {
            $found = $monthlyOrders->firstWhere('month', $i);
            $monthlyData[] = [
                'month' => $i,
                'month_name' => $monthNames[$i - 1],
                'count' => $found ? $found->count : 0
            ];
            $monthlyCounts[] = $found ? $found->count : 0;
        }

        // Recent orders
        $recentOrders = Pemesanan::with(['pelanggan.user', 'pengiriman'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.owner', compact('stats', 'monthlyData', 'monthlyCounts', 'recentOrders'));
    }

    /**
     * Admin dashboard.
     */
    private function adminDashboard()
    {
        $stats = [
            'pending_payments' => Pemesanan::where('status_pembayaran', 'pending')->count(),
            'paid_orders' => Pemesanan::where('status_pembayaran', 'paid')->count(),
            'rejected_orders' => Pemesanan::where('status_pembayaran', 'rejected')->count(),
            'pending_deliveries' => Pengiriman::where('status_pengiriman', 'pending')->count(),
            'in_transit' => Pengiriman::where('status_pengiriman', 'in_transit')->count(),
            'delivered' => Pengiriman::where('status_pengiriman', 'delivered')->count(),
        ];

        // Recent orders
        $recentOrders = Pemesanan::with(['pelanggan.user', 'pengiriman'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.admin', compact('stats', 'recentOrders'));
    }

    /**
     * Customer dashboard.
     */
    private function customerDashboard()
    {
        $pelangganId = auth()->user()->pelanggan->id;

        $stats = [
            'total_orders' => Pemesanan::where('id_pelanggan', $pelangganId)->count(),
            'pending_orders' => Pemesanan::where('id_pelanggan', $pelangganId)
                ->where('status_pembayaran', 'pending')->count(),
            'paid_orders' => Pemesanan::where('id_pelanggan', $pelangganId)
                ->where('status_pembayaran', 'paid')->count(),
        ];

        // Recent orders
        $recentOrders = Pemesanan::where('id_pelanggan', $pelangganId)
            ->with(['jenisPembayaran', 'pengiriman'])
            ->latest()
            ->limit(5)
            ->get();

        // Available packages
        $availablePackages = Paket::active()->limit(6)->get();

        return view('dashboard.customer', compact('stats', 'recentOrders', 'availablePackages'));
    }

    /**
     * Kurir dashboard.
     */
    private function kurirDashboard()
    {
        $userId = auth()->id();

        $stats = [
            'assigned_deliveries' => Pengiriman::where('id_kurir', $userId)->count(),
            'pending_deliveries' => Pengiriman::where('id_kurir', $userId)
                ->where('status_pengiriman', 'pending')->count(),
            'in_transit' => Pengiriman::where('id_kurir', $userId)
                ->where('status_pengiriman', 'in_transit')->count(),
            'delivered' => Pengiriman::where('id_kurir', $userId)
                ->where('status_pengiriman', 'delivered')->count(),
        ];

        // Assigned deliveries
        $deliveries = Pengiriman::where('id_kurir', $userId)
            ->with(['pemesanan.pelanggan.user', 'pemesanan'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.kurir', compact('stats', 'deliveries'));
    }
}