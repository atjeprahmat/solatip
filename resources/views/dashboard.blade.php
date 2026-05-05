@extends('layouts.admin')

@section('title', 'Dashboard SOLATIP')

@section('content')
<div class="row g-3">
    <div class="col-md-3">
        <div class="metric">
            <span>Penjualan Hari Ini</span>
            <strong>Rp {{ number_format($todaySales, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric">
            <span>Transaksi Hari Ini</span>
            <strong>{{ $todayTransactions }}</strong>
        </div>
    </div>
    <div class="col-md-3">
        <a class="metric metric-link" href="{{ route('cashier.pos.index') }}">
            <span>Mode Kasir</span>
            <strong>Buka POS</strong>
        </a>
    </div>
    @if(auth()->user()->isAdmin())
        <div class="col-md-3">
            <a class="metric metric-link" href="{{ route('admin.products.index') }}">
                <span>Master Data</span>
                <strong>Produk</strong>
            </a>
        </div>
    @endif
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-header">Transaksi Terakhir</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Invoice</th><th>Kasir</th><th>Total</th><th>Waktu</th></tr></thead>
                    <tbody>
                    @forelse($recentSales as $sale)
                        <tr>
                            <td><a href="{{ route('cashier.pos.receipt', $sale) }}">{{ $sale->invoice_number }}</a></td>
                            <td>{{ $sale->cashier->name }}</td>
                            <td>Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</td>
                            <td>{{ $sale->paid_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada transaksi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-header">Stok Menipis</div>
            <div class="list-group list-group-flush">
                @forelse($lowStockProducts as $product)
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>{{ $product->name }}</span>
                        <span class="badge text-bg-warning">{{ $product->stock }}</span>
                    </div>
                @empty
                    <div class="text-muted">Stok aman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
