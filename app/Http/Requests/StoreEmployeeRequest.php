<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employee = $this->route('employee');
        $employeeId = $employee instanceof Employee ? $employee->id : null;
        $userId = $employee instanceof Employee ? $employee->user?->id : null;
        return [
            'employee_code' => ['required', 'string', 'max:40', Rule::unique('employees', 'employee_code')->ignore($employeeId)],
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:160', Rule::unique('employees', 'email')->ignore($employeeId)],
            'address' => ['nullable', 'string', 'max:1000'],
            'position' => ['required', 'string', 'max:80'],
            'hired_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'has_login' => ['nullable', 'boolean'],
            'login_email' => [
                Rule::requiredIf(fn () => $this->boolean('has_login')),
                'nullable',
                'email',
                'max:160',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'login_password' => [
                Rule::requiredIf(fn () => $this->boolean('has_login') && blank($userId)),
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'login_is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'login_email.required' => 'Email login wajib diisi untuk kasir.',
            'login_password.required' => 'Password login wajib diisi saat membuat kasir baru.',
            'login_password.confirmed' => 'Konfirmasi password login tidak sesuai.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (strtolower((string) $this->input('position')) === 'kasir' && ! $this->boolean('has_login')) {
                $validator->errors()->add('has_login', 'Pegawai dengan jabatan kasir wajib memiliki akun login.');
            }
        });
    }
}
