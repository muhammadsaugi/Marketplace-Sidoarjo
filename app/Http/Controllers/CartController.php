<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // =====================================================
    // HELPER PRIVATE: Ambil keranjang dari session
    // =====================================================
    private function getCart(): array
    {
        return session()->get('cart', []);
    }

    // =====================================================
    // TAMPILKAN HALAMAN KERANJANG
    // =====================================================
    public function index()
    {
        $cart = $this->getCart();

        // Jika keranjang kosong, tidak perlu query ke DB
        if (empty($cart)) {
            return view('cart.index', ['cartItems' => [], 'subtotal' => 0]);
        }

        // Ambil data produk dari DB berdasarkan ID di session
        // Menggunakan whereIn → satu query saja (efisien, anti N+1)
        $productIds  = array_keys($cart);
        $products    = Product::whereIn('id', $productIds)->get()->keyBy('id');

        // Gabungkan data produk (dari DB) dengan kuantitas (dari session)
        $cartItems = [];
        $subtotal  = 0;

        foreach ($cart as $productId => $qty) {
            if (!isset($products[$productId])) continue; // Produk sudah dihapus dari DB

            $product     = $products[$productId];
            $lineTotal   = $product->price * $qty; // Harga SELALU dari DB, tidak dari input user
            $subtotal   += $lineTotal;

            $cartItems[] = [
                'product'    => $product,
                'qty'        => $qty,
                'line_total' => $lineTotal,
            ];
        }

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    // =====================================================
    // TAMBAH PRODUK KE KERANJANG
    // =====================================================
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $productId = (int) $request->product_id;
        $qty       = (int) ($request->quantity ?? 1);

        $product = Product::findOrFail($productId);

        if (!$product->is_active) {
            return redirect()->back()->with('error', 'Produk ini sudah tidak tersedia.');
        }

        $cart = $this->getCart();

        $currentQty = $cart[$productId] ?? 0;
        $newQty     = $currentQty + $qty;

        if ($newQty > $product->stock) {
            return redirect()->back()->with('error', "Stok {$product->name} tidak mencukupi. Tersedia: {$product->stock} pcs.");
        }

        $cart[$productId] = $newQty;
        session()->put('cart', $cart);

        // Kembali ke halaman produk (bukan redirect ke keranjang)
        return redirect()->back()->with('cart_success', "'{$product->name}' berhasil ditambahkan ke keranjang!");
    }

    // =====================================================
    // BELI SEKARANG — Tambah ke keranjang lalu ke Checkout
    // =====================================================
    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $productId = (int) $request->product_id;
        $qty       = (int) ($request->quantity ?? 1);

        $product = Product::findOrFail($productId);

        if (!$product->is_active) {
            return redirect()->back()->with('error', 'Produk ini sudah tidak tersedia.');
        }

        if ($qty > $product->stock) {
            return redirect()->back()->with('error', "Stok {$product->name} tidak mencukupi. Tersedia: {$product->stock} pcs.");
        }

        // Untuk "Beli Sekarang": timpa keranjang hanya dengan produk ini
        // sehingga user langsung checkout produk tersebut
        $cart = [$productId => $qty];
        session()->put('cart', $cart);

        return redirect()->route('checkout.index');
    }

    // =====================================================
    // UPDATE KUANTITAS ITEM
    // =====================================================
    public function update(Request $request, int $productId)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $qty     = (int) $request->quantity;
        $product = Product::findOrFail($productId);

        // Validasi stok di server setiap kali ada perubahan kuantitas
        if ($qty > $product->stock) {
            return redirect()->back()->with('error', "Stok maksimal {$product->stock} pcs.");
        }

        $cart = $this->getCart();

        if (!isset($cart[$productId])) {
            return redirect()->back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $cart[$productId] = $qty;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Kuantitas berhasil diperbarui.');
    }

    // =====================================================
    // HAPUS SATU ITEM DARI KERANJANG
    // =====================================================
    public function destroy(int $id)
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    // =====================================================
    // KOSONGKAN SELURUH KERANJANG
    // =====================================================
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
