<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Support\StoreSettings;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        return view('pos.index', [
            'products' => Product::where('is_active', true)->where('stock', '>', 0)->orderBy('name')->limit(60)->get(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate(['search' => ['nullable', 'string', 'max:120']]);

        $products = Product::query()
            ->select(['id', 'code', 'name', 'barcode', 'selling_price', 'stock'])
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->when($request->search, fn ($query, $search) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->limit(20)
            ->get()
            ->map(fn (Product $product) => $this->productPayload($product));

        return response()->json($products);
    }

    public function scan(Request $request): JsonResponse
    {
        $request->validate(['barcode' => ['required', 'string']]);

        $product = Product::where('barcode', $request->barcode)->where('is_active', true)->first();

        if (! $product) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        return response()->json($this->productPayload($product));
    }

    public function checkout(CheckoutRequest $request, SaleService $saleService): RedirectResponse
    {
        $sale = $saleService->checkout(
            $request->user(),
            $request->validated('items'),
            (int) $request->validated('paid_amount'),
            (int) ($request->validated('discount') ?? 0),
            $request->validated('payment_method'),
            $request->validated('client_reference')
        );

        return redirect()->route('cashier.pos.success', $sale)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function success(Sale $sale): View
    {
        return view('pos.success', ['sale' => $sale->load(['items', 'cashier'])]);
    }

    public function receipt(Sale $sale): View
    {
        $store = StoreSettings::get();
        $paper = request()->query('paper', $store->receipt_paper_size);

        return view('pos.receipt', [
            'sale' => $sale->load(['items', 'cashier']),
            'store' => $store,
            'paper' => in_array($paper, ['58', '80'], true) ? $paper : '80',
        ]);
    }

    private function productPayload(Product $product): array
    {
        return [
            'id' => $product->id,
            'code' => $product->code,
            'name' => $product->name,
            'barcode' => $product->barcode,
            'price' => $product->selling_price,
            'stock' => $product->stock,
        ];
    }
}
