<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LapStoreController extends Controller
{
    public function index(): View
    {
        $products = $this->getProducts();
        $articles = $this->getArticles();
        $featuredProduct = collect($products)->firstWhere('is_featured', true) ?? $products[0];

        return view('lapstore', [
            'products' => $products,
            'featuredProduct' => $featuredProduct,
            'articles' => $articles,
            'stats' => [
                ['label' => 'Produk aktif', 'value' => number_format(count($products), 0, ',', '.')],
                ['label' => 'Artikel', 'value' => number_format(count($articles), 0, ',', '.')],
                ['label' => 'Terjual', 'value' => '581'],
            ],
            'dashboardMetrics' => [
                ['label' => 'Total Produk', 'value' => number_format(count($products), 0, ',', '.')],
                ['label' => 'Total Artikel', 'value' => number_format(count($articles), 0, ',', '.')],
                ['label' => 'Transaksi', 'value' => '581'],
                ['label' => 'Pendapatan', 'value' => 'Rp 75JT'],
            ],
            'cartItem' => [
                'name' => $featuredProduct['name'],
                'quantity' => 1,
                'price' => $featuredProduct['price'],
            ],
            'historyItem' => [
                'invoice' => '#INV001',
                'product' => $featuredProduct['name'],
                'status' => 'Selesai',
                'total' => $featuredProduct['price'],
            ],
            'manageProduct' => [
                'name' => $featuredProduct['name'],
                'price' => $featuredProduct['price'],
                'stock' => 12,
            ],
        ]);
    }

    private function getProducts(): array
    {
        if (! Schema::hasTable('products')) {
            return $this->fallbackProducts();
        }

        $products = Product::query()
            ->orderByDesc('is_featured')
            ->latest()
            ->get();

        if ($products->isEmpty()) {
            return $this->fallbackProducts();
        }

        return $products->map(function (Product $product): array {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $this->formatCurrency((int) $product->price),
                'image' => $product->image_url,
                'specs' => $product->specs ?? [],
                'slug' => $product->slug,
                'is_featured' => $product->is_featured,
            ];
        })->all();
    }

    private function getArticles(): array
    {
        if (! Schema::hasTable('articles')) {
            return $this->fallbackArticles();
        }

        $articles = Article::query()->latest()->get();

        if ($articles->isEmpty()) {
            return $this->fallbackArticles();
        }

        return $articles->map(function (Article $article): array {
            return [
                'id' => $article->id,
                'title' => $article->title,
                'image' => $article->image_url,
                'slug' => $article->slug,
            ];
        })->all();
    }

    private function formatCurrency(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    private function fallbackProducts(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'ThinkPad X1 Carbon',
                'slug' => Str::slug('ThinkPad X1 Carbon'),
                'price' => 'Rp 8.500.000',
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=1200&auto=format&fit=crop',
                'specs' => ['Intel Core i7', 'RAM 16GB', 'SSD 512GB', 'Full HD Display'],
                'is_featured' => true,
            ],
            [
                'id' => 2,
                'name' => 'MacBook Pro M1',
                'slug' => Str::slug('MacBook Pro M1'),
                'price' => 'Rp 15.000.000',
                'image' => 'https://images.unsplash.com/photo-1517336714739-489689fd1ca8?q=80&w=1200&auto=format&fit=crop',
                'specs' => ['Apple M1', 'RAM 16GB', 'SSD 512GB', 'Retina Display'],
                'is_featured' => false,
            ],
            [
                'id' => 3,
                'name' => 'ASUS ROG Zephyrus',
                'slug' => Str::slug('ASUS ROG Zephyrus'),
                'price' => 'Rp 18.000.000',
                'image' => 'https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?q=80&w=1200&auto=format&fit=crop',
                'specs' => ['AMD Ryzen 9', 'RAM 32GB', 'SSD 1TB', '144Hz Display'],
                'is_featured' => false,
            ],
        ];
    }

    private function fallbackArticles(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Tips Membeli Laptop Second Berkualitas',
                'slug' => Str::slug('Tips Membeli Laptop Second Berkualitas'),
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1200&auto=format&fit=crop',
            ],
            [
                'id' => 2,
                'title' => 'Rekomendasi Laptop Coding 2026',
                'slug' => Str::slug('Rekomendasi Laptop Coding 2026'),
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1200&auto=format&fit=crop',
            ],
        ];
    }
}
