@extends('layouts.admin')

@section('title', 'Edit Pegawai')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Edit Pegawai</h1>
    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('employees.form', [
    'action' => route('admin.employees.update', $employee),
    'method' => 'PUT',
])
@endsection
