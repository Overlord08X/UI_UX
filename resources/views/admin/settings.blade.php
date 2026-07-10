@extends('admin.dashboard')

@section('header', 'Pengaturan Web')

@section('admin_content')
<div class="space-y-6 max-w-4xl" x-data="{ activeTab: 'umum' }">
    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-800">Konfigurasi Labstore</h2>
        <p class="text-xs text-gray-500 mt-1">Ubah konfigurasi dasar toko online, kontak perusahaan, tampilan, dan akun administrator.</p>
    </div>

    <!-- Tabs Navigation -->
    <div class="bg-white rounded-t-2xl border-t border-x border-gray-200 overflow-hidden flex divide-x divide-gray-100">
        <button @click="activeTab = 'umum'" :class="activeTab === 'umum' ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50'" class="flex-1 py-4 text-center text-sm font-medium transition focus:outline-none">
            Informasi Umum
        </button>
        <button @click="activeTab = 'kontak'" :class="activeTab === 'kontak' ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50'" class="flex-1 py-4 text-center text-sm font-medium transition focus:outline-none">
            Kontak & Lokasi
        </button>
        <button @click="activeTab = 'tampilan'" :class="activeTab === 'tampilan' ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50'" class="flex-1 py-4 text-center text-sm font-medium transition focus:outline-none">
            Tampilan
        </button>
        <button @click="activeTab = 'admin'" :class="activeTab === 'admin' ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50'" class="flex-1 py-4 text-center text-sm font-medium transition focus:outline-none">
            Akun Admin
        </button>
    </div>

    <!-- Tabs Content Container -->
    <div class="bg-white p-8 rounded-b-2xl border border-gray-200 shadow-sm">
        <form @submit.prevent="alert('Pengaturan berhasil disimpan! (Simulasi)')" class="space-y-6">
            <!-- Informasi Umum Tab -->
            <div x-show="activeTab === 'umum'" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Nama Situs / Toko</label>
                        <input type="text" value="Labstore E-Commerce" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Tagline Toko</label>
                        <input type="text" value="Toko Komputer & Hardware Terlengkap" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700">Deskripsi Situs</label>
                    <textarea rows="4" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800">Labstore adalah e-commerce terpercaya yang menyediakan berbagai macam komponen PC, hardware, laptop, dan aksesoris original untuk kebutuhan gaming maupun profesional.</textarea>
                </div>
            </div>

            <!-- Kontak & Lokasi Tab -->
            <div x-show="activeTab === 'kontak'" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Nomor WhatsApp CS</label>
                        <input type="text" value="6281234567890" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Alamat Email Toko</label>
                        <input type="email" value="support@labstore.com" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700">Alamat Fisik Toko</label>
                    <textarea rows="3" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800">Jl. Dharmawangsa No. 29, Fakultas Vokasi, Universitas Airlangga, Surabaya, Jawa Timur.</textarea>
                </div>
            </div>

            <!-- Tampilan Tab -->
            <div x-show="activeTab === 'tampilan'" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Warna Tema Utama</label>
                        <select class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800">
                            <option value="emerald" selected>Emerald Green (Tokopedia-like)</option>
                            <option value="blue">Classic Blue</option>
                            <option value="indigo">Indigo Corporate</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Jumlah Produk per Halaman Katalog</label>
                        <input type="number" value="12" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
                    </div>
                </div>
                <label class="flex items-center gap-3 text-sm font-bold text-gray-700 cursor-pointer pt-2">
                    <input type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-emerald-500 focus:ring-emerald-500">
                    Aktifkan Animasi Scroll Reveal di Halaman Depan
                </label>
            </div>

            <!-- Akun Admin Tab -->
            <div x-show="activeTab === 'admin'" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Username Admin</label>
                        <input type="text" value="admin" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Ubah Password Admin</label>
                        <input type="password" placeholder="••••••••" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex pt-6 border-t border-gray-100">
                <button type="submit" class="inline-flex items-center justify-center px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg shadow-sm transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
