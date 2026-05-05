@extends('layouts.admin')

@section('title', 'Pengaturan Toko')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Pengaturan Toko</h1>
        <div class="text-muted">Atur identitas toko, struk, mata uang, dan timezone aplikasi.</div>
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.store.update') }}" class="panel" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama Toko</label>
            <input name="store_name" value="{{ old('store_name', $setting->store_name) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Telepon</label>
            <input name="store_phone" value="{{ old('store_phone', $setting->store_phone) }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Mata Uang</label>
            <input name="currency" value="{{ old('currency', $setting->currency ?? 'IDR') }}" class="form-control" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Alamat Toko</label>
            <textarea name="store_address" rows="3" class="form-control">{{ old('store_address', $setting->store_address) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Logo Toko</label>
            <input type="file" name="store_logo" class="form-control" accept="image/png,image/jpeg,image/webp">
            @if($setting->logoUrl())
                <img src="{{ $setting->logoUrl() }}" alt="{{ $setting->store_name }}" class="store-logo-preview mt-2">
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label">Footer Struk</label>
            <input name="receipt_footer" value="{{ old('receipt_footer', $setting->receipt_footer) }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Ukuran Kertas Struk</label>
            <select name="receipt_paper_size" class="form-select" required>
                <option value="80" @selected(old('receipt_paper_size', $setting->receipt_paper_size ?? '80') === '80')>80mm</option>
                <option value="58" @selected(old('receipt_paper_size', $setting->receipt_paper_size ?? '80') === '58')>58mm</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Timezone</label>
            <select name="timezone" class="form-select" required>
                @foreach($timezones as $timezone)
                    <option value="{{ $timezone }}" @selected(old('timezone', $setting->timezone ?? 'Asia/Jakarta') === $timezone)>{{ $timezone }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="alert alert-info mt-4 mb-0">
        Nama toko dan logo dipakai di navbar/sidebar. Alamat, telepon, footer, dan ukuran kertas dipakai di struk thermal.
    </div>

    <div class="mt-4">
        <button class="btn btn-teal" type="submit">Simpan Pengaturan</button>
    </div>
</form>
@endsection
