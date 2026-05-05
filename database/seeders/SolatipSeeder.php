<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Employee;
use App\Models\Product;
use App\Models\User;
use App\Models\WorkShift;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SolatipSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmployee = Employee::updateOrCreate(
            ['employee_code' => 'EMP-0001'],
            [
                'name' => 'Admin SOLATIP',
                'phone' => '080000000001',
                'email' => 'admin.employee@solatip.test',
                'address' => 'Kantor SOLATIP',
                'position' => 'admin',
                'hired_at' => now()->toDateString(),
                'status' => 'aktif',
                'notes' => 'Akun admin default',
            ]
        );

        $cashierEmployee = Employee::updateOrCreate(
            ['employee_code' => 'EMP-0002'],
            [
                'name' => 'Kasir SOLATIP',
                'phone' => '080000000002',
                'email' => 'kasir.employee@solatip.test',
                'address' => 'Outlet Demo SOLATIP',
                'position' => 'kasir',
                'hired_at' => now()->toDateString(),
                'status' => 'aktif',
                'notes' => 'Akun kasir default',
            ]
        );

        Employee::updateOrCreate(
            ['employee_code' => 'EMP-0003'],
            [
                'name' => 'Staff Gudang Demo',
                'phone' => '080000000003',
                'email' => 'gudang@solatip.test',
                'address' => 'Gudang Demo SOLATIP',
                'position' => 'staff gudang',
                'hired_at' => now()->toDateString(),
                'status' => 'aktif',
                'notes' => 'Pegawai non-kasir tanpa akun login',
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@solatip.test'],
            [
                'employee_id' => $adminEmployee->id,
                'name' => 'Admin SOLATIP',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        $cashier = User::updateOrCreate(
            ['email' => 'kasir@solatip.test'],
            [
                'employee_id' => $cashierEmployee->id,
                'name' => 'Kasir SOLATIP',
                'role' => 'kasir',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        $shiftPagi = WorkShift::updateOrCreate(
            ['name' => 'Shift Pagi', 'start_time' => '08:00:00', 'end_time' => '16:00:00'],
            ['is_cross_day' => false, 'is_active' => true, 'notes' => 'Jam kerja reguler pagi']
        );

        $shiftSiang = WorkShift::updateOrCreate(
            ['name' => 'Shift Siang', 'start_time' => '14:00:00', 'end_time' => '22:00:00'],
            ['is_cross_day' => false, 'is_active' => true, 'notes' => 'Jam kerja siang/sore']
        );

        $shiftMalam = WorkShift::updateOrCreate(
            ['name' => 'Shift Malam', 'start_time' => '22:00:00', 'end_time' => '06:00:00'],
            ['is_cross_day' => true, 'is_active' => true, 'notes' => 'Shift lintas hari']
        );

        foreach ([1, 2, 3, 4, 5] as $day) {
            DB::table('employee_shift_schedules')->updateOrInsert(
                ['employee_id' => $cashierEmployee->id, 'day_of_week' => $day],
                [
                    'work_shift_id' => $shiftPagi->id,
                    'is_day_off' => false,
                    'notes' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        foreach ([6, 7] as $day) {
            DB::table('employee_shift_schedules')->updateOrInsert(
                ['employee_id' => $cashierEmployee->id, 'day_of_week' => $day],
                [
                    'work_shift_id' => null,
                    'is_day_off' => true,
                    'notes' => 'Libur mingguan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        DB::table('store_settings')->updateOrInsert(
            ['id' => 1],
            [
                'store_name' => 'Toko Demo SOLATIP',
                'store_phone' => '081234567890',
                'email' => 'halo@solatip.test',
                'store_address' => 'Jl. Demo POS No. 12, Jakarta',
                'store_logo' => null,
                'receipt_footer' => 'Terima kasih sudah berbelanja',
                'receipt_paper_size' => '80',
                'currency' => 'IDR',
                'timezone' => 'Asia/Jakarta',
                'tax_percent' => 0,
                'receipt_options' => json_encode(['paper_width' => '72mm', 'auto_print' => true]),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('suppliers')->updateOrInsert(
            ['name' => 'Supplier Sembako Nusantara'],
            [
                'phone' => '081111111111',
                'email' => 'sembako@supplier.test',
                'address' => 'Jakarta',
                'contact_person' => 'Budi',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('suppliers')->updateOrInsert(
            ['name' => 'Distributor Minuman Segar'],
            [
                'phone' => '082222222222',
                'email' => 'minuman@supplier.test',
                'address' => 'Tangerang',
                'contact_person' => 'Sari',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('customers')->updateOrInsert(
            ['phone' => '089999999001'],
            [
                'name' => 'Pelanggan Umum',
                'email' => 'pelanggan@solatip.test',
                'address' => 'Jakarta',
                'points' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $supplierSembakoId = DB::table('suppliers')->where('name', 'Supplier Sembako Nusantara')->value('id');
        $supplierMinumanId = DB::table('suppliers')->where('name', 'Distributor Minuman Segar')->value('id');

        $makanan = Category::updateOrCreate(['name' => 'Makanan'], ['is_active' => true]);
        $minuman = Category::updateOrCreate(['name' => 'Minuman'], ['is_active' => true]);
        $harian = Category::updateOrCreate(['name' => 'Kebutuhan Harian'], ['is_active' => true]);

        $products = [
            [$makanan->id, $supplierSembakoId, 'SKU-001', '8991001000011', 'Roti Cokelat', 40, 5, 3500, 5000],
            [$makanan->id, $supplierSembakoId, 'SKU-002', '8991001000028', 'Mie Instan Goreng', 70, 10, 2500, 3500],
            [$minuman->id, $supplierMinumanId, 'SKU-003', '8991001000035', 'Air Mineral 600ml', 90, 15, 2200, 3500],
            [$minuman->id, $supplierMinumanId, 'SKU-004', '8991001000042', 'Teh Botol', 55, 10, 4000, 6000],
            [$harian->id, $supplierSembakoId, 'SKU-005', '8991001000059', 'Tisu Wajah', 25, 5, 8000, 12000],
        ];

        foreach ($products as [$categoryId, $supplierId, $code, $barcode, $name, $stock, $minimumStock, $purchasePrice, $sellingPrice]) {
            $product = Product::updateOrCreate(
                ['barcode' => $barcode],
                [
                    'category_id' => $categoryId,
                    'supplier_id' => $supplierId,
                    'code' => $code,
                    'name' => $name,
                    'unit' => 'pcs',
                    'stock' => $stock,
                    'min_stock' => $minimumStock,
                    'purchase_price' => $purchasePrice,
                    'selling_price' => $sellingPrice,
                    'is_active' => true,
                ]
            );

            DB::table('stock_movements')->updateOrInsert(
                ['reference_number' => 'INIT-'.$barcode],
                [
                    'product_id' => $product->id,
                    'user_id' => User::where('email', 'admin@solatip.test')->value('id'),
                    'sale_id' => null,
                    'sale_item_id' => null,
                    'type' => 'in',
                    'source' => 'seed',
                    'quantity_change' => $stock,
                    'quantity_before' => 0,
                    'quantity_after' => $stock,
                    'notes' => 'Stok awal dari seeder',
                    'moved_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        DB::table('offline_sync_logs')->updateOrInsert(
            ['client_reference' => '11111111-1111-4111-8111-111111111111'],
            [
                'user_id' => User::where('email', 'kasir@solatip.test')->value('id'),
                'device_id' => 'DEVICE-DEMO-001',
                'entity_type' => 'sale',
                'entity_id' => null,
                'direction' => 'push',
                'status' => 'synced',
                'payload' => json_encode(['message' => 'Demo sinkronisasi offline berhasil']),
                'error_message' => null,
                'synced_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        if (DB::table('activity_logs')->count() === 0) {
            DB::table('activity_logs')->insert([
                'user_id' => User::where('email', 'admin@solatip.test')->value('id'),
                'action' => 'seeded',
                'module' => 'database',
                'subject_type' => null,
                'subject_id' => null,
                'properties' => json_encode(['description' => 'Data dummy SOLATIP dibuat']),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
