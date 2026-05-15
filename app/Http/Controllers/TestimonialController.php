<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Menyimpan ulasan baru dari pembeli.
     * Dilindungi dari XSS, CSRF, dan Input Flooding.
     */
    public function store(Request $request)
    {
        // 1. Validasi ketat
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'order_id'   => ['required', 'integer', 'exists:orders,id'],
            'rating'     => ['required', 'integer', 'min:1', 'max:5'],
            'review'     => ['required', 'string', 'min:10', 'max:500'],
        ]);

        // 3. Verifikasi Kepemilikan & Status Pesanan (Logika Utama)
        $order = \App\Models\Order::where('id', $validated['order_id'])
            ->where('user_id', auth()->id())
            ->where('status', 'completed')
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Anda hanya dapat memberi ulasan untuk pesanan yang sudah selesai.');
        }

        // Cek apakah sudah pernah memberi ulasan untuk produk ini di order ini
        $exists = Testimonial::where('order_id', $validated['order_id'])
            ->where('product_id', $validated['product_id'])
            ->exists();
        
        if ($exists) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini pada pesanan tersebut.');
        }

        // 3. Sanitasi Anti-XSS:
        //    strip_tags()  → Hapus semua tag HTML/JS (<script>, <img onerror=...>, dst.)
        //    htmlspecialchars() sudah otomatis dilakukan oleh {{ }} di Blade
        $cleanReview = strip_tags($validated['review']);

        // 4. Simpan ke database — status pending, menunggu persetujuan admin
        Testimonial::create([
            'product_id'    => $validated['product_id'],
            'order_id'      => $validated['order_id'],
            'customer_name' => auth()->user()->name,
            'rating'        => $validated['rating'],
            'review'        => $cleanReview,
            'is_approved'   => false, // Admin harus menyetujui dulu
        ]);

        return redirect()
            ->back()
            ->with('success', 'Terima kasih! Ulasan Anda sedang menunggu persetujuan admin.');
    }
}
