@extends('layouts.admin')

@section('title', 'Shift Pegawai')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Shift Pegawai</h1>
        <div class="text-muted">Atur master jam kerja dan jadwal mingguan pegawai.</div>
    </div>
    <a href="{{ route('admin.work-shifts.create') }}" class="btn btn-teal">
        <i class="bi bi-plus-lg me-1"></i>Tambah Shift
    </a>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="panel">
            <div class="panel-header">Master Shift</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0" data-datatable>
                    <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th class="text-end" data-sortable="false">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($workShifts as $shift)
                        <tr>
                            <td>
                                <strong>{{ $shift->name }}</strong>
                                @if($shift->notes)
                                    <div class="small text-muted">{{ $shift->notes }}</div>
                                @endif
                            </td>
                            <td>
                                {{ $shift->timeRange() }}
                                @if($shift->is_cross_day)
                                    <span class="badge text-bg-warning ms-1">Lintas hari</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $shift->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $shift->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.work-shifts.edit', $shift) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.work-shifts.destroy', $shift) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus atau nonaktifkan shift ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Shift kerja belum tersedia.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="panel">
            <div class="panel-header">Jadwal Pegawai</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0" data-datatable>
                    <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th>Login</th>
                        <th>Jadwal Aktif</th>
                        <th class="text-end" data-sortable="false">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employees as $employee)
                        <tr>
                            <td>
                                <strong>{{ $employee->name }}</strong>
                                <div class="small text-muted">{{ $employee->employee_code }} | {{ ucfirst($employee->position) }}</div>
                            </td>
                            <td>
                                @if($employee->user)
                                    <span class="badge text-bg-info">{{ $employee->user->role }}</span>
                                    <div class="small text-muted">{{ $employee->user->email }}</div>
                                @else
                                    <span class="badge text-bg-light">Tanpa login</span>
                                @endif
                            </td>
                            <td>
                                @php($activeDays = $employee->shiftSchedules->where('is_day_off', false)->count())
                                <span class="badge {{ $activeDays > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $activeDays }} hari kerja
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.work-shifts.employee-schedule.edit', $employee) }}">Atur Jadwal</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Pegawai belum tersedia.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
