@extends('layouts.admin')

@section('title', 'Edit Shift')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Edit Shift</h1>
    <a href="{{ route('admin.work-shifts.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('work-shifts.form', [
    'action' => route('admin.work-shifts.update', $workShift),
    'method' => 'PUT',
])
@endsection
