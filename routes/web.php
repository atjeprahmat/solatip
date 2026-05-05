<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OfflineSyncController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StoreSettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WorkShiftController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->homeRouteName());
    }

    return view('landing');
})->name('landing');

Route::redirect('/dashboard', '/');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('suppliers', SupplierController::class)->except('show');
        Route::resource('customers', CustomerController::class)->except('show');
        Route::resource('employees', EmployeeController::class)->except('destroy');
        Route::get('work-shifts/employees/{employee}/schedule', [WorkShiftController::class, 'editEmployeeSchedule'])->name('work-shifts.employee-schedule.edit');
        Route::put('work-shifts/employees/{employee}/schedule', [WorkShiftController::class, 'updateEmployeeSchedule'])->name('work-shifts.employee-schedule.update');
        Route::resource('work-shifts', WorkShiftController::class)->except('show');
        Route::get('inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('reports/sales/export', [ReportController::class, 'exportSales'])->name('reports.sales.export');
        Route::get('reports/products', [ReportController::class, 'products'])->name('reports.products');
        Route::get('reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
        Route::get('settings/store', [StoreSettingController::class, 'edit'])->name('settings.store.edit');
        Route::put('settings/store', [StoreSettingController::class, 'update'])->name('settings.store.update');
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('products/{product}/labels', [ProductController::class, 'labels'])->name('products.labels');
        Route::resource('products', ProductController::class);
    });

    Route::prefix('kasir')->name('cashier.')->middleware('role:admin,kasir')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'cashier'])->name('dashboard');
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/search', [PosController::class, 'search'])->name('pos.search');
        Route::post('/pos/scan', [PosController::class, 'scan'])->name('pos.scan');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
        Route::post('/sync/offline-sales', [OfflineSyncController::class, 'store'])->name('sync.offline-sales');
        Route::get('/pos/success/{sale}', [PosController::class, 'success'])->name('pos.success');
        Route::get('/pos/receipt/{sale}', [PosController::class, 'receipt'])->name('pos.receipt');
    });
});
