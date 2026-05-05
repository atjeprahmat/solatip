@extends('layouts.admin')

@section('title', 'Tambah Shift')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Tambah Shift</h1>
    <a href="{{ route('admin.work-shifts.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('work-shifts.form', [
    'action' => route('admin.work-shifts.store'),
    'method' => 'POST',
])
@endsection
