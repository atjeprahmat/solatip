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
        Schema::table('sales', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->after('user_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->enum('status', ['draft', 'paid', 'void'])->default('paid')->after('invoice_number');
            $table->text('notes')->nullable()->after('payment_method');

            $table->index(['user_id', 'paid_at']);
            $table->index(['customer_id', 'paid_at']);
            $table->index(['status', 'paid_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropIndex(['user_id', 'paid_at']);
            $table->dropIndex(['customer_id', 'paid_at']);
            $table->dropIndex(['status', 'paid_at']);
            $table->dropColumn(['customer_id', 'status', 'notes']);
        });
    }
};
