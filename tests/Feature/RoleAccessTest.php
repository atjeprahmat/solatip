<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-role-test@solatip.test',
            'role' => User::ROLE_ADMIN,
            'password' => 'password',
        ]);
        $this->createEmployeeFor($admin, 'EMP-ROLE-001', 'admin');

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_kasir_login_redirects_to_cashier_dashboard(): void
    {
        $kasir = User::factory()->create([
            'email' => 'kasir-role-test@solatip.test',
            'role' => User::ROLE_KASIR,
            'password' => 'password',
        ]);
        $this->createEmployeeFor($kasir, 'EMP-ROLE-002', 'kasir');

        $response = $this->post('/login', [
            'email' => $kasir->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('cashier.dashboard'));
    }

    public function test_kasir_cannot_access_admin_products(): void
    {
        $kasir = User::factory()->create(['role' => User::ROLE_KASIR]);
        $this->createEmployeeFor($kasir, 'EMP-ROLE-003', 'kasir');

        $response = $this->actingAs($kasir)->get(route('admin.products.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_access_admin_and_cashier_panels(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->createEmployeeFor($admin, 'EMP-ROLE-004', 'admin');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('cashier.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('cashier.pos.index'))->assertOk();
    }

    private function createEmployeeFor(User $user, string $code, string $position): Employee
    {
        $employee = Employee::create([
            'employee_code' => $code,
            'name' => $user->name,
            'position' => $position,
            'status' => Employee::STATUS_AKTIF,
        ]);
        $user->update(['employee_id' => $employee->id]);

        return $employee;
    }
}
