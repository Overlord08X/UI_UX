<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing products to prevent duplicate entries if run multiple times
        Product::query()->delete();

        $products = [
            [
                'name' => 'Laptop Asus ROG Strix G15', 
                'price' => 15500000, 
                'stock' => 10, 
                'desc' => 'Laptop gaming AMD Ryzen 7 dengan kartu grafis RTX 3050. Layar 144Hz FHD sangat mulus untuk kompetitif gaming.', 
                'image' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=800&q=80',
                'is_featured' => true
            ],
            [
                'name' => 'MacBook Pro M2 2023 Space Gray', 
                'price' => 24000000, 
                'stock' => 5, 
                'desc' => 'MacBook Pro terbaru dengan chip Apple M2. Performa handal untuk editing video 4K dan pemrosesan kompilasi kode pemrograman.', 
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
                'is_featured' => true
            ],
            [
                'name' => 'Mechanical Keyboard Keychron K2 V2', 
                'price' => 1200000, 
                'stock' => 50, 
                'desc' => 'Keyboard mekanikal nirkabel tata letak 75% dengan opsi switch Gateron G-Pro. Kompatibel penuh dengan MacOS dan Windows.', 
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80',
                'is_featured' => true
            ],
            [
                'name' => 'Mouse Logitech MX Master 3S', 
                'price' => 1500000, 
                'stock' => 30, 
                'desc' => 'Mouse nirkabel ergonomis premium yang dilengkapi dengan scrolling MagSpeed super cepat dan sensor 8K DPI untuk segala permukaan.', 
                'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?auto=format&fit=crop&w=800&q=80',
                'is_featured' => false
            ],
            [
                'name' => 'Monitor LG UltraGear 27 Inch Gaming', 
                'price' => 4500000, 
                'stock' => 15, 
                'desc' => 'Monitor gaming IPS resolusi QHD (2560x1440) dengan waktu respons 1ms GtG dan refresh rate 144Hz. Mendukung NVIDIA G-Sync.', 
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=800&q=80',
                'is_featured' => false
            ],
            [
                'name' => 'Headphone Sony WH-1000XM5 ANC', 
                'price' => 4800000, 
                'stock' => 20, 
                'desc' => 'Headphone nirkabel penutup telinga dengan teknologi noise cancelling industri terdepan. Daya tahan baterai hingga 30 jam.', 
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                'is_featured' => false
            ],
            [
                'name' => 'SSD NVMe Samsung 980 Pro 1TB', 
                'price' => 2100000, 
                'stock' => 40, 
                'desc' => 'Solid State Drive internal PCIe Gen 4x4 M.2 untuk kecepatan transfer data baca hingga 7000 MB/s. Cocok untuk PC dan PS5.', 
                'image' => 'https://images.unsplash.com/photo-1597872200969-2b65dff50a4b?auto=format&fit=crop&w=800&q=80',
                'is_featured' => false
            ],
            [
                'name' => 'RAM Corsair Vengeance RGB 16GB Kit', 
                'price' => 900000, 
                'stock' => 60, 
                'desc' => 'Kit RAM DDR4 3200MHz (2x8GB) dengan pencahayaan RGB dinamis. Dioptimalkan penuh untuk platform Intel dan AMD.', 
                'image' => 'https://images.unsplash.com/photo-1562976540-1502c2145186?auto=format&fit=crop&w=800&q=80',
                'is_featured' => false
            ],
            [
                'name' => 'Microphone Podcast Shure MV7 USB', 
                'price' => 3800000, 
                'stock' => 10, 
                'desc' => 'Mikrofon vokal dinamis podcast profesional yang menawarkan output XLR dan USB. Memiliki fitur kontrol sentuh intuitif.', 
                'image' => 'https://images.unsplash.com/photo-1590608897129-79da98d15969?auto=format&fit=crop&w=800&q=80',
                'is_featured' => false
            ],
            [
                'name' => 'Webcam Logitech C922 Pro Stream', 
                'price' => 1100000, 
                'stock' => 25, 
                'desc' => 'Kamera webcam USB definisi tinggi 1080p pada 30fps atau 720p pada 60fps. Dilengkapi tripod mini gratis.', 
                'image' => 'https://images.unsplash.com/photo-1629426300400-b740fa2f416a?auto=format&fit=crop&w=800&q=80',
                'is_featured' => false
            ],
            [
                'name' => 'VGA Nvidia Geforce RTX 4070 Ti 12GB', 
                'price' => 14500000, 
                'stock' => 8, 
                'desc' => 'Kartu grafis desktop arsitektur Ada Lovelace terbaru. Mendukung penuh ray tracing generasi ketiga dan teknologi DLSS 3.', 
                'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?auto=format&fit=crop&w=800&q=80',
                'is_featured' => true
            ],
            [
                'name' => 'Casing NZXT H510 Flow Matte Black', 
                'price' => 1350000, 
                'stock' => 12, 
                'desc' => 'Casing mid-tower kompak dengan panel depan berlubang untuk aliran udara yang maksimal. Desain minimalis panel tempered glass.', 
                'image' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=800&q=80',
                'is_featured' => false
            ],
        ];

        foreach ($products as $p) {
            Product::create([
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'price' => $p['price'],
                'stock' => $p['stock'],
                'description' => $p['desc'],
                'image_url' => $p['image'],
                'is_featured' => $p['is_featured'],
            ]);
        }
    }
}
