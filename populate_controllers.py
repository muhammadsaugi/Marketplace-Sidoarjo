import os

controllers = {
    "app/Http/Controllers/HomeController.php": """<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        // Highlight produk unggulan (Best Seller) dan Testimoni - AKSES BEBAS
        $bestSellers = Product::where('is_active', true)->where('is_best_seller', true)->take(4)->get();
        $testimonials = Testimonial::where('is_approved', true)->take(6)->get();
        return view('welcome', compact('bestSellers', 'testimonials'));
    }

    public function about()
    {
        // Profil UMKM, sejarah, lokasi toko, Google Maps - AKSES BEBAS
        return view('about');
    }
}
""",
    "app/Http/Controllers/ProductController.php": """<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Semua produk, filter kategori & harga, search, label Best Seller / Aman Diabetes
        $query = Product::where('is_active', true);
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->paginate(12);
        $categories = Category::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        // Foto produk, deskripsi, komposisi, info alergen, harga — tombol Beli memicu modal login
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }
}
""",
    "app/Http/Controllers/SpkBuyerController.php": """<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\SpkLog;

class SpkBuyerController extends Controller
{
    public function index()
    {
        // Wizard 4 langkah rekomendasi produk (Siapa, Budget, Rasa, Kondisi)
        return view('spk_buyer.index');
    }

    public function calculate(Request $request)
    {
        // Implementasi Algoritma SAW Sisi Pembeli
        // Kriteria Benefit/Cost dan Bobot berdasarkan step 4 (opsional)
        // Proses:
        // 1. Normalisasi matriks keputusan
        // 2. Kalikan dengan bobot (Bobot khusus kesehatan naik 35% jika relevan)
        // 3. Tampilkan 3 produk teratas sebagai rekomendasi
        
        $results = []; // Berisi array 3 produk tertinggi
        
        // Simpan log ke spk_logs
        /*
        SpkLog::create([
            'type' => 'buyer',
            'input_params' => json_encode($request->all()),
            'weights_used' => json_encode($weights),
            'results' => json_encode($results),
            'session_id' => session()->getId()
        ]);
        */
        return view('spk_buyer.result', compact('results'));
    }
}
""",
    "app/Http/Controllers/OrderController.php": """<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // Riwayat pesanan pembeli (Semua pesanan, filter status) - LOGIN REQUIRED
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('orders.index', compact('orders'));
    }

    public function track(Request $request)
    {
        // Lacak pesanan secara realtime - AKSES BEBAS
        $order = null;
        if ($request->has('order_code')) {
            $order = Order::where('order_code', $request->order_code)->first();
        }
        return view('orders.track', compact('order'));
    }
}
""",
    "app/Http/Controllers/Admin/ProductController.php": """<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        // CRUD produk: tambah, edit, hapus, atur stok
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Input dasar produk dan Input atribut SPK Pembeli & SPK Penjual secara lengkap
        // $product = Product::create($request->all());
        return redirect()->route('admin.products.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        // Update produk
        return redirect()->route('admin.products.index');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products.index');
    }
}
""",
    "app/Http/Controllers/Admin/OrderController.php": """<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        // Daftar semua pesanan, filter status
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        // Update status pengiriman pesanan
        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status,
            'tracking_number' => $request->tracking_number
        ]);
        return redirect()->back();
    }
}
""",
    "app/Http/Controllers/Admin/SpkSellerController.php": """<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\SpkLog;
use Illuminate\Support\Facades\Auth;

class SpkSellerController extends Controller
{
    public function index()
    {
        // Form: Pilih momen bulan ini, tandai kondisi stok & bahan baku
        $products = Product::where('is_active', true)->get();
        return view('admin.spk.index', compact('products'));
    }

    public function calculate(Request $request)
    {
        // Implementasi Algoritma AHP + SAW Sisi Penjual
        // 1. AHP: Mengubah bobot berdasarkan momen (Normal, Lebaran, Liburan, Akhir Tahun)
        // 2. SAW: Menghitung skor akhir setiap produk
        // 3. Tampilkan output label: FOKUS UTAMA, PRODUKSI NORMAL, PERTIMBANGKAN PROMO, EVALUASI ULANG
        
        $rankings = []; // array of produk dengan skor
        
        // Simpan log pencarian owner
        /*
        SpkLog::create([
            'type' => 'seller',
            'input_params' => json_encode($request->all()),
            'weights_used' => json_encode($weights),
            'results' => json_encode($rankings),
            'user_id' => Auth::id()
        ]);
        */
        
        return view('admin.spk.result', compact('rankings'));
    }
}
""",
    "app/Http/Controllers/Admin/TestimonialController.php": """<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function index()
    {
        // Moderasi ulasan pelanggan, approve/reject
        $testimonials = Testimonial::with(['order', 'product'])->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function toggleApproval($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->is_approved = !$testimonial->is_approved;
        $testimonial->save();
        
        // Jika approve, hitung ulang rata-rata rating di product
        return redirect()->back();
    }
}
""",
    "app/Http/Controllers/Admin/SettingController.php": """<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StoreSetting;

class SettingController extends Controller
{
    public function index()
    {
        // Profil toko, kontak, info pengiriman, konfigurasi Midtrans
        $setting = StoreSetting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = StoreSetting::first();
        if ($setting) {
            $setting->update($request->all());
        } else {
            StoreSetting::create($request->all());
        }
        return redirect()->back()->with('success', 'Pengaturan diperbarui.');
    }
}
"""
}

base_dir = "d:/project Laravel 13/oleh-oleh khas Sidoarjo"

for path, content in controllers.items():
    full_path = os.path.join(base_dir, path)
    os.makedirs(os.path.dirname(full_path), exist_ok=True)
    with open(full_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Updated {path}")
