<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label Barcode {{ $product->code }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="label-print-body">
<main class="label-sheet">
    @for($i = 0; $i < 24; $i++)
        <div class="barcode-label">
            <strong>{{ $product->name }}</strong>
            <svg class="barcode-item" data-code="{{ $product->barcode }}"></svg>
            <span>{{ $product->barcode }}</span>
            <small>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</small>
        </div>
    @endfor
</main>

<div class="receipt-actions">
    <button class="btn btn-teal" onclick="window.print()">Cetak</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.products.show', $product) }}">Kembali</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    document.querySelectorAll('.barcode-item').forEach((item) => {
        JsBarcode(item, item.dataset.code, {
            format: 'CODE128',
            width: 1.4,
            height: 42,
            displayValue: false,
            margin: 0
        });
    });
</script>
</body>
</html>
