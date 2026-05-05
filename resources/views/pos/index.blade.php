@extends('layouts.cashier')

@section('title', 'Kasir POS')

@section('content')
<div class="pos-grid">
    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0">Kasir POS</h1>
            <span class="badge text-bg-success">Siap Transaksi</span>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label class="form-label">Scan Barcode</label>
                <input id="barcodeInput" class="form-control form-control-lg" placeholder="Scan lalu Enter" autocomplete="off" autofocus>
                <div id="scanMessage" class="small mt-2 text-muted">Scanner barcode akan menambahkan item otomatis.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Cari Produk Cepat</label>
                <input id="productSearch" class="form-control form-control-lg" placeholder="Nama, kode, atau barcode" autocomplete="off">
                <div class="small mt-2 text-muted">Klik produk untuk tambah manual.</div>
            </div>
        </div>

        <div class="camera-scan-box mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>Scan Kamera</strong>
                    <div class="small text-muted">Opsional untuk perangkat dengan kamera. Scanner USB tetap prioritas.</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="startCameraButton">Mulai Kamera</button>
                    <button type="button" class="btn btn-sm btn-outline-danger" id="stopCameraButton" disabled>Stop</button>
                </div>
            </div>
            <div id="cameraReader" class="camera-reader d-none"></div>
            <div id="cameraMessage" class="small mt-2 text-muted">Kamera membutuhkan izin browser dan biasanya hanya aktif di localhost atau HTTPS.</div>
        </div>

        <div class="sync-box mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>Status Sinkronisasi</strong>
                    <div id="syncSummary" class="small text-muted">Belum ada transaksi offline.</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="syncNowButton">Sync Sekarang</button>
            </div>
            <div id="syncList" class="sync-list mt-2"></div>
        </div>

        <div id="productResults" class="product-buttons">
            @foreach($products as $product)
                <button class="btn btn-outline-secondary product-pick"
                    data-id="{{ $product->id }}"
                    data-code="{{ $product->code }}"
                    data-name="{{ $product->name }}"
                    data-barcode="{{ $product->barcode }}"
                    data-price="{{ $product->selling_price }}"
                    data-stock="{{ $product->stock }}">
                    <span>{{ $product->name }}</span>
                    <small>{{ $product->code }} | Rp {{ number_format($product->selling_price, 0, ',', '.') }} | Stok {{ $product->stock }}</small>
                </button>
            @endforeach
        </div>
    </section>

    <section class="panel">
        <form method="POST" action="{{ route('cashier.pos.checkout') }}" id="checkoutForm">
            @csrf
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Keranjang</h2>
                <button type="button" class="btn btn-sm btn-outline-danger" id="clearCart">Kosongkan</button>
            </div>

            <div class="table-responsive cart-table-wrap">
                <table class="table align-middle">
                    <thead><tr><th>Item</th><th>Qty</th><th>Diskon</th><th>Total</th><th></th></tr></thead>
                    <tbody id="cartRows">
                        <tr><td colspan="5" class="text-muted">Belum ada item.</td></tr>
                    </tbody>
                </table>
            </div>

            <div id="cartInputs"></div>

            <div class="summary-box">
                <div><span>Subtotal</span><strong id="subtotalText">Rp 0</strong></div>
                <div><span>Diskon Item</span><strong id="itemDiscountText">Rp 0</strong></div>
                <div>
                    <label for="discount">Diskon Global</label>
                    <input type="number" name="discount" id="discount" value="0" min="0" class="form-control">
                </div>
                <div><span>Total</span><strong id="grandTotalText">Rp 0</strong></div>
                <div>
                    <label for="paid_amount">Bayar</label>
                    <input type="number" name="paid_amount" id="paid_amount" value="0" min="0" class="form-control" required>
                </div>
                <div>
                    <label for="payment_method">Metode</label>
                    <select name="payment_method" id="payment_method" class="form-select">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                        <option value="qris">QRIS</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div><span>Kembalian</span><strong id="changeText">Rp 0</strong></div>
            </div>

            <button class="btn btn-teal btn-lg w-100 mt-3" id="payButton" disabled>Simpan Transaksi</button>
        </form>
    </section>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const scanUrl = @json(route('cashier.pos.scan'));
