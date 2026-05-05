@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Laporan Penjualan</h1>
        <div class="text-muted">{{ $startDate->format('d/m/Y H:i') }} - {{ $endDate->format('d/m/Y H:i') }}</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.products', request()->query()) }}" class="btn btn-outline-secondary">Per Produk</a>
        <a href="{{ route('admin.reports.stock') }}" class="btn btn-outline-secondary">Laporan Stok</a>
    </div>
</div>

@include('reports.partials.sales-filter')

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="metric"><span>Total Omzet</span><strong>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</strong></div></div>
    <div class="col-sm-6 col-xl-3"><div class="metric"><span>Total Transaksi</span><strong>{{ number_format($summary['total_transactions'], 0, ',', '.') }}</strong></div></div>
    <div class="col-sm-6 col-xl-3"><div class="metric"><span>Total Item Terjual</span><strong>{{ number_format($summary['total_items'], 0, ',', '.') }}</strong></div></div>
    <div class="col-sm-6 col-xl-3"><div class="metric"><span>Estimasi Profit Kotor</span><strong>Rp {{ number_format($summary['gross_profit'], 0, ',', '.') }}</strong></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="panel">
            <div class="panel-header">Ringkasan Per Hari</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0" data-datatable>
                    <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Omzet</th></tr></thead>
                    <tbody>
                    @forelse($dailyRows as $row)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($row->report_date)->format('d/m/Y') }}</td>
                            <td>{{ $row->transactions }}</td>
                            <td>Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">Tidak ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="panel">
            <div class="panel-header">Detail Transaksi</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0" data-datatable>
                    <thead><tr><th>Invoice</th><th>Kasir</th><th>Metode</th><th>Total</th><th>Waktu</th></tr></thead>
                    <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>
                                <a href="{{ route('cashier.pos.receipt', $sale) }}">{{ $sale->invoice_number }}</a>
                                <a href="{{ route('cashier.pos.receipt', ['sale' => $sale, 'paper' => '80']) }}" class="btn btn-sm btn-outline-secondary ms-2">Cetak</a>
                            </td>
                            <td>{{ $sale->cashier?->name }}</td>
                            <td>{{ strtoupper($sale->payment_method) }}</td>
                            <td>Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</td>
                            <td>{{ $sale->paid_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Tidak ada transaksi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
