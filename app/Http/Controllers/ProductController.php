<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan katalog produk dengan filter, pencarian, dan sorting.
     * Semua input diproses via Eloquent Query Builder (anti SQL Injection).
     */
    public function index(Request $request)
    {
        // 1. Validasi & sanitasi tipe data input
        //    Angka dipaksa cast ke integer/float → input "1 OR 1=1" menjadi angka 0 (tidak berbahaya)
        $validated = $request->validate([
            'search'      => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'min_price'   => ['nullable', 'numeric', 'min:0'],
            'max_price'   => ['nullable', 'numeric', 'min:0'],
            'sort'        => ['nullable', 'string', 'in:latest,price_asc,price_desc,rating'],
        ]);

        // 2. Bangun query dasar — hanya produk aktif
        $query = Product::with('category')
            ->where('is_active', true);

        // 3. Filter pencarian nama (Eloquent binding — aman dari SQLi)
        if (!empty($validated['search'])) {
            $query->where('name', 'like', '%' . $validated['search'] . '%');
        }

        // 4. Filter berdasarkan kategori (nilai sudah divalidasi 'exists:categories,id')
        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        // 5. Filter rentang harga
        if (!empty($validated['min_price'])) {
            $query->where('price', '>=', $validated['min_price']);
        }
        if (!empty($validated['max_price'])) {
            $query->where('price', '<=', $validated['max_price']);
        }

        // 6. Sorting — nilai divalidasi via 'in:...' (whitelist), tidak bisa dimanipulasi
        match ($validated['sort'] ?? 'latest') {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating'     => $query->orderBy('rating_avg', 'desc'),
            default      => $query->latest(),
        };

        // 7. Ambil data dengan paginasi, pertahankan parameter filter di URL
        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Menampilkan detail satu produk beserta testimoni yang sudah disetujui.
     */
    public function show(int $id)
    {
        // findOrFail sudah aman dari SQLi karena $id di-cast integer
        $product = Product::with([
            'category',
            'testimonials' => fn($q) => $q->where('is_approved', true)->latest()->take(5),
        ])->findOrFail($id);

        // Paksa sinkronisasi rating agar data dummy (halu) segera bersih
        $product->updateRatings();

        return view('products.show', compact('product'));
    }
}
