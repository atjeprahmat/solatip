<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Models\Customer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = Customer::query()
            ->latest()
            ->get();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create', [
            'customer' => new Customer(['is_active' => true, 'points' => 0]),
        ]);
    }

    public function store(StoreCustomerRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $customer = Customer::create($request->validated() + [
            'points' => (int) ($request->validated('points') ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);
        $activityLogger->log('customer', 'created', $customer, ['name' => $customer->name]);

        return redirect()->route('admin.customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(StoreCustomerRequest $request, Customer $customer, ActivityLogger $activityLogger): RedirectResponse
    {
        $customer->update($request->validated() + [
            'points' => (int) ($request->validated('points') ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);
        $activityLogger->log('customer', 'updated', $customer, ['name' => $customer->name]);

        return redirect()->route('admin.customers.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer, ActivityLogger $activityLogger): RedirectResponse
    {
        if ($customer->sales()->exists()) {
            return back()->with('error', 'Pelanggan sudah memiliki transaksi, tidak bisa dihapus.');
        }

        $activityLogger->log('customer', 'deleted', $customer, ['name' => $customer->name]);
        $customer->delete();

        return back()->with('success', 'Pelanggan berhasil dihapus.');
    }
}
