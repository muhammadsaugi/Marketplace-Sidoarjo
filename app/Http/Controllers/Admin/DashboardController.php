<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now       = Carbon::now();
        $thisMonth = $now->month;
        $thisYear  = $now->year;
        $lastMonth = $now->copy()->subMonth();

        // =====================================================
        // STATISTIK KARTU — Semua dihitung dalam SATU query
        // agregasi per metrik (bukan loop / N+1 Query)
        // =====================================================

        // 1. Total pendapatan (hanya pesanan yang sudah dibayar)
        $totalRevenue = Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->sum('total_amount');

        // 2. Pendapatan bulan lalu (untuk perbandingan persentase)
        $lastMonthRevenue = Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->sum('total_amount');

        // 3. Hitung persentase kenaikan pendapatan
        $revenueGrowth = $lastMonthRevenue > 0
            ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : 0;

        // 4. Pesanan baru bulan ini & yang perlu diproses
        $newOrdersCount    = Order::whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear)->count();
        $pendingOrderCount = Order::where('status', 'pending')->count();

        // 5. Total produk aktif & yang stoknya menipis (< 10)
        $totalProducts    = Product::where('is_active', true)->count();
        $lowStockCount    = Product::where('is_active', true)->where('stock', '<', 10)->count();

        // 6. Total pembeli terdaftar
        $totalBuyers = User::where('role', 'buyer')->count();

        // =====================================================
        // GRAFIK PENJUALAN — 4 minggu bulan ini
        // Satu query GROUP BY week (anti N+1)
        // =====================================================
        $weeklySales = Order::selectRaw('WEEK(created_at, 1) as week_num, SUM(total_amount) as total')
            ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->whereMonth('created_at', $thisMonth)
            ->whereYear('created_at', $thisYear)
            ->groupBy('week_num')
            ->orderBy('week_num')
            ->pluck('total', 'week_num')
            ->toArray();

        // Normalisasi ke 4 slot minggu (default 0 jika tidak ada penjualan)
        $weekKeys   = array_keys($weeklySales ?: []);
        $minWeek    = !empty($weekKeys) ? min($weekKeys) : 1;
        $chartData  = [];
        for ($i = 0; $i < 4; $i++) {
            $key          = $minWeek + $i;
            $chartData[]  = (int) ($weeklySales[$key] ?? 0);
        }
        $maxChart = max($chartData) ?: 1; // Hindari pembagian dengan 0

        // =====================================================
        // PESANAN TERBARU — Eager Loading (anti N+1)
        // with('user') = satu query JOIN, bukan loop per baris
        // =====================================================
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'revenueGrowth',
            'newOrdersCount',
            'pendingOrderCount',
            'totalProducts',
            'lowStockCount',
            'totalBuyers',
            'chartData',
            'maxChart',
            'recentOrders'
        ));
    }
}