const searchUrl = @json(route('cashier.pos.search'));
const syncUrl = @json(route('cashier.sync.offline-sales'));
const csrfToken = @json(csrf_token());
const cart = new Map();
const OFFLINE_SALES_KEY = 'solatip.offline.sales';
const DEVICE_ID_KEY = 'solatip.device.id';
let html5QrCode = null;
let lastCameraScan = '';
let lastCameraScanAt = 0;
const rupiah = value => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);

function deviceId() {
    let id = localStorage.getItem(DEVICE_ID_KEY);
    if (!id) {
        id = crypto.randomUUID();
        localStorage.setItem(DEVICE_ID_KEY, id);
    }
    return id;
}

function offlineSales() {
    return JSON.parse(localStorage.getItem(OFFLINE_SALES_KEY) || '[]');
}

function saveOfflineSales(sales) {
    localStorage.setItem(OFFLINE_SALES_KEY, JSON.stringify(sales));
    renderSyncStatus();
}

function productFromButton(button) {
    return {
        id: Number(button.dataset.id),
        code: button.dataset.code,
        name: button.dataset.name,
        barcode: button.dataset.barcode,
        price: Number(button.dataset.price),
        stock: Number(button.dataset.stock),
    };
}

function addToCart(product) {
    const existing = cart.get(product.id) || {...product, quantity: 0, discount: 0};
    if (existing.quantity + 1 > product.stock) {
        setMessage(`Stok ${product.name} tidak cukup.`, true);
        return;
    }
    existing.quantity += 1;
    existing.stock = product.stock;
    cart.set(product.id, existing);
    setMessage(`${product.name} ditambahkan.`);
    renderCart();
}

function setMessage(message, danger = false) {
    const el = document.getElementById('scanMessage');
    el.textContent = message;
    el.className = `small mt-2 ${danger ? 'text-danger' : 'text-muted'}`;
}

function renderCart() {
    const rows = document.getElementById('cartRows');
    const inputs = document.getElementById('cartInputs');
    rows.innerHTML = '';
    inputs.innerHTML = '';
    let subtotalBeforeDiscount = 0;
    let itemDiscountTotal = 0;

    if (cart.size === 0) {
        rows.innerHTML = '<tr><td colspan="5" class="text-muted">Belum ada item.</td></tr>';
    }

    Array.from(cart.values()).forEach((item, index) => {
        const lineSubtotal = item.price * item.quantity;
        item.discount = Math.max(0, Math.min(Number(item.discount || 0), lineSubtotal));
        const lineTotal = lineSubtotal - item.discount;
        subtotalBeforeDiscount += lineSubtotal;
        itemDiscountTotal += item.discount;

        rows.insertAdjacentHTML('beforeend', `
            <tr>
                <td><strong>${item.name}</strong><div class="small text-muted">${item.code} | ${item.barcode}</div></td>
                <td><input type="number" min="1" max="${item.stock}" value="${item.quantity}" class="form-control qty-input cart-number" data-id="${item.id}"></td>
                <td><input type="number" min="0" max="${lineSubtotal}" value="${item.discount}" class="form-control discount-input cart-number" data-id="${item.id}"></td>
                <td>${rupiah(lineTotal)}</td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-item" data-id="${item.id}">Hapus</button></td>
            </tr>
        `);
        inputs.insertAdjacentHTML('beforeend', `
            <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            <input type="hidden" name="items[${index}][discount]" value="${item.discount}">
        `);
    });

    const subtotal = subtotalBeforeDiscount - itemDiscountTotal;
    const globalDiscount = Math.max(0, Math.min(Number(document.getElementById('discount').value || 0), subtotal));
    const paid = Number(document.getElementById('paid_amount').value || 0);
    const grandTotal = Math.max(0, subtotal - globalDiscount);

    document.getElementById('subtotalText').textContent = rupiah(subtotalBeforeDiscount);
    document.getElementById('itemDiscountText').textContent = rupiah(itemDiscountTotal);
    document.getElementById('grandTotalText').textContent = rupiah(grandTotal);
    document.getElementById('changeText').textContent = rupiah(Math.max(0, paid - grandTotal));
    document.getElementById('payButton').disabled = cart.size === 0 || paid < grandTotal;
}

