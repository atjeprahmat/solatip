<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $sale->invoice_number }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="receipt-body receipt-paper-{{ $paper }}">
<main class="receipt">
    <header class="receipt-header">
        <h1>{{ $store->store_name }}</h1>
        @if($store->store_address)
            <div>{{ $store->store_address }}</div>
        @endif
        @if($store->store_phone)
            <div>Telp: {{ $store->store_phone }}</div>
        @endif
    </header>

    <div class="receipt-separator"></div>

    <section class="receipt-meta">
        <div class="receipt-line"><span>Invoice</span><span>{{ $sale->invoice_number }}</span></div>
        <div class="receipt-line"><span>Tanggal</span><span>{{ $sale->paid_at->format('d/m/Y H:i') }}</span></div>
        <div class="receipt-line"><span>Kasir</span><span>{{ $sale->cashier->name }}</span></div>
    </section>

    <div class="receipt-separator"></div>

    <section class="receipt-items">
        @foreach($sale->items as $item)
            <div class="receipt-item">
                <div class="receipt-line">
                    <span>{{ $item->product_name }}</span>
                    <span>{{ number_format($item->line_total, 0, ',', '.') }}</span>
                </div>
                <div class="receipt-line small">
                    <span>{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                    @if($item->discount > 0)
                        <span>Disc {{ number_format($item->discount, 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>
        @endforeach
    </section>

    <div class="receipt-separator"></div>

    <section class="receipt-summary">
        <div class="receipt-line"><span>Subtotal</span><span>{{ number_format($sale->subtotal, 0, ',', '.') }}</span></div>
        <div class="receipt-line"><span>Diskon</span><span>{{ number_format($sale->discount, 0, ',', '.') }}</span></div>
        <div class="receipt-line receipt-total"><span>Total</span><span>{{ number_format($sale->grand_total, 0, ',', '.') }}</span></div>
        <div class="receipt-line"><span>Metode</span><span>{{ strtoupper($sale->payment_method) }}</span></div>
        <div class="receipt-line"><span>Bayar</span><span>{{ number_format($sale->paid_amount, 0, ',', '.') }}</span></div>
        <div class="receipt-line"><span>Kembalian</span><span>{{ number_format($sale->change_amount, 0, ',', '.') }}</span></div>
    </section>

    <div class="receipt-separator"></div>

    <footer class="receipt-footer">
        {{ $store->receipt_footer ?: 'Terima kasih' }}
    </footer>
</main>

<div class="receipt-actions">
    <button class="btn btn-teal" onclick="window.print()">Cetak</button>
    <a class="btn btn-outline-secondary" href="{{ route('cashier.pos.receipt', ['sale' => $sale, 'paper' => '58']) }}">58mm</a>
    <a class="btn btn-outline-secondary" href="{{ route('cashier.pos.receipt', ['sale' => $sale, 'paper' => '80']) }}">80mm</a>
    <a class="btn btn-outline-secondary" href="{{ route('cashier.pos.index') }}">Transaksi Baru</a>
</div>

@if(request()->boolean('auto'))
    <script>
        window.addEventListener('load', () => setTimeout(() => window.print(), 300));
    </script>
@endif
</body>
</html>
