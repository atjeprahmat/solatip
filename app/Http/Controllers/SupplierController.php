<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Models\Supplier;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::query()
            ->latest()
            ->get();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        return view('suppliers.create', [
            'supplier' => new Supplier(['is_active' => true]),
        ]);
    }

    public function store(StoreSupplierRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $supplier = Supplier::create($request->validated() + ['is_active' => $request->boolean('is_active')]);
        $activityLogger->log('supplier', 'created', $supplier, ['name' => $supplier->name]);

        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(StoreSupplierRequest $request, Supplier $supplier, ActivityLogger $activityLogger): RedirectResponse
    {
        $supplier->update($request->validated() + ['is_active' => $request->boolean('is_active')]);
        $activityLogger->log('supplier', 'updated', $supplier, ['name' => $supplier->name]);

        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier, ActivityLogger $activityLogger): RedirectResponse
    {
        if ($supplier->products()->exists()) {
            return back()->with('error', 'Supplier masih dipakai produk, tidak bisa dihapus.');
        }

        $activityLogger->log('supplier', 'deleted', $supplier, ['name' => $supplier->name]);
        $supplier->delete();

        return back()->with('success', 'Supplier berhasil dihapus.');
    }
}
