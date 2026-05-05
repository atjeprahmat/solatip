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
        Schema::table('store_settings', function (Blueprint $table) {
            $table->renameColumn('address', 'store_address');
            $table->renameColumn('phone', 'store_phone');
        });

        Schema::table('store_settings', function (Blueprint $table) {
            $table->string('store_logo')->nullable()->after('store_phone');
            $table->enum('receipt_paper_size', ['58', '80'])->default('80')->after('receipt_footer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->dropColumn(['store_logo', 'receipt_paper_size']);
        });

        Schema::table('store_settings', function (Blueprint $table) {
            $table->renameColumn('store_address', 'address');
            $table->renameColumn('store_phone', 'phone');
        });
    }
};
