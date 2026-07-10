<?php
namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);
        
        return view('pages.checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang Anda kosong.');
        }

        $totalAmount = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);

        $pesanan = Pesanan::create([
            'user_id' => Auth::id(),
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'total_amount' => $totalAmount,
            'status' => 'paid',
            'payment_method' => $request->payment_method ?? 'transfer',
            'shipping_address' => $request->address ?? 'Alamat Default',
        ]);

        session()->forget('cart');
        return redirect()->route('pesanan.history')->with('success', 'Pembayaran berhasil diproses!');
    }

    public function history()
    {
        $pesanans = Pesanan::where('user_id', Auth::id())->latest()->get();
        return view('pages.history', compact('pesanans'));
    }

    public function adminIndex()
    {
        $pesanans = Pesanan::with('user')->latest()->paginate(10);
        return view('admin.transaksi.index', compact('pesanans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,paid,shipped,completed,cancelled']);
        
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update(['status' => $request->status]);
        
        return back()->with('success', "Status pesanan {$pesanan->invoice_number} berhasil diperbarui.");
    }
}
