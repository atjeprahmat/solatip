@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Tambah Pelanggan</h1>
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('customers.form', [
    'action' => route('admin.customers.store'),
    'method' => 'POST',
])
@endsection
