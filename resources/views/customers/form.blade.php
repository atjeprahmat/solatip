<form method="POST" action="{{ $action }}" class="panel">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama Pelanggan</label>
            <input name="name" value="{{ old('name', $customer->name) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Telepon</label>
            <input name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Poin</label>
            <input type="number" min="0" name="points" value="{{ old('points', $customer->points ?? 0) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control">
        </div>
        <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <textarea name="address" rows="3" class="form-control">{{ old('address', $customer->address) }}</textarea>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $customer->is_active ?? true))>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-teal" type="submit">Simpan</button>
    </div>
</form>
