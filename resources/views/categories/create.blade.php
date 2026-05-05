@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Tambah Kategori</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('categories.form', [
    'action' => route('admin.categories.store'),
    'method' => 'POST',
])
@endsection
