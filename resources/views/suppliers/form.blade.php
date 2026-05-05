<form method="POST" action="{{ $action }}" class="panel">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama Supplier</label>
            <input name="name" value="{{ old('name', $supplier->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Contact Person</label>
            <input name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Telepon</label>
            <input name="phone" value="{{ old('phone', $supplier->phone) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="form-control">
        </div>
        <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <textarea name="address" rows="3" class="form-control">{{ old('address', $supplier->address) }}</textarea>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $supplier->is_active ?? true))>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-teal" type="submit">Simpan</button>
    </div>
</form>
