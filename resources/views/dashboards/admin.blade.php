@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Dashboard Admin</h1>
        <div class="text-muted">Ringkasan performa toko dan kondisi stok hari ini.</div>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-teal">Kelola Produk</a>
</div>

<div class="row g-3">
    <div class="col-sm-6 col-xl-3">
        <div class="metric">
            <span>Total Pegawai</span>
            <strong>{{ number_format($totalEmployees, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric">
            <span>Total Kasir Aktif</span>
            <strong>{{ number_format($totalCashiers, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric">
            <span>Pegawai Nonaktif</span>
            <strong>{{ number_format($inactiveEmployees, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric">
            <span>Kasir Aktif Hari Ini</span>
            <strong>{{ number_format($activeCashiersToday, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric">
            <span>Total Produk</span>
            <strong>{{ number_format($totalProducts, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric">
            <span>Transaksi Hari Ini</span>
            <strong>{{ number_format($todayTransactions, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric">
            <span>Omzet Hari Ini</span>
            <strong>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-8">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="panel-header mb-0">Grafik Penjualan Harian</div>
                <span class="text-muted small">7 hari terakhir</span>
            </div>
            <div class="sales-chart">
                @foreach($salesChart as $item)
                    <div class="chart-column">
                        <div class="chart-value">Rp {{ number_format($item['omzet'], 0, ',', '.') }}</div>
                        <div class="chart-bar-wrap">
                            <div class="chart-bar" style="height: {{ max(8, round(($item['omzet'] / $maxChartRevenue) * 100)) }}%"></div>
                        </div>
                        <div class="chart-label">{{ $item['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel">
            <div class="panel-header">Stok Menipis</div>
            <div class="list-group list-group-flush">
                @forelse($lowStockProducts as $product)
                    <a href="{{ route('admin.products.edit', $product) }}" class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>
                            <strong>{{ $product->name }}</strong>
                            <span class="small text-muted d-block">{{ $product->code }} | Min {{ $product->min_stock }}</span>
                        </span>
                        <span class="badge text-bg-warning">{{ $product->stock }}</span>
                    </a>
                @empty
                    <div class="text-muted">Stok aman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
