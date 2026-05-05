<form class="panel mb-3">
    <div class="row g-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label">Periode</label>
            <select name="period" class="form-select">
                <option value="daily" @selected(($filters['period'] ?? 'daily') === 'daily')>Harian</option>
                <option value="weekly" @selected(($filters['period'] ?? '') === 'weekly')>Mingguan</option>
                <option value="monthly" @selected(($filters['period'] ?? '') === 'monthly')>Bulanan</option>
                <option value="custom" @selected(($filters['period'] ?? '') === 'custom')>Custom</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Tanggal Acuan</label>
            <input type="date" name="date" value="{{ $filters['date'] ?? now()->toDateString() }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Dari</label>
            <input type="date" name="start_date" value="{{ $filters['start_date'] ?? $startDate->toDateString() }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Sampai</label>
            <input type="date" name="end_date" value="{{ $filters['end_date'] ?? $endDate->toDateString() }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Kasir</label>
            <select name="cashier_id" class="form-select">
                <option value="">Semua kasir</option>
                @foreach($cashiers as $cashier)
                    <option value="{{ $cashier->id }}" @selected(($filters['cashier_id'] ?? '') == $cashier->id)>{{ $cashier->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Pembayaran</label>
            <select name="payment_method" class="form-select">
                <option value="">Semua metode</option>
                @foreach(['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'lainnya' => 'Lainnya'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['payment_method'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 d-flex flex-wrap gap-2">
            <button class="btn btn-teal" type="submit">Terapkan Filter</button>
            <a class="btn btn-outline-secondary" href="{{ url()->current() }}">Reset</a>
            @if(request()->routeIs('admin.reports.sales'))
                <a class="btn btn-outline-secondary" href="{{ route('admin.reports.sales.export', request()->query()) }}">Export CSV/Excel</a>
                <button class="btn btn-outline-secondary" type="button" onclick="window.print()">Cetak PDF</button>
            @endif
        </div>
    </div>
</form>
