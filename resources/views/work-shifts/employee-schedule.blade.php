@extends('layouts.admin')

@section('title', 'Jadwal Shift Pegawai')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Jadwal Shift Pegawai</h1>
        <div class="text-muted">{{ $employee->employee_code }} | {{ $employee->name }}</div>
    </div>
    <a href="{{ route('admin.work-shifts.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<form method="POST" action="{{ route('admin.work-shifts.employee-schedule.update', $employee) }}" class="panel">
    @csrf
    @method('PUT')

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Hari</th>
                <th>Shift</th>
                <th>Libur</th>
                <th>Catatan</th>
            </tr>
            </thead>
            <tbody>
            @foreach($days as $dayNumber => $dayName)
                @php($schedule = $currentSchedules->get($dayNumber))
                <tr>
                    <td>
                        <strong>{{ $dayName }}</strong>
                        <input type="hidden" name="schedules[{{ $dayNumber }}][day_of_week]" value="{{ $dayNumber }}">
                    </td>
                    <td>
                        <select name="schedules[{{ $dayNumber }}][work_shift_id]" class="form-select">
                            <option value="">Pilih shift</option>
                            @foreach($workShifts as $shift)
                                <option value="{{ $shift->id }}" @selected(old("schedules.{$dayNumber}.work_shift_id", $schedule?->work_shift_id) == $shift->id)>
                                    {{ $shift->name }} ({{ $shift->timeRange() }})
                                </option>
                            @endforeach
                        </select>
                        @error("schedules.{$dayNumber}.work_shift_id")<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="schedules[{{ $dayNumber }}][is_day_off]" value="1" @checked(old("schedules.{$dayNumber}.is_day_off", $schedule?->is_day_off ?? false))>
                            <span class="form-check-label">Libur</span>
                        </div>
                    </td>
                    <td>
                        <input name="schedules[{{ $dayNumber }}][notes]" value="{{ old("schedules.{$dayNumber}.notes", $schedule?->notes) }}" class="form-control" placeholder="Opsional">
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-teal" type="submit">Simpan Jadwal</button>
        <a href="{{ route('admin.work-shifts.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
