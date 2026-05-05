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
        Schema::create('offline_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->string('device_id')->nullable();
            $table->uuid('client_reference')->unique();
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->enum('direction', ['push', 'pull'])->default('push');
            $table->enum('status', ['pending', 'synced', 'failed', 'conflict'])->default('pending');
            $table->json('payload')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['device_id', 'status']);
            $table->index(['entity_type', 'entity_id']);
            $table->index('synced_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offline_sync_logs');
    }
};