function checkoutPayload() {
    return {
        client_reference: crypto.randomUUID(),
        device_id: deviceId(),
        created_at_client: new Date().toISOString(),
        items: Array.from(cart.values()).map(item => ({
            product_id: item.id,
            quantity: item.quantity,
            discount: item.discount || 0,
        })),
        discount: Number(document.getElementById('discount').value || 0),
        paid_amount: Number(document.getElementById('paid_amount').value || 0),
        payment_method: document.getElementById('payment_method').value,
        status: 'pending',
    };
}

function storeOfflineSale(payload) {
    const sales = offlineSales();
    sales.unshift(payload);
    saveOfflineSales(sales);
    cart.clear();
    renderCart();
    setMessage('Transaksi disimpan offline dan akan disinkronkan saat online.');
}

function renderSyncStatus() {
    const sales = offlineSales();
    const pending = sales.filter(sale => sale.status === 'pending').length;
    const failed = sales.filter(sale => sale.status === 'failed').length;
    const synced = sales.filter(sale => sale.status === 'synced').length;
    document.getElementById('syncSummary').textContent = `${pending} pending sync, ${synced} synced, ${failed} failed`;
    document.getElementById('syncList').innerHTML = sales.slice(0, 5).map(sale => `
        <div class="sync-row">
            <span>${sale.client_reference.slice(0, 8)}...</span>
            <strong class="sync-${sale.status}">${sale.status}</strong>
        </div>
    `).join('');
}

async function syncPendingSales() {
    if (!navigator.onLine) {
        setMessage('Masih offline. Transaksi belum bisa disinkronkan.', true);
        return;
    }

    const sales = offlineSales();

    for (const sale of sales.filter(item => item.status === 'pending' || item.status === 'failed')) {
        sale.status = 'pending';
        saveOfflineSales(sales);

        try {
            const response = await fetch(syncUrl, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json'},
                body: JSON.stringify(sale),
            });

            const result = await response.json();

            if (!response.ok) {
                sale.status = 'failed';
                sale.error = result.message || 'Sync gagal.';
                continue;
            }

            sale.status = 'synced';
            sale.sale_id = result.sale_id;
            sale.invoice_number = result.invoice_number;
            sale.synced_at = new Date().toISOString();
        } catch (error) {
            sale.status = 'failed';
            sale.error = 'Server tidak dapat dihubungi.';
        }

        saveOfflineSales(sales);
    }
}

function bindProductButtons(scope = document) {
    scope.querySelectorAll('.product-pick').forEach(button => {
        button.addEventListener('click', () => addToCart(productFromButton(button)));
    });
}

async function searchProducts(keyword) {
    const response = await fetch(`${searchUrl}?search=${encodeURIComponent(keyword)}`, {
        headers: {'Accept': 'application/json'}
    });

    const products = await response.json();
    const results = document.getElementById('productResults');
    results.innerHTML = products.map(product => `
        <button class="btn btn-outline-secondary product-pick"
            data-id="${product.id}"
            data-code="${product.code}"
            data-name="${product.name}"
            data-barcode="${product.barcode}"
            data-price="${product.price}"
            data-stock="${product.stock}">
            <span>${product.name}</span>
            <small>${product.code} | ${rupiah(product.price)} | Stok ${product.stock}</small>
        </button>
    `).join('') || '<div class="text-muted">Produk tidak ditemukan.</div>';
    bindProductButtons(results);
}

async function scanBarcode(barcode) {
    const response = await fetch(scanUrl, {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json'},
        body: JSON.stringify({barcode})
    });

    if (!response.ok) {
        setMessage(`Barcode ${barcode} tidak ditemukan.`, true);
        return false;
    }

    addToCart(await response.json());
    return true;
}

