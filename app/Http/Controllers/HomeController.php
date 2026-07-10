<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil produk promo (yang diflag is_featured) untuk Carousel Banner
        $promoProducts = Product::where('is_featured', true)->take(4)->get();
        
        // Ambil semua produk untuk grid rekomendasi utama di bawah
        $featuredProducts = Product::latest()->get();
        
        return view('pages.home', compact('promoProducts', 'featuredProducts'));
    }
}
