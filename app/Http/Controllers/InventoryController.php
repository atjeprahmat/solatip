<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\ActivityLogger;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        $movements = StockMovement::query()
            ->with(['product:id,name,code,stock,min_stock', 'user:id,name'])
            ->latest('moved_at')
            ->limit(1000)
            ->get();

        return view('inventory.index', [
            'movements' => $movements,
            'products' => Product::orderBy('name')->get(['id', 'name', 'code']),
            'lowStockProducts' => Product::query()
                ->whereColumn('stock', '<=', 'min_stock')
                ->orderBy('stock')
                ->limit(10)
                ->get(['id', 'name', 'code', 'stock', 'min_stock']),
        ]);
    }

    public function create(Request $request): View
    {
        return view('inventory.form', [
            'products' => Product::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code', 'stock']),
            'selectedType' => $request->query('type', 'in'),
        ]);
    }

    public function store(StoreStockMovementRequest $request, InventoryService $inventoryService, ActivityLogger $activityLogger): RedirectResponse
    {
        $movement = $inventoryService->move(
            $request->user(),
            (int) $request->validated('product_id'),
            $request->validated('type'),
            (int) $request->validated('quantity'),
            $request->validated('reference_number'),
            $request->validated('notes')
        );
        $activityLogger->log('inventory', $movement->type, $movement, [
            'product' => $movement->product?->name,
            'quantity_change' => $movement->quantity_change,
            'quantity_before' => $movement->quantity_before,
            'quantity_after' => $movement->quantity_after,
        ]);

        return redirect()->route('admin.inventory.index')->with('success', 'Mutasi stok berhasil disimpan.');
    }
}
