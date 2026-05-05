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
            $table->foreignId('supplier_id')
                ->nullable()
                ->after('category_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->index(['category_id', 'is_active']);
            $table->index(['supplier_id', 'is_active']);
            $table->index(['name', 'is_active']);
            $table->index('stock');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropIndex(['category_id', 'is_active']);
            $table->dropIndex(['supplier_id', 'is_active']);
            $table->dropIndex(['name', 'is_active']);
            $table->dropIndex(['stock']);
            $table->dropColumn('supplier_id');
        });
    }
};