function setCameraMessage(message, danger = false) {
    const el = document.getElementById('cameraMessage');
    el.textContent = message;
    el.className = `small mt-2 ${danger ? 'text-danger' : 'text-muted'}`;
}

async function startCameraScanner() {
    const reader = document.getElementById('cameraReader');
    const startButton = document.getElementById('startCameraButton');
    const stopButton = document.getElementById('stopCameraButton');

    if (!window.Html5Qrcode || !navigator.mediaDevices?.getUserMedia) {
        setCameraMessage('Kamera tidak tersedia di browser ini. Gunakan scanner USB atau input manual.', true);
        return;
    }

    try {
        reader.classList.remove('d-none');
        html5QrCode = html5QrCode || new Html5Qrcode('cameraReader');

        await html5QrCode.start(
            {facingMode: 'environment'},
            {fps: 10, qrbox: {width: 240, height: 160}},
            async decodedText => {
                const now = Date.now();
                if (decodedText === lastCameraScan && now - lastCameraScanAt < 1500) {
                    return;
                }

                lastCameraScan = decodedText;
                lastCameraScanAt = now;
                setCameraMessage(`Barcode terbaca: ${decodedText}`);
                await scanBarcode(decodedText);
            }
        );

        startButton.disabled = true;
        stopButton.disabled = false;
        setCameraMessage('Kamera aktif. Arahkan barcode ke area scan.');
    } catch (error) {
        reader.classList.add('d-none');
        setCameraMessage('Kamera tidak bisa dibuka. Gunakan scanner USB atau input manual.', true);
    }
}

async function stopCameraScanner() {
    const reader = document.getElementById('cameraReader');
    const startButton = document.getElementById('startCameraButton');
    const stopButton = document.getElementById('stopCameraButton');

    if (html5QrCode?.isScanning) {
        await html5QrCode.stop();
    }

    reader.classList.add('d-none');
    startButton.disabled = false;
    stopButton.disabled = true;
    setCameraMessage('Kamera dihentikan.');
}

bindProductButtons();

document.getElementById('startCameraButton').addEventListener('click', startCameraScanner);
document.getElementById('stopCameraButton').addEventListener('click', stopCameraScanner);

document.getElementById('productSearch').addEventListener('input', event => {
    clearTimeout(window.productSearchTimer);
    window.productSearchTimer = setTimeout(() => searchProducts(event.target.value.trim()), 250);
});

document.getElementById('barcodeInput').addEventListener('keydown', async event => {
    if (event.key !== 'Enter') return;
    event.preventDefault();
    const barcode = event.target.value.trim();
    if (!barcode) return;

    await scanBarcode(barcode);
    event.target.value = '';
});

document.addEventListener('input', event => {
    if (event.target.classList.contains('qty-input')) {
        const item = cart.get(Number(event.target.dataset.id));
        item.quantity = Math.max(1, Math.min(Number(event.target.value), item.stock));
    }

    if (event.target.classList.contains('discount-input')) {
        const item = cart.get(Number(event.target.dataset.id));
        item.discount = Math.max(0, Number(event.target.value || 0));
    }

    renderCart();
});

document.addEventListener('click', event => {
    if (event.target.classList.contains('remove-item')) {
        cart.delete(Number(event.target.dataset.id));
        renderCart();
    }
});

document.getElementById('clearCart').addEventListener('click', () => {
    cart.clear();
    renderCart();
});

document.getElementById('checkoutForm').addEventListener('submit', event => {
    if (navigator.onLine) {
        const referenceInput = document.createElement('input');
        referenceInput.type = 'hidden';
        referenceInput.name = 'client_reference';
        referenceInput.value = crypto.randomUUID();
        event.target.appendChild(referenceInput);
        return;
    }

    event.preventDefault();

    if (cart.size === 0) {
        setMessage('Keranjang masih kosong.', true);
        return;
    }

    storeOfflineSale(checkoutPayload());
});

document.getElementById('syncNowButton').addEventListener('click', syncPendingSales);
window.addEventListener('online', syncPendingSales);

renderCart();
renderSyncStatus();
syncPendingSales();
</script>
@endsection
