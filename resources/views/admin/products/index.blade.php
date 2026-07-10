@extends('admin.dashboard')

@section('header', 'Kelola Produk')

@section('admin_content')
<div class="space-y-6">
    <!-- Success Feedback -->
    @if(session('status'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r shadow-sm">
            {{ session('status') }}
        </div>
    @endif

    <!-- Product Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-base font-bold text-gray-800">Daftar Produk Jualan</h3>
            <a href="{{ route('admin.produk.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg shadow-sm transition">
                <i data-feather="plus" class="w-4 h-4 mr-1"></i> Tambah Produk
            </a>
        </div>
        
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                <tr>
                    <th class="py-4 px-6">Produk</th>
                    <th class="py-4 px-6">Harga</th>
                    <th class="py-4 px-6">Stok</th>
                    <th class="py-4 px-6">Promo / Featured</th>
                    <th class="py-4 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-4 px-6 font-bold text-gray-900 flex items-center">
                        <img src="{{ $product->image_url }}" class="w-12 h-12 rounded-lg object-cover mr-4 border border-gray-200">
                        {{ $product->name }}
                    </td>
                    <td class="py-4 px-6 font-bold text-emerald-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">{{ $product->stock }} unit</td>
                    <td class="py-4 px-6">
                        @if($product->is_featured)
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                            Ya (Promo)
                        </span>
                        @else
                        <span class="text-gray-400 font-medium text-xs">Tidak</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-center">
                        <div class="flex items-center justify-center space-x-3">
                            <a href="{{ route('admin.produk.edit', $product->id) }}" class="text-blue-500 hover:text-blue-700 font-bold text-xs flex items-center">
                                <i data-feather="edit" class="w-4 h-4 mr-0.5"></i> Edit
                            </a>
                            <form action="{{ route('admin.produk.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs flex items-center">
                                    <i data-feather="trash-2" class="w-4 h-4 mr-0.5"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-gray-400 font-medium">Belum ada produk jualan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
