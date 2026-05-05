@extends('layouts.admin')

@section('title', 'Mutasi Stok')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 fw-bold mb-0">Form Mutasi Stok</h1>
    <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<form method="POST" action="{{ route('admin.inventory.store') }}" class="panel">
    @csrf
    <div class="row g-3">
        <div class="col-md-5">
            <label class="form-label">Produk</label>
            <select name="product_id" class="form-select" required>
                <option value="">Pilih produk</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} ({{ $product->code }}) - stok {{ $product->stock }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Jenis Mutasi</label>
            <select name="type" class="form-select" required>
                <option value="in" @selected(old('type', $selectedType) === 'in')>Stok Masuk</option>
                <option value="out" @selected(old('type', $selectedType) === 'out')>Stok Keluar</option>
                <option value="adjustment" @selected(old('type', $selectedType) === 'adjustment')>Penyesuaian Stok</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Jumlah</label>
            <input type="number" name="quantity" value="{{ old('quantity') }}" min="1" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">No Referensi</label>
            <input name="reference_number" value="{{ old('reference_number') }}" class="form-control" placeholder="PO/opname/manual">
        </div>
        <div class="col-md-8">
            <label class="form-label">Catatan</label>
            <input name="notes" value="{{ old('notes') }}" class="form-control" placeholder="Keterangan mutasi stok">
        </div>
    </div>

    <div class="alert alert-info mt-4 mb-0">
        Untuk penyesuaian stok, isi jumlah sebagai stok akhir yang benar. Sistem akan menghitung selisihnya otomatis.
    </div>

    <div class="mt-4">
        <button class="btn btn-teal" type="submit">Simpan Mutasi</button>
    </div>
</form>
@endsection
