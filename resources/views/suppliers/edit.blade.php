@extends('layouts.admin')

@section('title', 'Edit Supplier')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Edit Supplier</h1>
    <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('suppliers.form', [
    'action' => route('admin.suppliers.update', $supplier),
    'method' => 'PUT',
])
@endsection
