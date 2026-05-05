@extends('layouts.admin')

@section('title', 'Laporan Per Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Laporan Per Produk</h1>
        <div class="text-muted">{{ $startDate->format('d/m/Y H:i') }} - {{ $endDate->format('d/m/Y H:i') }}</div>
    </div>
    <a href="{{ route('admin.reports.sales', request()->query()) }}" class="btn btn-outline-secondary">Laporan Penjualan</a>
</div>

@include('reports.partials.sales-filter')

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0" data-datatable>
            <thead><tr><th>Produk</th><th>Barcode</th><th>Qty Terjual</th><th>Omzet</th><th>Estimasi Profit</th></tr></thead>
            <tbody>
            @forelse($rows as $row)
                <tr>
                    <td><strong>{{ $row->product_name }}</strong></td>
                    <td>{{ $row->barcode }}</td>
                    <td>{{ number_format($row->total_quantity, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($row->total_revenue, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($row->gross_profit, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Tidak ada data produk terjual.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
