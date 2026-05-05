<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    /**
     * @param array<int, array{product_id:int, quantity:int, discount?:int}> $items
     */
    public function checkout(User $cashier, array $items, int $paidAmount, int $discount, string $paymentMethod, ?string $clientReference = null): Sale
    {
        return DB::transaction(function () use ($cashier, $items, $paidAmount, $discount, $paymentMethod, $clientReference) {
            if ($clientReference) {
                $existingSale = Sale::where('client_reference', $clientReference)->first();

                if ($existingSale) {
                    return $existingSale->load(['items', 'cashier']);
                }
            }

            $items = collect($items)
                ->groupBy('product_id')
                ->map(fn ($rows, $productId) => [
                    'product_id' => (int) $productId,
                    'quantity' => (int) $rows->sum('quantity'),
                    'discount' => (int) $rows->sum(fn ($row) => (int) ($row['discount'] ?? 0)),
                ])
                ->values()
                ->all();

            $products = Product::query()
                ->whereIn('id', collect($items)->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $lines = [];

            foreach ($items as $item) {
                $product = $products->get((int) $item['product_id']);
                $quantity = (int) $item['quantity'];
                $itemDiscount = (int) ($item['discount'] ?? 0);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages(['items' => 'Produk tidak aktif atau tidak ditemukan.']);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak cukup. Tersedia {$product->stock}.",
                    ]);
                }

                $lineSubtotal = $product->selling_price * $quantity;
                $itemDiscount = min($itemDiscount, $lineSubtotal);
                $lineTotal = $lineSubtotal - $itemDiscount;
                $subtotal += $lineTotal;
                $lines[] = compact('product', 'quantity', 'itemDiscount', 'lineTotal');
            }

            $discount = min($discount, $subtotal);
            $grandTotal = max(0, $subtotal - $discount);

            if ($paidAmount < $grandTotal) {
                throw ValidationException::withMessages(['paid_amount' => 'Nominal bayar kurang dari total transaksi.']);
            }

            $sale = Sale::create([
                'user_id' => $cashier->id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'client_reference' => $clientReference,
                'status' => 'paid',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => 0,
                'grand_total' => $grandTotal,
                'paid_amount' => $paidAmount,
                'change_amount' => $paidAmount - $grandTotal,
                'payment_method' => $paymentMethod,
                'paid_at' => now(),
            ]);

            DB::table('payments')->insert([
                'sale_id' => $sale->id,
                'method' => $paymentMethod,
                'amount' => $paidAmount,
                'status' => 'paid',
                'paid_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];
                $quantity = $line['quantity'];
                $quantityBefore = $product->stock;
                $quantityAfter = $quantityBefore - $quantity;

                $saleItem = $sale->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'barcode' => $product->barcode,
                    'quantity' => $quantity,
                    'purchase_price' => $product->purchase_price,
                    'unit_price' => $product->selling_price,
                    'discount' => $line['itemDiscount'],
                    'line_total' => $line['lineTotal'],
                ]);

                $product->decrement('stock', $quantity);

                DB::table('stock_movements')->insert([
                    'product_id' => $product->id,
                    'user_id' => $cashier->id,
                    'sale_id' => $sale->id,
                    'sale_item_id' => $saleItem->id,
                    'type' => 'sale',
                    'source' => 'sale',
                    'quantity_change' => -$quantity,
                    'quantity_before' => $quantityBefore,
                    'quantity_after' => $quantityAfter,
                    'reference_number' => $sale->invoice_number,
                    'notes' => 'Penjualan POS',
                    'moved_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            app(ActivityLogger::class)->log('transaction', 'checkout', $sale, [
                'invoice_number' => $sale->invoice_number,
                'grand_total' => $sale->grand_total,
                'payment_method' => $sale->payment_method,
                'item_count' => $sale->items()->count(),
            ]);

            return $sale->load(['items', 'cashier']);
        });
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $invoiceNumber = 'SLT-'.now()->format('Ymd-His').'-'.str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT);
        } while (Sale::where('invoice_number', $invoiceNumber)->exists());

        return $invoiceNumber;
    }
}
