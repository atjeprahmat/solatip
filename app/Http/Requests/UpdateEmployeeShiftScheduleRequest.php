<?php

namespace App\Http\Requests;

use App\Models\EmployeeShiftSchedule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeShiftScheduleRequest extends FormRequest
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
        return [
            'schedules' => ['required', 'array'],
            'schedules.*.day_of_week' => ['required', 'integer', Rule::in(array_keys(EmployeeShiftSchedule::DAYS))],
            'schedules.*.work_shift_id' => ['nullable', 'exists:work_shifts,id'],
            'schedules.*.is_day_off' => ['nullable', 'boolean'],
            'schedules.*.notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach ($this->input('schedules', []) as $index => $schedule) {
                $isDayOff = filter_var($schedule['is_day_off'] ?? false, FILTER_VALIDATE_BOOLEAN);

                if (! $isDayOff && blank($schedule['work_shift_id'] ?? null)) {
                    $validator->errors()->add("schedules.{$index}.work_shift_id", 'Shift wajib dipilih jika bukan hari libur.');
                }
            }
        });
    }
}
