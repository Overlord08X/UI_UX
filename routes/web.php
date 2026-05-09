<?php

use App\Models\Article;
use App\Models\Product;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\LapStoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LapStoreController::class, 'index']);

Route::get('/products/{product:slug}', function (Product $product) {
    return view('products.show', compact('product'));
})->name('products.show');

Route::get('/articles/{article:slug}', function (Article $article) {
    return view('articles.show', compact('article'));
})->name('articles.show');

Route::prefix('admin')
	->name('admin.')
	->group(function (): void {
		Route::resource('products', ProductController::class)->except(['show']);
		Route::resource('articles', ArticleController::class)->except(['show']);
	});
