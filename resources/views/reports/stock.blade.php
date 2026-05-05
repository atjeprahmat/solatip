@extends('layouts.admin')

@section('title', 'Laporan Stok')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Laporan Stok</h1>
        <div class="text-muted">Pantau nilai persediaan dan produk yang stoknya menipis.</div>
    </div>
    <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-secondary">Riwayat Mutasi</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="metric"><span>Estimasi Nilai Stok</span><strong>Rp {{ number_format($totalStockValue, 0, ',', '.') }}</strong></div></div>
    <div class="col-md-6"><div class="metric"><span>Produk Stok Menipis</span><strong>{{ number_format($lowStockCount, 0, ',', '.') }}</strong></div></div>
</div>

<form class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Cari nama, kode, atau barcode">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua stok</option>
            <option value="low" @selected(($filters['status'] ?? '') === 'low')>Stok menipis</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit">Filter</button>
    </div>
</form>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0" data-datatable>
            <thead><tr><th>Produk</th><th>Kategori</th><th>Supplier</th><th>Stok</th><th>Min</th><th>Nilai Stok</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($products as $product)
                <tr>
                    <td><strong>{{ $product->name }}</strong><div class="small text-muted">{{ $product->code }} | {{ $product->barcode }}</div></td>
                    <td>{{ $product->category?->name }}</td>
                    <td>{{ $product->supplier?->name ?: '-' }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->min_stock }}</td>
                    <td>Rp {{ number_format($product->stock * $product->purchase_price, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $product->stock <= $product->min_stock ? 'text-bg-warning' : 'text-bg-success' }}">{{ $product->stock <= $product->min_stock ? 'Menipis' : 'Aman' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-muted">Tidak ada data stok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
