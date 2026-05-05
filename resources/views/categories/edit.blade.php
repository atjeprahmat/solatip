@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Edit Kategori</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@include('categories.form', [
    'action' => route('admin.categories.update', $category),
    'method' => 'PUT',
])
@endsection
