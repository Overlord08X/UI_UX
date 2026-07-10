<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\User;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Hitung statistik untuk Dashboard Admin
        $totalPesanan = Pesanan::count();
        $totalPendapatan = Pesanan::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalUser = User::count();
        $totalProduct = Product::count();
        
        // Ambil 5 transaksi terbaru
        $recentTransactions = Pesanan::with('user')->latest()->take(5)->get();

        return view('admin.dashboard_home', compact(
            'totalPesanan', 
            'totalPendapatan', 
            'totalUser', 
            'totalProduct',
            'recentTransactions'
        ));
    }

    public function settings(): View
    {
        return view('admin.settings');
    }
}
