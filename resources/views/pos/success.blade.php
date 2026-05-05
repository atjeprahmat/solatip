@extends('layouts.cashier')

@section('title', 'Transaksi Berhasil')

@section('content')
<div class="success-shell">
    <div class="panel text-center success-panel">
        <div class="success-mark">OK</div>
        <h1 class="h4 fw-bold mt-3">Transaksi Berhasil</h1>
        <p class="text-muted mb-4">{{ $sale->invoice_number }} tersimpan dan stok sudah diperbarui.</p>

        <div class="success-total mb-4">
            <span>Total</span>
            <strong>Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</strong>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('cashier.pos.receipt', ['sale' => $sale, 'auto' => 1]) }}" class="btn btn-teal">Cetak Struk</a>
            <a href="{{ route('cashier.pos.receipt', ['sale' => $sale, 'paper' => '80', 'auto' => 1]) }}" class="btn btn-outline-secondary">80mm</a>
            <a href="{{ route('cashier.pos.receipt', ['sale' => $sale, 'paper' => '58', 'auto' => 1]) }}" class="btn btn-outline-secondary">Cetak 58mm</a>
            <a href="{{ route('cashier.pos.index') }}" class="btn btn-outline-secondary">Transaksi Baru</a>
            <a href="{{ route('cashier.dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
        </div>
    </div>
</div>
@endsection
