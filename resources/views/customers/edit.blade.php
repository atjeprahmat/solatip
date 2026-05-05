@extends('layouts.admin')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Edit Pelanggan</h1>
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('customers.form', [
    'action' => route('admin.customers.update', $customer),
    'method' => 'PUT',
])
@endsection
