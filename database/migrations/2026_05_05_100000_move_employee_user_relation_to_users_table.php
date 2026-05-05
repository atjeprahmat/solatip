<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'employee_id')) {
                $table->foreignId('employee_id')
                    ->nullable()
                    ->after('id')
                    ->unique()
                    ->constrained('employees')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();
            }
        });

        if (Schema::hasColumn('employees', 'user_id')) {
            DB::table('employees')
                ->whereNotNull('user_id')
                ->orderBy('id')
                ->each(function ($employee) {
                    DB::table('users')
                        ->where('id', $employee->user_id)
                        ->update(['employee_id' => $employee->id]);
                });

            Schema::table('employees', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (! Schema::hasColumn('employees', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->unique()
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });

        if (Schema::hasColumn('users', 'employee_id')) {
            DB::table('users')
                ->whereNotNull('employee_id')
                ->orderBy('id')
                ->each(function ($user) {
                    DB::table('employees')
                        ->where('id', $user->employee_id)
                        ->update(['user_id' => $user->id]);
                });

            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['employee_id']);
                $table->dropColumn('employee_id');
            });
        }
    }
};
