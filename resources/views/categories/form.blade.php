<form method="POST" action="{{ $action }}" class="panel">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Nama Kategori</label>
            <input name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $category->is_active ?? true))>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-teal" type="submit">Simpan</button>
    </div>
</form>
