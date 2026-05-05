<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use App\Models\WorkShift;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class WorkShiftManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_create_work_shift(): void
    {
        $admin = $this->adminUser();

        $response = $this->actingAs($admin)->post(route('admin.work-shifts.store'), [
            'name' => 'Shift Test',
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.work-shifts.index'));

        $this->assertDatabaseHas('work_shifts', [
            'name' => 'Shift Test',
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'module' => 'work_shift',
            'action' => 'created',
        ]);
    }

    public function test_admin_can_set_employee_weekly_shift_schedule(): void
    {
        $admin = $this->adminUser();
        $employee = Employee::create([
            'employee_code' => 'EMP-SHIFT-002',
            'name' => 'Pegawai Shift',
            'position' => 'kasir',
            'status' => Employee::STATUS_AKTIF,
        ]);
        $shift = WorkShift::create([
            'name' => 'Shift Pagi Test',
            'start_time' => '08:00',
            'end_time' => '16:00',
            'is_active' => true,
        ]);

        $payload = ['schedules' => []];
        foreach (range(1, 7) as $day) {
            $payload['schedules'][$day] = [
                'day_of_week' => $day,
                'work_shift_id' => $day <= 5 ? $shift->id : null,
                'is_day_off' => $day <= 5 ? '0' : '1',
                'notes' => $day <= 5 ? null : 'Libur',
            ];
        }

        $response = $this->actingAs($admin)->put(route('admin.work-shifts.employee-schedule.update', $employee), $payload);

        $response->assertRedirect(route('admin.work-shifts.index'));

        $this->assertDatabaseHas('employee_shift_schedules', [
            'employee_id' => $employee->id,
            'day_of_week' => 1,
            'work_shift_id' => $shift->id,
            'is_day_off' => false,
        ]);

        $this->assertDatabaseHas('employee_shift_schedules', [
            'employee_id' => $employee->id,
            'day_of_week' => 7,
            'work_shift_id' => null,
            'is_day_off' => true,
        ]);
    }

    private function adminUser(): User
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $employee = Employee::create([
            'employee_code' => 'EMP-SHIFT-001',
            'name' => $admin->name,
            'position' => 'admin',
            'status' => Employee::STATUS_AKTIF,
        ]);
        $admin->update(['employee_id' => $employee->id]);

        return $admin;
    }
}
