@extends('admin.dashboard')

@section('header', 'Kelola Transaksi')

@section('admin_content')
<div class="space-y-6">
    <!-- Success Feedback -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Transaction Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-base font-bold text-gray-800">Daftar Transaksi Masuk</h3>
            <span class="text-xs bg-emerald-50 text-emerald-600 font-bold px-3 py-1 rounded-full">
                Total: {{ $pesanans->total() }} Pesanan
            </span>
        </div>
        
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                <tr>
                    <th class="py-4 px-6">Invoice</th>
                    <th class="py-4 px-6">Pelanggan</th>
                    <th class="py-4 px-6">Alamat Kirim</th>
                    <th class="py-4 px-6">Total Belanja</th>
                    <th class="py-4 px-6">Status Saat Ini</th>
                    <th class="py-4 px-6 text-center">Aksi / Ubah Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse($pesanans as $pesanan)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-4 px-6 font-bold text-gray-900">{{ $pesanan->invoice_number }}</td>
                    <td class="py-4 px-6 font-semibold">{{ $pesanan->user->name ?? 'User #'.$pesanan->user_id }}</td>
                    <td class="py-4 px-6 text-xs max-w-xs truncate">{{ $pesanan->shipping_address }}</td>
                    <td class="py-4 px-6 font-bold text-emerald-600">Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">
                        @php
                            $statusColors = [
                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'paid' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'shipped' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'completed' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                'cancelled' => 'bg-red-100 text-red-700 border-red-200'
                            ];
                            $color = $statusColors[$pesanan->status] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $color }}">
                            {{ $pesanan->status }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <form action="{{ route('admin.transaksi.status', $pesanan->id) }}" method="POST" class="flex items-center justify-center space-x-2">
                            @csrf
                            @method('PUT')
                            <select name="status" class="rounded-lg border border-gray-300 px-2 py-1 text-xs focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800">
                                <option value="pending" {{ $pesanan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $pesanan->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="shipped" {{ $pesanan->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="completed" {{ $pesanan->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $pesanan->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm transition">
                                Update
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-400 font-medium">Belum ada transaksi masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        @if($pesanans->hasPages())
        <div class="p-6 border-t border-gray-100">
            {{ $pesanans->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
