<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $startOfToday = now()->startOfDay();
        $endOfToday = now()->endOfDay();
        $startChartDate = now()->subDays(6)->startOfDay();

        $todaySalesQuery = Sale::query()
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$startOfToday, $endOfToday]);

        $dailySales = Sale::query()
            ->selectRaw('DATE(paid_at) as sale_date, COUNT(*) as transaction_count, COALESCE(SUM(grand_total), 0) as omzet')
            ->where('status', 'paid')
            ->where('paid_at', '>=', $startChartDate)
            ->groupBy('sale_date')
            ->orderBy('sale_date')
            ->get()
            ->keyBy('sale_date');

        $chart = collect(range(0, 6))->map(function (int $day) use ($startChartDate, $dailySales) {
            $date = $startChartDate->copy()->addDays($day);
            $key = $date->toDateString();
            $row = $dailySales->get($key);

            return [
                'label' => $date->format('d/m'),
                'omzet' => (int) ($row->omzet ?? 0),
                'transactions' => (int) ($row->transaction_count ?? 0),
            ];
        });

        return view('dashboards.admin', [
            'totalEmployees' => Employee::count(),
            'totalProducts' => Product::count(),
            'totalCashiers' => User::query()
                ->where('role', User::ROLE_KASIR)
                ->where('is_active', true)
                ->whereHas('employee', fn ($query) => $query->where('status', Employee::STATUS_AKTIF))
                ->count(),
            'inactiveEmployees' => Employee::where('status', Employee::STATUS_NONAKTIF)->count(),
            'activeCashiersToday' => Sale::query()
                ->where('status', 'paid')
                ->whereBetween('paid_at', [$startOfToday, $endOfToday])
                ->whereHas('cashier', fn ($query) => $query
                    ->where('role', User::ROLE_KASIR)
                    ->where('is_active', true)
                    ->whereHas('employee', fn ($employee) => $employee->where('status', Employee::STATUS_AKTIF)))
                ->distinct('user_id')
                ->count('user_id'),
            'todayTransactions' => (clone $todaySalesQuery)->count(),
            'todayRevenue' => (clone $todaySalesQuery)->sum('grand_total'),
            'lowStockProducts' => Product::query()
                ->select(['id', 'name', 'code', 'stock', 'min_stock'])
                ->whereColumn('stock', '<=', 'min_stock')
                ->orderBy('stock')
                ->limit(8)
                ->get(),
            'salesChart' => $chart,
            'maxChartRevenue' => max(1, $chart->max('omzet')),
        ]);
    }

    public function cashier(Request $request): View
    {
        $startOfToday = now()->startOfDay();
        $endOfToday = now()->endOfDay();

        $todaySalesQuery = Sale::query()
            ->where('status', 'paid')
            ->where('user_id', $request->user()->id)
            ->whereBetween('paid_at', [$startOfToday, $endOfToday]);

        return view('dashboards.cashier', [
            'todayTransactions' => (clone $todaySalesQuery)->count(),
            'todayRevenue' => (clone $todaySalesQuery)->sum('grand_total'),
            'recentSales' => Sale::query()
                ->select(['id', 'invoice_number', 'grand_total', 'payment_method', 'paid_at'])
                ->where('user_id', $request->user()->id)
                ->where('status', 'paid')
                ->latest('paid_at')
                ->limit(8)
                ->get(),
        ]);
    }
}
