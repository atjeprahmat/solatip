<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_create_employee_without_login(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->createEmployeeFor($admin, 'EMP-MGMT-001', 'admin');

        $response = $this->actingAs($admin)->post(route('admin.employees.store'), [
            'employee_code' => 'EMP-TST-001',
            'name' => 'Staff Test',
            'phone' => '081234567890',
            'email' => 'staff-test@solatip.test',
            'position' => 'staff',
            'status' => 'aktif',
            'hired_at' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('admin.employees.index'));

        $this->assertDatabaseHas('employees', [
            'employee_code' => 'EMP-TST-001',
            'name' => 'Staff Test',
        ]);
    }

    public function test_admin_can_create_cashier_employee_with_login(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->createEmployeeFor($admin, 'EMP-MGMT-002', 'admin');

        $response = $this->actingAs($admin)->post(route('admin.employees.store'), [
            'employee_code' => 'EMP-TST-002',
            'name' => 'Kasir Test',
            'phone' => '081234567891',
            'email' => 'pegawai-kasir-test@solatip.test',
            'position' => 'kasir',
            'status' => 'aktif',
            'has_login' => '1',
            'login_email' => 'login-kasir-test@solatip.test',
            'login_is_active' => '1',
            'login_password' => 'password',
            'login_password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('admin.employees.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'login-kasir-test@solatip.test',
            'role' => User::ROLE_KASIR,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('employees', [
            'employee_code' => 'EMP-TST-002',
            'name' => 'Kasir Test',
            'position' => 'kasir',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'module' => 'cashier_account',
            'action' => 'created',
        ]);
    }

    public function test_cashier_position_requires_login_account(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->createEmployeeFor($admin, 'EMP-MGMT-003', 'admin');

        $response = $this->actingAs($admin)->post(route('admin.employees.store'), [
            'employee_code' => 'EMP-TST-003',
            'name' => 'Kasir Tanpa Login',
            'position' => 'kasir',
            'status' => 'aktif',
        ]);

        $response->assertSessionHasErrors('has_login');
    }

    public function test_employee_inactive_blocks_linked_user_login(): void
    {
        $cashier = User::factory()->create([
            'email' => 'inactive-employee-login@solatip.test',
            'role' => User::ROLE_KASIR,
            'password' => 'password',
        ]);

        $employee = Employee::create([
            'employee_code' => 'EMP-TST-004',
            'name' => 'Kasir Nonaktif',
            'position' => 'kasir',
            'status' => 'nonaktif',
        ]);
        $cashier->update(['employee_id' => $employee->id]);

        $response = $this->post('/login', [
            'email' => $cashier->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_employee_and_cashier_account_changes_are_logged(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->createEmployeeFor($admin, 'EMP-MGMT-004', 'admin');
        $cashier = User::factory()->create([
            'email' => 'cashier-log-test@solatip.test',
            'role' => User::ROLE_KASIR,
            'is_active' => false,
            'password' => 'password',
        ]);
        $employee = Employee::create([
            'employee_code' => 'EMP-TST-005',
            'name' => 'Kasir Log Test',
            'position' => 'kasir',
            'status' => Employee::STATUS_AKTIF,
        ]);
        $cashier->update(['employee_id' => $employee->id]);

        $this->actingAs($admin)->put(route('admin.employees.update', $employee), [
            'employee_code' => $employee->employee_code,
            'name' => 'Kasir Log Test Update',
            'position' => 'kasir',
            'status' => Employee::STATUS_AKTIF,
            'has_login' => '1',
            'login_email' => 'cashier-log-test-updated@solatip.test',
            'login_is_active' => '1',
            'login_password' => 'password-baru',
            'login_password_confirmation' => 'password-baru',
        ])->assertRedirect(route('admin.employees.index'));

        $this->assertDatabaseHas('activity_logs', ['module' => 'employee', 'action' => 'updated']);
        $this->assertDatabaseHas('activity_logs', ['module' => 'cashier_account', 'action' => 'password_reset']);
        $this->assertDatabaseHas('activity_logs', ['module' => 'cashier_account', 'action' => 'activated']);

        $this->actingAs($admin)->put(route('admin.employees.update', $employee->fresh()), [
            'employee_code' => $employee->employee_code,
            'name' => 'Kasir Log Test Update',
            'position' => 'kasir',
            'status' => Employee::STATUS_NONAKTIF,
            'has_login' => '1',
            'login_email' => 'cashier-log-test-updated@solatip.test',
            'login_is_active' => '0',
        ])->assertRedirect(route('admin.employees.index'));

        $this->assertDatabaseHas('activity_logs', ['module' => 'employee', 'action' => 'deactivated']);
        $this->assertDatabaseHas('activity_logs', ['module' => 'cashier_account', 'action' => 'deactivated']);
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
