<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Employee;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PosCheckoutTest extends TestCase
{
    use DatabaseTransactions;

    public function test_cashier_can_checkout_and_stock_is_recorded(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $employee = Employee::create([
            'employee_code' => 'EMP-POS-001',
            'name' => $cashier->name,
            'position' => 'kasir',
            'status' => Employee::STATUS_AKTIF,
        ]);
        $cashier->update(['employee_id' => $employee->id]);
        $category = Category::create(['name' => 'Test POS', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'code' => 'TEST-POS-001',
            'barcode' => '899999000001',
            'name' => 'Produk Test POS',
            'unit' => 'pcs',
            'stock' => 10,
            'min_stock' => 2,
            'purchase_price' => 1000,
            'selling_price' => 5000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($cashier)->post(route('cashier.pos.checkout'), [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'discount' => 1000],
            ],
            'discount' => 500,
            'paid_amount' => 10000,
            'payment_method' => 'tunai',
        ]);

        $response->assertRedirect();
        $this->assertSame(8, $product->fresh()->stock);

        $this->assertDatabaseHas('sales', [
            'user_id' => $cashier->id,
            'subtotal' => 9000,
            'discount' => 500,
            'grand_total' => 8500,
            'paid_amount' => 10000,
            'change_amount' => 1500,
        ]);

        $this->assertDatabaseHas('sale_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 5000,
            'discount' => 1000,
            'line_total' => 9000,
        ]);

        $saleId = DB::table('sales')->where('user_id', $cashier->id)->value('id');

        $this->assertDatabaseHas('payments', [
            'sale_id' => $saleId,
            'method' => 'tunai',
            'amount' => 10000,
            'status' => 'paid',
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'sale_id' => $saleId,
            'product_id' => $product->id,
            'type' => 'sale',
            'source' => 'sale',
            'quantity_change' => -2,
            'quantity_before' => 10,
            'quantity_after' => 8,
        ]);
    }

    public function test_checkout_rejects_quantity_above_stock(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);
        $employee = Employee::create([
            'employee_code' => 'EMP-POS-002',
            'name' => $cashier->name,
            'position' => 'kasir',
            'status' => Employee::STATUS_AKTIF,
        ]);
        $cashier->update(['employee_id' => $employee->id]);
        $category = Category::create(['name' => 'Test Stok', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'code' => 'TEST-STOCK-001',
            'barcode' => '899999000002',
            'name' => 'Produk Stok Tipis',
            'unit' => 'pcs',
            'stock' => 1,
            'min_stock' => 1,
            'purchase_price' => 1000,
            'selling_price' => 5000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($cashier)->post(route('cashier.pos.checkout'), [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'discount' => 0],
            ],
            'discount' => 0,
            'paid_amount' => 10000,
            'payment_method' => 'qris',
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertSame(1, $product->fresh()->stock);
    }
}
