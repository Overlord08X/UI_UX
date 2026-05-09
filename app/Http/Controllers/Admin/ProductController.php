<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRequest($request);
        $data['slug'] = Str::slug($data['name']);
        $data['specs'] = $this->parseSpecs($request->input('specs', ''));
        $data['is_featured'] = $request->boolean('is_featured');

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateRequest($request);
        $data['slug'] = Str::slug($data['name']);
        $data['specs'] = $this->parseSpecs($request->input('specs', ''));
        $data['is_featured'] = $request->boolean('is_featured');

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'image_url' => ['required', 'url', 'max:2048'],
            'specs' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
    }

    private function parseSpecs(?string $specs): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $specs))
            ->map(fn (string $spec) => trim($spec))
            ->filter()
            ->values()
            ->all();
    }
}
