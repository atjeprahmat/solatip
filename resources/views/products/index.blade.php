@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-teal">Tambah Produk</a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0" data-datatable>
            <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Barcode</th>
                <th>Stok</th>
                <th>Harga Jual</th>
                <th>Status</th>
                <th class="text-end" data-sortable="false">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($products as $product)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($product->imageUrl())
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-thumb">
                            @endif
                            <div>
                                <strong>{{ $product->name }}</strong>
                                <div class="small text-muted">{{ $product->code }} | {{ $product->unit }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ $product->supplier?->name ?: '-' }}</td>
                    <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->barcode }}</a></td>
                    <td>{{ $product->stock }} <span class="small text-muted">min {{ $product->min_stock }}</span></td>
                    <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $product->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.products.labels', $product) }}">Label</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Nonaktifkan produk ini?')">Nonaktifkan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-muted">Produk belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
