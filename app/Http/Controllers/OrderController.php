<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // =====================================================
    // RIWAYAT PESANAN — Hanya tampilkan milik user sendiri
    // =====================================================
    public function index()
    {
        // Optimized with items.product to avoid N+1 in order list preview
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    // =====================================================
    // DETAIL INVOICE — Proteksi IDOR Ketat
    // =====================================================
    public function show(int $id)
    {
        // KUNCI IDOR: Tambahkan where('user_id', Auth::id())
        // Jika Pembeli B mencoba URL /pesanan/5 (milik Pembeli A) → otomatis 404
        // Tidak ada pesan "403 Forbidden" yang bisa mengkonfirmasi bahwa ID itu ada
        $order = Order::with(['items.product', 'user', 'testimonials'])
            ->where('id', $id)
            ->where('user_id', Auth::id()) // <-- Kunci Anti-IDOR
            ->firstOrFail();              // Gagal = 404, bukan 403

        return view('orders.show', compact('order'));
    }

    // =====================================================
    // LACAK PESANAN — Akses publik via kode unik (bukan ID)
    // =====================================================
    public function track(Request $request)
    {
        $order = null;

        if ($request->filled('order_code')) {
            $order = Order::with(['items.product', 'trackings' => function($q) {
                $q->latest();
            }, 'driver'])
            ->where('order_code', $request->order_code)
            ->where('user_id', Auth::id()) // <-- Kunci Anti-IDOR: Hanya pemilik yang bisa lacak
            ->first();
        }

        return view('orders.track', compact('order'));
    }

    // =====================================================
    // HALAMAN SUKSES PEMBAYARAN
    // =====================================================
    public function success(int $id)
    {
        // Proteksi IDOR yang sama — hanya pemilik yang bisa lihat
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('orders.success', compact('order'));
    }
}
