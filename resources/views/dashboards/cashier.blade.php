@extends('layouts.cashier')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Dashboard Kasir</h1>
        <div class="text-muted">Halo, {{ auth()->user()->name }}. Ini ringkasan transaksi Anda hari ini.</div>
    </div>
    <a href="{{ route('cashier.pos.index') }}" class="btn btn-teal btn-lg">Mulai Transaksi</a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <a class="metric metric-link" href="{{ route('cashier.pos.index') }}">
            <span>Aksi Cepat</span>
            <strong>Mulai POS</strong>
        </a>
    </div>
    <div class="col-md-4">
        <div class="metric">
            <span>Transaksi Saya Hari Ini</span>
            <strong>{{ number_format($todayTransactions, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric">
            <span>Penjualan Saya Hari Ini</span>
            <strong>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">Status Koneksi</div>
            <div class="connection-status" id="connectionStatus">
                <span class="status-dot"></span>
                <strong>Memeriksa koneksi...</strong>
            </div>
            <div class="text-muted small mt-2">Status ini mengikuti koneksi browser perangkat kasir.</div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">Riwayat Transaksi Terbaru</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Invoice</th><th>Metode</th><th>Total</th><th>Waktu</th></tr></thead>
                    <tbody>
                    @forelse($recentSales as $sale)
                        <tr>
                            <td>
                                <a href="{{ route('cashier.pos.receipt', $sale) }}">{{ $sale->invoice_number }}</a>
                                <a href="{{ route('cashier.pos.receipt', ['sale' => $sale, 'paper' => '80']) }}" class="btn btn-sm btn-outline-secondary ms-2">Cetak Ulang</a>
                            </td>
                            <td>{{ strtoupper($sale->payment_method) }}</td>
                            <td>Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</td>
                            <td>{{ $sale->paid_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada transaksi dari kasir ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const connectionStatus = document.getElementById('connectionStatus');

    function renderConnectionStatus() {
        const online = navigator.onLine;
        connectionStatus.classList.toggle('is-online', online);
        connectionStatus.classList.toggle('is-offline', !online);
        connectionStatus.querySelector('strong').textContent = online ? 'Online' : 'Offline';
    }

    window.addEventListener('online', renderConnectionStatus);
    window.addEventListener('offline', renderConnectionStatus);
    renderConnectionStatus();
</script>
@endsection
