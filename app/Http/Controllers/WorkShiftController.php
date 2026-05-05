<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkShiftRequest;
use App\Http\Requests\UpdateEmployeeShiftScheduleRequest;
use App\Models\Employee;
use App\Models\EmployeeShiftSchedule;
use App\Models\WorkShift;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorkShiftController extends Controller
{
    public function index(): View
    {
        return view('work-shifts.index', [
            'workShifts' => WorkShift::query()->latest()->get(),
            'employees' => Employee::query()
                ->with(['user', 'shiftSchedules.workShift'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('work-shifts.create', [
            'workShift' => new WorkShift([
                'start_time' => '08:00',
                'end_time' => '16:00',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(StoreWorkShiftRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $workShift = WorkShift::create($request->validated() + [
            'is_cross_day' => $request->boolean('is_cross_day'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $activityLogger->log('work_shift', 'created', $workShift, [
            'name' => $workShift->name,
            'time' => $workShift->timeRange(),
        ]);

        return redirect()->route('admin.work-shifts.index')->with('success', 'Shift kerja berhasil ditambahkan.');
    }

    public function edit(WorkShift $workShift): View
    {
        return view('work-shifts.edit', compact('workShift'));
    }

    public function update(StoreWorkShiftRequest $request, WorkShift $workShift, ActivityLogger $activityLogger): RedirectResponse
    {
        $workShift->update($request->validated() + [
            'is_cross_day' => $request->boolean('is_cross_day'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $activityLogger->log('work_shift', 'updated', $workShift, [
            'name' => $workShift->name,
            'time' => $workShift->timeRange(),
            'is_active' => $workShift->is_active,
        ]);

        return redirect()->route('admin.work-shifts.index')->with('success', 'Shift kerja berhasil diperbarui.');
    }

    public function destroy(WorkShift $workShift, ActivityLogger $activityLogger): RedirectResponse
    {
        if ($workShift->schedules()->exists()) {
            $workShift->update(['is_active' => false]);
            $activityLogger->log('work_shift', 'deactivated', $workShift, ['name' => $workShift->name]);

            return back()->with('success', 'Shift masih dipakai jadwal pegawai, jadi dinonaktifkan.');
        }

        $activityLogger->log('work_shift', 'deleted', $workShift, ['name' => $workShift->name]);
        $workShift->delete();

        return back()->with('success', 'Shift kerja berhasil dihapus.');
    }

    public function editEmployeeSchedule(Employee $employee): View
    {
        $employee->load(['user', 'shiftSchedules.workShift']);

        return view('work-shifts.employee-schedule', [
            'employee' => $employee,
            'workShifts' => WorkShift::query()->where('is_active', true)->orderBy('start_time')->get(),
            'days' => EmployeeShiftSchedule::DAYS,
            'currentSchedules' => $employee->shiftSchedules->keyBy('day_of_week'),
        ]);
    }

    public function updateEmployeeSchedule(
        UpdateEmployeeShiftScheduleRequest $request,
        Employee $employee,
        ActivityLogger $activityLogger
    ): RedirectResponse {
        foreach ($request->validated('schedules') as $schedule) {
            $isDayOff = (bool) ($schedule['is_day_off'] ?? false);

            EmployeeShiftSchedule::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'day_of_week' => (int) $schedule['day_of_week'],
                ],
                [
                    'work_shift_id' => $isDayOff ? null : $schedule['work_shift_id'],
                    'is_day_off' => $isDayOff,
                    'notes' => $schedule['notes'] ?? null,
                ]
            );
        }

        $activityLogger->log('employee_shift', 'updated', $employee, [
            'employee_code' => $employee->employee_code,
            'name' => $employee->name,
        ]);

        return redirect()->route('admin.work-shifts.index')->with('success', 'Jadwal shift pegawai berhasil diperbarui.');
    }
}
