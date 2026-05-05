@extends('layouts.admin')

@section('title', 'Pegawai & Kasir')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">Pegawai & Kasir</h1>
        <div class="text-muted small">Kelola pegawai umum dan kasir yang memiliki akses login.</div>
    </div>
    <a href="{{ route('admin.employees.create') }}" class="btn btn-teal">
        <i class="bi bi-plus-lg me-1"></i>Tambah Pegawai
    </a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0" data-datatable>
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>Jabatan</th>
                    <th>Kontak</th>
                    <th>Status Pegawai</th>
                    <th>Status Login</th>
                    <th class="text-end" data-sortable="false">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($employees as $employee)
                <tr>
                    <td>
                        <strong>{{ $employee->name }}</strong>
                        <div class="small text-muted">{{ $employee->employee_code }}</div>
                    </td>
                    <td>{{ ucfirst($employee->position) }}</td>
                    <td>
                        <div>{{ $employee->phone ?: '-' }}</div>
                        <div class="small text-muted">{{ $employee->email ?: '-' }}</div>
                    </td>
                    <td>
                        <span class="badge {{ $employee->isActive() ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ ucfirst($employee->status) }}
                        </span>
                    </td>
                    <td>
                        @if($employee->user)
                            <span class="badge {{ $employee->user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $employee->user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <div class="small text-muted">{{ $employee->user->email }}</div>
                        @else
                            <span class="badge text-bg-light">Tanpa login</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.employees.show', $employee) }}">Detail</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.work-shifts.employee-schedule.edit', $employee) }}">Shift</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.employees.edit', $employee) }}">Edit</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Data pegawai belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
