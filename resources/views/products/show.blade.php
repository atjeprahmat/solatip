@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">{{ $product->name }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.products.labels', $product) }}" class="btn btn-teal">Cetak Label</a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel">
            <div class="row g-3">
                <div class="col-md-4">
                    @if($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-detail-image">
                    @else
                        <div class="product-empty-image">Tanpa Gambar</div>
                    @endif
                </div>
                <div class="col-md-8">
                    <table class="table table-sm">
                        <tr><th>Kode</th><td>{{ $product->code }}</td></tr>
                        <tr><th>Kategori</th><td>{{ $product->category->name }}</td></tr>
                        <tr><th>Supplier</th><td>{{ $product->supplier?->name ?: '-' }}</td></tr>
                        <tr><th>Satuan</th><td>{{ $product->unit }}</td></tr>
                        <tr><th>Stok</th><td>{{ $product->stock }} / min {{ $product->min_stock }}</td></tr>
                        <tr><th>Harga Beli</th><td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td></tr>
                        <tr><th>Harga Jual</th><td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td></tr>
                        <tr><th>Status</th><td>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel text-center barcode-panel">
            <svg id="barcode"></svg>
            <div class="mt-2 fw-semibold">{{ $product->barcode }}</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    JsBarcode('#barcode', @json($product->barcode), {
        format: 'CODE128',
        width: 2,
        height: 80,
        displayValue: true
    });
</script>
@endsection
