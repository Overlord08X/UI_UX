<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ArticleController extends Controller
{
    private $wpUrl = 'https://blog.overlord.my.id/wp-json/wp/v2';

    public function index()
    {
        $response = Http::get("{$this->wpUrl}/posts?_embed&per_page=9");
        $articles = $response->successful() ? $response->json() : [];
        return view('pages.article.index', compact('articles'));
    }

    public function show($slug)
    {
        $response = Http::get("{$this->wpUrl}/posts?slug={$slug}&_embed");
        $article = $response->successful() ? ($response->json()[0] ?? null) : null;
        
        if(!$article) abort(404);
        return view('pages.article.show', compact('article'));
    }
}
