<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // =====================================================
    // TAMPILKAN FORM CHECKOUT
    // =====================================================
    public function index()
    {
        $cart = session()->get('cart', []);

        // Jika keranjang kosong, tolak akses checkout
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang Anda kosong. Silakan tambahkan produk terlebih dahulu.');
        }

        // Ambil data produk dari DB (harga dari server, bukan dari session)
        $productIds = array_keys($cart);
        $products   = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $cartItems = [];
        $subtotal  = 0;

        foreach ($cart as $productId => $qty) {
            if (!isset($products[$productId])) continue;

            $product     = $products[$productId];
            $lineTotal   = $product->price * $qty;
            $subtotal   += $lineTotal;

            $cartItems[] = [
                'product'    => $product,
                'qty'        => $qty,
                'line_total' => $lineTotal,
            ];
        }

        return view('checkout.index', compact('cartItems', 'subtotal'));
    }

    // =====================================================
    // PROSES SIMPAN PESANAN KE DATABASE
    // =====================================================
    public function process(Request $request)
    {
        // 1. Validasi form alamat pengiriman
        $kecamatanSidoarjo = [
            'Sidoarjo','Buduran','Candi','Porong','Krembung',
            'Tulangan','Tanggulangin','Jabon','Krian','Balong Bendo',
            'Wonoayu','Tarik','Prambon','Taman','Waru',
            'Gedangan','Sedati','Sukodono',
        ];

        $validated = $request->validate([
            'customer_name'        => ['required', 'string', 'max:100'],
            'customer_phone'       => ['required', 'string', 'max:20', 'regex:/^[0-9\+\-\s]+$/'],
            'delivery_method'      => ['required', 'in:pickup,delivery'],
            'delivery_address'     => ['required_if:delivery_method,delivery', 'nullable', 'string', 'max:500'],
            'delivery_district'    => ['required_if:delivery_method,delivery', 'nullable', 'in:' . implode(',', $kecamatanSidoarjo)],
            'delivery_city'        => ['nullable', 'string', 'max:100'],
            'delivery_postal_code' => ['nullable', 'string', 'max:10', 'regex:/^[0-9]+$/'],
        ], [
            'delivery_district.required_if' => 'Kecamatan wajib dipilih untuk pengiriman.',
            'delivery_district.in'          => 'Kecamatan harus termasuk wilayah Kabupaten Sidoarjo.',
        ]);

        // Gabungkan kecamatan ke dalam alamat lengkap
        if ($validated['delivery_method'] === 'delivery' && !empty($validated['delivery_district'])) {
            $validated['delivery_address'] = ($validated['delivery_address'] ?? '')
                . ', Kec. ' . $validated['delivery_district'];
        }

        $cart = session()->get('cart', []);

        // Jika keranjang tiba-tiba kosong (misal sesi kadaluarsa), tolak
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Sesi keranjang Anda telah berakhir.');
        }

        // 2. Ambil harga DARI DATABASE, bukan dari form/session
        $productIds = array_keys($cart);
        $products   = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

        // 3. Gunakan DB Transaction — Sangat Penting agar data konsisten (Atomic)
        $order = DB::transaction(function () use ($cart, $products, $validated, $request) {

            $subtotal     = 0;
            $shippingCost = $validated['delivery_method'] === 'delivery' ? 3000 : 0;
            $lineItems    = [];

            // 3a. Iterasi item untuk validasi stok akhir dan persiapan data
            foreach ($cart as $productId => $qty) {
                // lockForUpdate sudah dilakukan di atas saat query $products
                $product = $products[$productId] ?? null;

                if (!$product) {
                    throw new \Exception("Produk dengan ID {$productId} tidak ditemukan.");
                }

                // VALIDASI STOK KRITIS
                if ($product->stock < $qty) {
                    throw new \Exception("Maaf, stok '{$product->name}' tidak mencukupi (Tersedia: {$product->stock}).");
                }

                $lineTotal  = $product->price * $qty;
                $subtotal  += $lineTotal;

                $lineItems[] = [
                    'product'    => $product,
                    'qty'        => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $totalAmount = $subtotal + $shippingCost;

            // 3b. Simpan Header Pesanan
            $order = Order::create([
                'user_id'              => Auth::id(),
                'order_code'           => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name'        => strip_tags($validated['customer_name']),
                'customer_phone'       => strip_tags($validated['customer_phone']),
                'customer_email'       => Auth::user()->email,
                'delivery_method'      => $validated['delivery_method'],
                'delivery_address'     => strip_tags($validated['delivery_address'] ?? ''),
                'delivery_city'        => strip_tags($validated['delivery_city'] ?? ''),
                'delivery_postal_code' => $validated['delivery_postal_code'] ?? null,
                'subtotal'             => $subtotal,
                'shipping_cost'        => $shippingCost,
                'total_amount'         => $totalAmount,
                'status'               => 'pending',
                'notes'                => strip_tags($request->notes ?? ''),
            ]);

            // 3c. Simpan Detail Item & KURANGI STOK secara otomatis
            foreach ($lineItems as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'product_price'=> $item['product']->price,
                    'quantity'     => $item['qty'],
                    'subtotal'     => $item['line_total'],
                ]);

                // PENGURANGAN STOK OTOMATIS (DECREMENT)
                // Ini akan langsung memotong angka di tabel 'products'
                $item['product']->decrement('stock', $item['qty']);
            }

            return $order;
        });

        // 4. Bersihkan keranjang setelah pesanan berhasil dibuat
        session()->forget('cart');

        // 5. Redirect ke halaman invoice (dengan IDOR check di OrderController)
        return redirect()->route('orders.detail', $order->id)
            ->with('success', "Pesanan #{$order->order_code} berhasil dibuat! Silakan lanjutkan pembayaran.");
    }
}
