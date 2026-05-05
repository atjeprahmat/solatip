@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="panel" enctype="multipart/form-data">
    @csrf
    @if($product->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama Produk</label>
            <input name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Kode Produk</label>
            <input name="code" value="{{ old('code', $product->code) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Barcode</label>
            <input name="barcode" value="{{ old('barcode', $product->barcode) }}" class="form-control" placeholder="Kosongkan untuk otomatis">
        </div>
        <div class="col-md-4">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Supplier</label>
            <select name="supplier_id" class="form-select">
                <option value="">Tanpa supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Satuan</label>
            <input name="unit" value="{{ old('unit', $product->unit ?? 'pcs') }}" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Min Stok</label>
            <input type="number" name="min_stock" value="{{ old('min_stock', $product->min_stock ?? 0) }}" min="0" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Harga Beli</label>
            <input type="number" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" min="0" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Harga Jual</label>
            <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price ?? 0) }}" min="1" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Gambar Produk</label>
            <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
            @if($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-preview mt-2">
            @endif
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $product->is_active ?? true))>
                <label class="form-check-label" for="is_active">Produk aktif dan bisa dijual</label>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-teal" type="submit">Simpan</button>
    </div>
</form>
@endsection
