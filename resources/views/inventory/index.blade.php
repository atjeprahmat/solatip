@extends('layouts.admin')

@section('title', 'Inventaris')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Inventaris & Mutasi Stok</h1>
        <div class="text-muted">Pantau perubahan stok masuk, keluar, penyesuaian, dan penjualan.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.inventory.create', ['type' => 'in']) }}" class="btn btn-teal">Stok Masuk</a>
        <a href="{{ route('admin.inventory.create', ['type' => 'out']) }}" class="btn btn-outline-secondary">Stok Keluar</a>
        <a href="{{ route('admin.inventory.create', ['type' => 'adjustment']) }}" class="btn btn-outline-secondary">Penyesuaian</a>
    </div>
</div>

@if($lowStockProducts->isNotEmpty())
    <div class="alert alert-warning">
        <strong>Stok menipis:</strong>
        {{ $lowStockProducts->pluck('name')->join(', ') }}
    </div>
@endif

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0" data-datatable>
            <thead>
            <tr>
                <th>Waktu</th>
                <th>Produk</th>
                <th>Jenis</th>
                <th>Perubahan</th>
                <th>Stok</th>
                <th>User</th>
                <th>Referensi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($movements as $movement)
                <tr>
                    <td>{{ $movement->moved_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <strong>{{ $movement->product->name }}</strong>
                        <div class="small text-muted">{{ $movement->product->code }}</div>
                    </td>
                    <td><span class="badge text-bg-{{ $movement->quantity_change >= 0 ? 'success' : 'warning' }}">{{ $movement->type }}</span></td>
                    <td>{{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}</td>
                    <td>{{ $movement->quantity_before }} &rarr; {{ $movement->quantity_after }}</td>
                    <td>{{ $movement->user?->name ?: '-' }}</td>
                    <td>
                        {{ $movement->reference_number ?: '-' }}
                        @if($movement->notes)
                            <div class="small text-muted">{{ $movement->notes }}</div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-muted">Belum ada mutasi stok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
