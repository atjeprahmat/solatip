@extends('layouts.admin')

@section('title', 'Tambah Supplier')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Tambah Supplier</h1>
    <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('suppliers.form', [
    'action' => route('admin.suppliers.store'),
    'method' => 'POST',
])
@endsection
