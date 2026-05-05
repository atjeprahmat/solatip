<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->unsignedBigInteger('discount')->default(0)->after('unit_price');
        });

        DB::statement("ALTER TABLE sales MODIFY payment_method ENUM('tunai','transfer','qris','lainnya') NOT NULL DEFAULT 'tunai'");
        DB::statement("ALTER TABLE payments MODIFY method ENUM('tunai','transfer','qris','lainnya') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE payments MODIFY method ENUM('tunai','qris','debit','transfer') NOT NULL");
        DB::statement("ALTER TABLE sales MODIFY payment_method ENUM('tunai','qris','debit') NOT NULL DEFAULT 'tunai'");

        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn('discount');
        });
    }
};
