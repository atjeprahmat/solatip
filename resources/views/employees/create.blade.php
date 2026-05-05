@extends('layouts.admin')

@section('title', 'Tambah Pegawai')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Tambah Pegawai</h1>
    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('employees.form', [
    'action' => route('admin.employees.store'),
    'method' => 'POST',
])
@endsection
