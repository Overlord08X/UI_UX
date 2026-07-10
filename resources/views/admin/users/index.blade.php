@extends('admin.dashboard')

@section('header', 'Kelola Pengguna')

@section('admin_content')
<div class="space-y-6">
    <!-- Success / Error Feedback -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- User Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-base font-bold text-gray-800">Daftar Pengguna Terdaftar</h3>
            <span class="text-xs bg-emerald-50 text-emerald-600 font-bold px-3 py-1 rounded-full">
                Total: {{ $users->total() }} Pengguna
            </span>
        </div>
        
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                <tr>
                    <th class="py-4 px-6">No</th>
                    <th class="py-4 px-6">Nama Lengkap</th>
                    <th class="py-4 px-6">Alamat Email</th>
                    <th class="py-4 px-6">Bergabung Pada</th>
                    <th class="py-4 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse($users as $index => $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-4 px-6">{{ $users->firstItem() + $index }}</td>
                    <td class="py-4 px-6 font-bold text-gray-900 flex items-center">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=10b981&color=fff" class="w-7 h-7 rounded-full mr-3">
                        {{ $user->name }}
                    </td>
                    <td class="py-4 px-6">{{ $user->email }}</td>
                    <td class="py-4 px-6">{{ $user->created_at->format('d M Y H:i') }}</td>
                    <td class="py-4 px-6 text-center">
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.pengguna.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold hover:underline text-xs flex items-center justify-center mx-auto">
                                <i data-feather="trash-2" class="w-4 h-4 mr-1"></i> Hapus
                            </button>
                        </form>
                        @else
                        <span class="text-xs text-gray-400 font-medium italic">Akun Anda</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-gray-400 font-medium">Belum ada pengguna terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="p-6 border-t border-gray-100">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
