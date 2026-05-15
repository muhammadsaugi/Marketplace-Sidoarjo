<?php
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
        
        // Update statistik rating produk menggunakan method di model (Clean Code)
        if ($testimonial->product) {
            $testimonial->product->updateRatings();
        }

        $status = $testimonial->is_approved ? 'ditampilkan' : 'disembunyikan';
        return redirect()->back()->with('success', "Ulasan berhasil $status!");
    }

    public function sync()
    {
        $products = \App\Models\Product::all();
        foreach ($products as $product) {
            $product->updateRatings();
        }

        return redirect()->back()->with('success', "Seluruh rating produk telah berhasil disinkronkan dengan database ulasan!");
    }
}
