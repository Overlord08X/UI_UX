<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()->latest()->get();

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRequest($request);
        $data['slug'] = Str::slug($data['title']);
        $data['published_at'] = $this->resolvePublishedAt($request);
        $data['is_published'] = $request->boolean('is_published');

        Article::create($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validateRequest($request);
        $data['slug'] = Str::slug($data['title']);
        $data['published_at'] = $this->resolvePublishedAt($request);
        $data['is_published'] = $request->boolean('is_published');

        $article->update($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['required', 'url', 'max:2048'],
            'excerpt' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }

    private function resolvePublishedAt(Request $request): ?Carbon
    {
        if (! $request->filled('published_at')) {
            return $request->boolean('is_published') ? now() : null;
        }

        return Carbon::parse($request->input('published_at'));
    }
}
