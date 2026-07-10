@extends('admin.dashboard')

@section('header', 'Dashboard Utama')

@section('admin_content')
<div class="space-y-8">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Total Pesanan -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex items-center space-x-4">
            <div class="p-4 bg-blue-50 text-blue-500 rounded-xl">
                <i data-feather="shopping-bag" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Pesanan</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $totalPesanan }}</h3>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex items-center space-x-4">
            <div class="p-4 bg-emerald-50 text-emerald-500 rounded-xl">
                <i data-feather="dollar-sign" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Pendapatan</p>
                <h3 class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Total Produk -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex items-center space-x-4">
            <div class="p-4 bg-orange-50 text-orange-500 rounded-xl">
                <i data-feather="box" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Produk</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $totalProduct }}</h3>
            </div>
        </div>

        <!-- Total Pengguna -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex items-center space-x-4">
            <div class="p-4 bg-purple-50 text-purple-500 rounded-xl">
                <i data-feather="users" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Pengguna</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $totalUser }}</h3>
            </div>
        </div>
    </div>

    <!-- Chart & Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Visual SVG Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 lg:col-span-2">
            <h3 class="text-base font-bold text-gray-800 mb-4">Grafik Pendapatan Bulanan</h3>
            <div class="h-64 flex items-end justify-between gap-2 pt-6 border-b border-gray-100">
                @php
                    $chartData = [
                        ['month' => 'Jan', 'value' => 45],
                        ['month' => 'Feb', 'value' => 60],
                        ['month' => 'Mar', 'value' => 50],
                        ['month' => 'Apr', 'value' => 75],
                        ['month' => 'Mei', 'value' => 90],
                        ['month' => 'Jun', 'value' => 110],
                    ];
                @endphp
                @foreach($chartData as $data)
                <div class="flex-1 flex flex-col items-center group cursor-pointer">
                    <div class="w-full bg-emerald-100 hover:bg-emerald-500 transition duration-300 rounded-t-lg relative" style="height: {{ $data['value'] * 1.5 }}px">
                        <span class="absolute -top-7 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded opacity-0 group-hover:opacity-100 transition shadow">
                            {{ $data['value'] }}jt
                        </span>
                    </div>
                    <span class="text-xs text-gray-500 mt-3 font-semibold">{{ $data['month'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Info Card WordPress -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-gray-800 mb-2">Integrasi CMS WordPress</h3>
                <p class="text-sm text-gray-500 leading-relaxed mb-6">
                    Penerbitan artikel edukasi teknologi dikelola langsung melalui portal **WordPress Headless CMS** di subdomain `blog.overlord.my.id`. Laravel menarik konten secara instan lewat REST API.
                </p>
            </div>
            <a href="{{ route('admin.artikel.manage') }}" target="_blank" class="w-full text-center bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold py-3 rounded-lg shadow-sm transition block">
                Buka Panel WordPress &rarr;
            </a>
        </div>
    </div>

    <!-- Recent Transactions Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-base font-bold text-gray-800">Transaksi Terbaru</h3>
            <a href="{{ route('admin.transaksi.index') }}" class="text-sm text-emerald-500 hover:underline font-bold">Lihat Semua</a>
        </div>
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                <tr>
                    <th class="py-4 px-6">Invoice</th>
                    <th class="py-4 px-6">Pelanggan</th>
                    <th class="py-4 px-6">Total Belanja</th>
                    <th class="py-4 px-6">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse($recentTransactions as $transaction)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-4 px-6 font-bold text-gray-900">{{ $transaction->invoice_number }}</td>
                    <td class="py-4 px-6">{{ $transaction->user->name ?? 'User #'.$transaction->user_id }}</td>
                    <td class="py-4 px-6 font-bold text-emerald-600">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">
                        @php
                            $statusColors = [
                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'paid' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'shipped' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'completed' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                'cancelled' => 'bg-red-100 text-red-700 border-red-200'
                            ];
                            $color = $statusColors[$transaction->status] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $color }}">
                            {{ $transaction->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-8 text-center text-gray-400 font-medium">Belum ada transaksi masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
