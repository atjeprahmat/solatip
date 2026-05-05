<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('sku', 'code');
            $table->renameColumn('minimum_stock', 'min_stock');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('unit', 30)->default('pcs')->after('barcode');
            $table->string('image')->nullable()->after('selling_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['unit', 'image']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('code', 'sku');
            $table->renameColumn('min_stock', 'minimum_stock');
        });
    }
};
