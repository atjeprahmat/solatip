<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Models\Employee;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::query()
            ->with('user')
            ->latest()
            ->get();

        return view('employees.index', compact('employees'));
    }

    public function create(): View
    {
        return view('employees.create', [
            'employee' => new Employee([
                'employee_code' => $this->nextEmployeeCode(),
                'position' => 'staff',
                'status' => Employee::STATUS_AKTIF,
                'hired_at' => now()->toDateString(),
            ]),
        ]);
    }

    public function store(StoreEmployeeRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $createdUser = null;

        $employee = DB::transaction(function () use ($request, &$createdUser) {
            $data = $request->safe()->except(['has_login', 'login_email', 'login_password', 'login_password_confirmation', 'login_is_active']);
            $employee = Employee::create($data);

            if ($request->boolean('has_login')) {
                $createdUser = User::create([
                    'employee_id' => $employee->id,
                    'name' => $request->name,
                    'email' => $request->login_email,
                    'role' => User::ROLE_KASIR,
                    'is_active' => $request->boolean('login_is_active'),
                    'password' => $request->login_password,
                ]);
            }

            return $employee;
        });

        $activityLogger->log('employee', 'created', $employee, [
            'employee_code' => $employee->employee_code,
            'name' => $employee->name,
            'position' => $employee->position,
            'status' => $employee->status,
        ]);

        if ($createdUser) {
            $activityLogger->log('cashier_account', 'created', $createdUser, [
                'employee_id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'email' => $createdUser->email,
                'is_active' => $createdUser->is_active,
            ]);
        }

        return redirect()->route('admin.employees.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function show(Employee $employee): View
    {
        $employee->load('user');

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $employee->load('user');

        return view('employees.edit', compact('employee'));
    }

    public function update(StoreEmployeeRequest $request, Employee $employee, ActivityLogger $activityLogger): RedirectResponse
    {
        $employee->load('user');

        $previousEmployeeStatus = $employee->status;
        $previousUser = $employee->user;
        $previousUserActive = $previousUser?->is_active;
        $previousUserEmail = $previousUser?->email;
        $cashierAccountCreated = false;
        $cashierPasswordReset = false;
        $cashierStatusAction = null;

        DB::transaction(function () use (
            $request,
            $employee,
            &$cashierAccountCreated,
            &$cashierPasswordReset,
            &$cashierStatusAction,
            $previousUserActive
        ) {
            $data = $request->safe()->except(['has_login', 'login_email', 'login_password', 'login_password_confirmation', 'login_is_active']);

            if ($request->boolean('has_login')) {
                $cashierAccountCreated = ! $employee->user;
                $userData = [
                    'employee_id' => $employee->id,
                    'name' => $request->name,
                    'email' => $request->login_email,
                    'role' => User::ROLE_KASIR,
                    'is_active' => $request->boolean('login_is_active'),
                ];

                if ($request->filled('login_password')) {
                    $userData['password'] = $request->login_password;
                    $cashierPasswordReset = ! $cashierAccountCreated;
                }

                $user = $employee->user ?: new User;
                $user->fill($userData)->save();

                if ($previousUserActive !== null && $previousUserActive !== $user->is_active) {
                    $cashierStatusAction = $user->is_active ? 'activated' : 'deactivated';
                }
            } elseif ($employee->user) {
                $employee->user->update(['is_active' => false]);

                if ($previousUserActive === true) {
                    $cashierStatusAction = 'deactivated';
                }
            }

            $employee->update($data);
        });

        $employee->refresh()->load('user');

        $activityLogger->log('employee', 'updated', $employee, [
            'employee_code' => $employee->employee_code,
            'name' => $employee->name,
            'position' => $employee->position,
            'previous_status' => $previousEmployeeStatus,
            'status' => $employee->status,
        ]);

        if ($previousEmployeeStatus !== Employee::STATUS_NONAKTIF && $employee->status === Employee::STATUS_NONAKTIF) {
            $activityLogger->log('employee', 'deactivated', $employee, [
                'employee_code' => $employee->employee_code,
                'name' => $employee->name,
                'previous_status' => $previousEmployeeStatus,
                'status' => $employee->status,
            ]);
        }

        if ($cashierAccountCreated && $employee->user) {
            $activityLogger->log('cashier_account', 'created', $employee->user, [
                'employee_id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'email' => $employee->user->email,
                'is_active' => $employee->user->is_active,
            ]);
        }

        if ($cashierPasswordReset && $employee->user) {
            $activityLogger->log('cashier_account', 'password_reset', $employee->user, [
                'employee_id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'email' => $employee->user->email,
            ]);
        }

        if ($cashierStatusAction && $employee->user) {
            $activityLogger->log('cashier_account', $cashierStatusAction, $employee->user, [
                'employee_id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'previous_email' => $previousUserEmail,
                'email' => $employee->user->email,
                'previous_is_active' => $previousUserActive,
                'is_active' => $employee->user->is_active,
            ]);
        }

        return redirect()->route('admin.employees.index')->with('success', 'Pegawai berhasil diperbarui.');
    }

    private function nextEmployeeCode(): string
    {
        $nextId = (int) Employee::max('id') + 1;

        return 'EMP-'.str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
    }
}
