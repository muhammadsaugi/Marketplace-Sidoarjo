<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    /**
     * Menghitung ulang rata-rata rating dan jumlah ulasan dari database.
     * Dipanggil setiap kali ada ulasan yang disetujui atau disembunyikan.
     */
    public function updateRatings()
    {
        $approvedTestimonials = $this->testimonials()->where('is_approved', true);
        
        $this->rating_count = $approvedTestimonials->count();
        $this->rating_avg   = $this->rating_count > 0 ? $approvedTestimonials->avg('rating') : 0;
        
        return $this->save();
    }
}
