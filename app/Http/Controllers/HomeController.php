<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        // Optimized with Eager Loading to avoid N+1 queries in welcome page
        $bestSellers = Product::with('category')
            ->where('is_active', true)
            ->where('is_best_seller', true)
            ->take(4)
            ->get();

        $testimonials = Testimonial::with(['product', 'order'])
            ->where('is_approved', true)
            ->take(6)
            ->get();

        // AUTO-SYNC ICON: Memastikan kategori lama mendapatkan ikon yang benar tanpa reset DB
        $categoryIcons = [
            'Olahan Seafood'  => 'fa-fish',
            'Camilan Kering'  => 'fa-cookie-bite',
            'Kue Tradisional' => 'fa-bowl-food',
            'Bumbu & Sambal'  => 'fa-pepper-hot',
            'Batik Jetis'     => 'fa-shirt',
        ];

        $categories = \App\Models\Category::all();
        foreach ($categories as $cat) {
            if (isset($categoryIcons[$cat->name]) && $cat->icon === 'fa-box') {
                $cat->update(['icon' => $categoryIcons[$cat->name]]);
            }
        }

        return view('welcome', compact('bestSellers', 'testimonials', 'categories'));
    }

    public function about()
    {
        // Ambil data pengaturan toko untuk ditampilkan di profil UMKM
        $setting = \App\Models\StoreSetting::first();
        return view('about', compact('setting'));
    }
}
