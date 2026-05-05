<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'supplier'])
            ->latest()
            ->get();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('products.form', [
            'product' => new Product(['is_active' => true, 'min_stock' => 5, 'unit' => 'pcs']),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $product = Product::create($this->payload($request));
        $activityLogger->log('product', 'created', $product, ['name' => $product->name, 'code' => $product->code]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        return view('products.show', ['product' => $product->load(['category', 'supplier'])]);
    }

    public function edit(Product $product): View
    {
        return view('products.form', [
            'product' => $product,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(StoreProductRequest $request, Product $product, ActivityLogger $activityLogger): RedirectResponse
    {
        $payload = $this->payload($request, $product);
        $product->update($payload);
        $activityLogger->log('product', 'updated', $product, ['name' => $product->name, 'code' => $product->code]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product, ActivityLogger $activityLogger): RedirectResponse
    {
        $product->update(['is_active' => false]);
        $activityLogger->log('product', 'deleted', $product, ['name' => $product->name, 'code' => $product->code]);

        return back()->with('success', 'Produk dinonaktifkan.');
    }

    public function labels(Product $product): View
    {
        return view('products.labels', compact('product'));
    }

    private function payload(StoreProductRequest $request, ?Product $product = null): array
    {
        $payload = $request->safe()->except('image');
        $payload['barcode'] = $payload['barcode'] ?: $this->generateBarcode();
        $payload['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($product?->image) {
                Storage::disk('public')->delete($product->image);
            }

            $payload['image'] = $request->file('image')->store('products', 'public');
        }

        return $payload;
    }

    private function generateBarcode(): string
    {
        do {
            $barcode = '89'.now()->format('ymdHis').Str::padLeft((string) random_int(0, 999), 3, '0');
        } while (Product::where('barcode', $barcode)->exists());

        return $barcode;
    }
}
