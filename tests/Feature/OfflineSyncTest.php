<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Employee;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class OfflineSyncTest extends TestCase
{
    use DatabaseTransactions;

    public function test_offline_sync_is_idempotent_by_client_reference(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $employee = Employee::create([
            'employee_code' => 'EMP-SYNC-001',
            'name' => $cashier->name,
            'position' => 'kasir',
            'status' => Employee::STATUS_AKTIF,
        ]);
        $cashier->update(['employee_id' => $employee->id]);
        $category = Category::create(['name' => 'Offline Sync', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'code' => 'OFF-001',
            'barcode' => '899888000001',
            'name' => 'Produk Offline',
            'unit' => 'pcs',
            'stock' => 5,
            'min_stock' => 1,
            'purchase_price' => 1000,
            'selling_price' => 4000,
            'is_active' => true,
        ]);

        $payload = [
            'client_reference' => '11111111-2222-4333-8444-555555555555',
            'device_id' => 'DEVICE-TEST',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'discount' => 0],
            ],
            'discount' => 0,
            'paid_amount' => 10000,
            'payment_method' => 'tunai',
        ];

        $this->actingAs($cashier)->postJson(route('cashier.sync.offline-sales'), $payload)->assertOk();
        $this->actingAs($cashier)->postJson(route('cashier.sync.offline-sales'), $payload)->assertOk();

        $this->assertSame(1, \App\Models\Sale::where('client_reference', $payload['client_reference'])->count());
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseHas('offline_sync_logs', [
            'client_reference' => $payload['client_reference'],
            'status' => 'synced',
            'device_id' => 'DEVICE-TEST',
        ]);
    }
}
