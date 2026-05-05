<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Services\ActivityLogger;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OfflineSyncController extends Controller
{
    public function store(Request $request, SaleService $saleService, ActivityLogger $activityLogger): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'client_reference' => ['required', 'uuid'],
            'device_id' => ['nullable', 'string', 'max:120'],
            'created_at_client' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.discount' => ['nullable', 'integer', 'min:0'],
            'discount' => ['nullable', 'integer', 'min:0'],
            'paid_amount' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:tunai,transfer,qris,lainnya'],
        ]);

        if ($validator->fails()) {
            $this->logSync($request, 'failed', $validator->errors()->first());

            throw new ValidationException($validator);
        }

        $payload = $validator->validated();

        $existingSale = Sale::where('client_reference', $payload['client_reference'])->first();

        if ($existingSale) {
            $this->logSync($request, 'synced', null, $existingSale->id);
            $activityLogger->log('offline_sync', 'synced_duplicate', $existingSale, [
                'client_reference' => $payload['client_reference'],
                'device_id' => $request->input('device_id'),
            ]);

            return response()->json([
                'status' => 'synced',
                'message' => 'Transaksi sudah pernah tersinkron.',
                'sale_id' => $existingSale->id,
                'invoice_number' => $existingSale->invoice_number,
            ]);
        }

        try {
            $sale = $saleService->checkout(
                $request->user(),
                $payload['items'],
                (int) $payload['paid_amount'],
                (int) ($payload['discount'] ?? 0),
                $payload['payment_method'],
                $payload['client_reference']
            );

            $this->logSync($request, 'synced', null, $sale->id);
            $activityLogger->log('offline_sync', 'synced', $sale, [
                'client_reference' => $payload['client_reference'],
                'device_id' => $request->input('device_id'),
                'invoice_number' => $sale->invoice_number,
            ]);

            return response()->json([
                'status' => 'synced',
                'message' => 'Transaksi offline berhasil disinkronkan.',
                'sale_id' => $sale->id,
                'invoice_number' => $sale->invoice_number,
            ]);
        } catch (ValidationException $exception) {
            $this->logSync($request, 'failed', $exception->errors()['items'][0] ?? $exception->getMessage());
            $activityLogger->log('offline_sync', 'failed', null, [
                'client_reference' => $payload['client_reference'],
                'device_id' => $request->input('device_id'),
                'error' => $exception->errors()['items'][0] ?? $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    private function logSync(Request $request, string $status, ?string $errorMessage = null, ?int $saleId = null): void
    {
        DB::table('offline_sync_logs')->updateOrInsert(
            ['client_reference' => $request->input('client_reference')],
            [
                'user_id' => $request->user()?->id,
                'device_id' => $request->input('device_id'),
                'entity_type' => 'sale',
                'entity_id' => $saleId,
                'direction' => 'push',
                'status' => $status,
                'payload' => json_encode($request->all()),
                'error_message' => $errorMessage,
                'synced_at' => $status === 'synced' ? now() : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
