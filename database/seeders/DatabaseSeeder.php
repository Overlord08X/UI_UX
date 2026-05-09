<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $products = [
            [
                'name' => 'ThinkPad X1 Carbon',
                'price' => 8500000,
                'image_url' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=1200&auto=format&fit=crop',
                'specs' => ['Intel Core i7', 'RAM 16GB', 'SSD 512GB', 'Full HD Display'],
                'description' => 'Laptop second premium dengan performa tinggi untuk coding, desain, dan kebutuhan profesional.',
                'stock' => 12,
                'is_featured' => true,
            ],
            [
                'name' => 'MacBook Pro M1',
                'price' => 15000000,
                'image_url' => 'https://images.unsplash.com/photo-1517336714739-489689fd1ca8?q=80&w=1200&auto=format&fit=crop',
                'specs' => ['Apple M1', 'RAM 16GB', 'SSD 512GB', 'Retina Display'],
                'description' => 'Laptop Apple second yang ideal untuk produktivitas dan editing ringan.',
                'stock' => 7,
                'is_featured' => false,
            ],
            [
                'name' => 'ASUS ROG Zephyrus',
                'price' => 18000000,
                'image_url' => 'https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?q=80&w=1200&auto=format&fit=crop',
                'specs' => ['AMD Ryzen 9', 'RAM 32GB', 'SSD 1TB', '144Hz Display'],
                'description' => 'Laptop gaming second dengan layar cepat dan performa tinggi.',
                'stock' => 5,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => Str::slug($product['name'])],
                $product + ['slug' => Str::slug($product['name'])]
            );
        }

        $articles = [
            [
                'title' => 'Tips Membeli Laptop Second Berkualitas',
                'image_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1200&auto=format&fit=crop',
                'excerpt' => 'Panduan singkat memilih laptop second yang aman dan layak pakai.',
                'body' => 'Gunakan checklist kondisi fisik, baterai, layar, keyboard, dan riwayat servis sebelum membeli laptop second.',
                'is_published' => true,
            ],
            [
                'title' => 'Rekomendasi Laptop Coding 2026',
                'image_url' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1200&auto=format&fit=crop',
                'excerpt' => 'Pilihan laptop yang nyaman untuk coding dan multitasking.',
                'body' => 'Laptop untuk coding sebaiknya punya SSD, RAM minimal 16GB, dan layar yang nyaman untuk mata.',
                'is_published' => true,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                $article + [
                    'slug' => Str::slug($article['title']),
                    'published_at' => now(),
                ]
            );
        }
    }
}
