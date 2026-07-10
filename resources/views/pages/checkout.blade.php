@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
    <h1 class="text-2xl font-extrabold text-gray-900 mb-6 tracking-tight">Checkout</h1>
    
    <form action="{{ route('pesanan.store') }}" method="POST" class="flex flex-col lg:flex-row gap-8">
        @csrf
        <!-- Left: Address & Items -->
        <div class="w-full lg:w-2/3">
            
            <!-- Address Section -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-4">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Alamat Pengiriman</h2>
                <div class="border-t border-gray-100 pt-4">
                    <p class="font-bold text-gray-800 mb-1">{{ auth()->user()->name }} <span class="font-normal text-gray-500">(Utama)</span></p>
                    <p class="text-gray-600 text-sm mb-4">081234567890</p>
                    <textarea name="address" required class="w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm" rows="3" placeholder="Contoh: Jl. Sudirman No. 123, RT 01/RW 02, Patokan: Sebelah warung biru"></textarea>
                    <div class="mt-4 flex gap-2">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50">Pilih Alamat Lain</button>
                    </div>
                </div>
            </div>

            <!-- Items Section -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-4">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Barang yang dibeli</h2>
                
                <div class="border-t border-gray-100 pt-4">
                    <p class="font-bold text-gray-800 mb-4 flex items-center">Labstore Official <i data-feather="check-circle" class="w-4 h-4 text-emerald-500 ml-1"></i></p>
                    <p class="text-sm text-gray-500 mb-4">Jakarta Pusat</p>
                    
                    @foreach($cart as $id => $item)
                        <div class="flex mb-6 last:mb-0">
                            <img src="{{ $item['image'] ?? asset('images/no-image.jpg') }}" class="w-16 h-16 rounded-lg object-cover border border-gray-100">
                            <div class="ml-4 flex-1">
                                <h3 class="text-sm text-gray-800 line-clamp-2">{{ $item['name'] }}</h3>
                                <p class="text-xs text-gray-500 mt-1">{{ $item['qty'] }} Barang ({{ rand(200, 500) }} gr)</p>
                                <p class="font-bold text-gray-900 mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach

                    <div class="border-t border-gray-100 pt-4 mt-2">
                        <label class="block text-sm font-bold text-gray-900 mb-2">Pilih Pengiriman</label>
                        <select class="w-full md:w-1/2 rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                            <option value="reguler">Reguler (Rp 15.000) - Estimasi 2-3 hari</option>
                            <option value="nextday">Next Day (Rp 25.000) - Estimasi 1 hari</option>
                            <option value="instan">Instan (Rp 40.000) - 3 Jam Tiba</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right: Summary -->
        <div class="w-full lg:w-1/3">
            <div class="bg-white border border-gray-200 rounded-xl p-5 sticky top-24 shadow-sm">
                
                <!-- Payment Method (Dummy for demo) -->
                <div class="mb-6">
                    <h3 class="font-bold text-gray-900 mb-3">Metode Pembayaran</h3>
                    <select name="payment_method" class="w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        <option value="gopay">GoPay / GoPay Later</option>
                        <option value="bca">BCA Virtual Account</option>
                        <option value="mandiri">Mandiri Virtual Account</option>
                        <option value="credit">Kartu Kredit / Debit</option>
                    </select>
                </div>

                <h3 class="font-bold text-gray-900 mb-4 border-t border-gray-100 pt-4">Ringkasan Belanja</h3>
                
                <div class="space-y-3 mb-4 text-sm text-gray-600">
                    <div class="flex justify-between">
                        <span>Total Harga ({{ count($cart) }} Barang)</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Total Ongkos Kirim</span>
                        <span>Rp 15.000</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Biaya Asuransi</span>
                        <span>Rp 2.500</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Biaya Layanan</span>
                        <span>Rp 1.000</span>
                    </div>
                </div>
                
                <div class="border-t border-gray-100 pt-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-900 text-lg">Total Tagihan</span>
                        <span class="text-xl font-extrabold text-emerald-500">Rp {{ number_format($total + 18500, 0, ',', '.') }}</span>
                    </div>
                </div>
                
                <div class="mb-4 text-xs text-gray-500">
                    Dengan melanjutkan checkout, kamu menyetujui <a href="#" class="text-emerald-500 hover:underline">Syarat & Ketentuan</a> Labstore.
                </div>

                <button type="submit" class="w-full bg-emerald-500 text-white py-3 rounded-lg font-bold hover:bg-emerald-600 transition shadow-sm text-lg flex justify-center items-center">
                    Bayar
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
