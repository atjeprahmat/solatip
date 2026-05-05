<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function sales(Request $request): View
    {
        [$startDate, $endDate] = $this->dateRange($request);

        $salesQuery = $this->filteredSales($request, $startDate, $endDate);
        $saleIdsQuery = (clone $salesQuery)->select('id');

        $summary = [
            'total_revenue' => (clone $salesQuery)->sum('grand_total'),
            'total_transactions' => (clone $salesQuery)->count(),
            'total_items' => SaleItem::whereIn('sale_id', $saleIdsQuery)->sum('quantity'),
            'gross_profit' => SaleItem::whereIn('sale_id', (clone $saleIdsQuery))
                ->selectRaw('COALESCE(SUM((unit_price - purchase_price) * quantity - discount), 0) as gross_profit')
                ->value('gross_profit') ?? 0,
        ];

        $sales = (clone $salesQuery)
            ->with('cashier:id,name')
            ->latest('paid_at')
            ->get();

        $dailyRows = (clone $salesQuery)
            ->selectRaw('DATE(paid_at) as report_date, COUNT(*) as transactions, COALESCE(SUM(grand_total), 0) as revenue')
            ->groupBy('report_date')
            ->orderBy('report_date')
            ->get();

        return view('reports.sales', [
            'sales' => $sales,
            'dailyRows' => $dailyRows,
            'summary' => $summary,
            'cashiers' => User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_KASIR])->orderBy('name')->get(['id', 'name']),
            'filters' => $request->query(),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function products(Request $request): View
    {
        [$startDate, $endDate] = $this->dateRange($request);
        $salesQuery = $this->filteredSales($request, $startDate, $endDate);

        $rows = SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->whereIn('sale_items.sale_id', (clone $salesQuery)->select('id'))
            ->selectRaw('sale_items.product_id, sale_items.product_name, sale_items.barcode')
            ->selectRaw('SUM(sale_items.quantity) as total_quantity')
            ->selectRaw('SUM(sale_items.line_total) as total_revenue')
            ->selectRaw('SUM((sale_items.unit_price - sale_items.purchase_price) * sale_items.quantity - sale_items.discount) as gross_profit')
            ->groupBy('sale_items.product_id', 'sale_items.product_name', 'sale_items.barcode')
            ->orderByDesc('total_quantity')
            ->get();

        return view('reports.products', [
            'rows' => $rows,
            'cashiers' => User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_KASIR])->orderBy('name')->get(['id', 'name']),
            'filters' => $request->query(),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function stock(Request $request): View
    {
        $products = Product::query()
            ->with(['category:id,name', 'supplier:id,name'])
            ->when($request->search, fn ($query, $search) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            }))
            ->when($request->status === 'low', fn ($query) => $query->whereColumn('stock', '<=', 'min_stock'))
            ->orderBy('name')
            ->get();

        return view('reports.stock', [
            'products' => $products,
            'filters' => $request->query(),
            'totalStockValue' => Product::selectRaw('COALESCE(SUM(stock * purchase_price), 0) as value')->value('value') ?? 0,
            'lowStockCount' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
        ]);
    }

    public function exportSales(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->dateRange($request);
        $sales = $this->filteredSales($request, $startDate, $endDate)
            ->with('cashier:id,name')
            ->latest('paid_at')
            ->get();

        return $this->csv('laporan-penjualan.csv', [
            ['Invoice', 'Tanggal', 'Kasir', 'Metode', 'Subtotal', 'Diskon', 'Total', 'Bayar', 'Kembalian'],
            ...$sales->map(fn (Sale $sale) => [
                $sale->invoice_number,
                $sale->paid_at->format('Y-m-d H:i:s'),
                $sale->cashier?->name,
                $sale->payment_method,
                $sale->subtotal,
                $sale->discount,
                $sale->grand_total,
                $sale->paid_amount,
                $sale->change_amount,
            ])->all(),
        ]);
    }

    private function filteredSales(Request $request, Carbon $startDate, Carbon $endDate): Builder
    {
        return Sale::query()
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->when($request->cashier_id, fn ($query, $cashierId) => $query->where('user_id', $cashierId))
            ->when($request->payment_method, fn ($query, $method) => $query->where('payment_method', $method));
    }

    private function dateRange(Request $request): array
    {
        $period = $request->query('period', 'daily');
        $date = Carbon::parse($request->query('date', now()->toDateString()));

        return match ($period) {
            'weekly' => [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()],
            'monthly' => [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()],
            'custom' => [
                Carbon::parse($request->query('start_date', now()->toDateString()))->startOfDay(),
                Carbon::parse($request->query('end_date', now()->toDateString()))->endOfDay(),
            ],
            default => [$date->copy()->startOfDay(), $date->copy()->endOfDay()],
        };
    }

    private function csv(string $filename, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
