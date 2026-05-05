@extends('layouts.admin')

@section('title', 'Detail Pegawai')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Detail Pegawai</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.work-shifts.employee-schedule.edit', $employee) }}" class="btn btn-outline-secondary">Atur Shift</a>
        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel">
            <h2 class="h6 fw-bold mb-3">Data Pegawai</h2>
            <dl class="row mb-0">
                <dt class="col-sm-4">Kode</dt><dd class="col-sm-8">{{ $employee->employee_code }}</dd>
                <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $employee->name }}</dd>
                <dt class="col-sm-4">Jabatan</dt><dd class="col-sm-8">{{ ucfirst($employee->position) }}</dd>
                <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8">{{ $employee->phone ?: '-' }}</dd>
                <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $employee->email ?: '-' }}</dd>
                <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $employee->address ?: '-' }}</dd>
                <dt class="col-sm-4">Tanggal Masuk</dt><dd class="col-sm-8">{{ $employee->hired_at?->format('d/m/Y') ?: '-' }}</dd>
                <dt class="col-sm-4">Status Pegawai</dt>
                <dd class="col-sm-8">
                    <span class="badge {{ $employee->isActive() ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($employee->status) }}</span>
                </dd>
                <dt class="col-sm-4">Catatan</dt><dd class="col-sm-8">{{ $employee->notes ?: '-' }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel">
            <h2 class="h6 fw-bold mb-3">Akun Login</h2>
            @if($employee->user)
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama User</dt><dd class="col-sm-8">{{ $employee->user->name }}</dd>
                    <dt class="col-sm-4">Email Login</dt><dd class="col-sm-8">{{ $employee->user->email }}</dd>
                    <dt class="col-sm-4">Role</dt><dd class="col-sm-8">{{ $employee->user->role }}</dd>
                    <dt class="col-sm-4">Status Login</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ $employee->user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $employee->user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </dd>
                </dl>
            @else
                <p class="text-muted mb-0">Pegawai ini belum memiliki akun login.</p>
            @endif
        </div>
    </div>
</div>
@endsection
