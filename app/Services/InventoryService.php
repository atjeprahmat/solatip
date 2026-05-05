<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function move(User $user, int $productId, string $type, int $quantity, ?string $referenceNumber = null, ?string $notes = null): StockMovement
    {
        return DB::transaction(function () use ($user, $productId, $type, $quantity, $referenceNumber, $notes) {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);
            $quantityBefore = $product->stock;

            $quantityChange = match ($type) {
                'in' => $quantity,
                'out' => -$quantity,
                'adjustment' => $quantity - $quantityBefore,
                default => throw ValidationException::withMessages(['type' => 'Jenis mutasi tidak valid.']),
            };

            $quantityAfter = $quantityBefore + $quantityChange;

            if ($quantityAfter < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak cukup. Stok saat ini {$quantityBefore}.",
                ]);
            }

            $product->update(['stock' => $quantityAfter]);

            return StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'type' => $type,
                'source' => $type === 'in' ? 'purchase' : 'manual',
                'quantity_change' => $quantityChange,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'reference_number' => $referenceNumber,
                'notes' => $notes,
                'moved_at' => now(),
            ]);
        });
    }
}
