<form method="POST" action="{{ $action }}" class="panel">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama Shift</label>
            <input name="name" value="{{ old('name', $workShift->name) }}" class="form-control" required>
            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Jam Mulai</label>
            <input type="time" name="start_time" value="{{ old('start_time', substr((string) $workShift->start_time, 0, 5)) }}" class="form-control" required>
            @error('start_time')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Jam Selesai</label>
            <input type="time" name="end_time" value="{{ old('end_time', substr((string) $workShift->end_time, 0, 5)) }}" class="form-control" required>
            @error('end_time')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-12">
            <label class="form-label">Catatan</label>
            <textarea name="notes" rows="3" class="form-control">{{ old('notes', $workShift->notes) }}</textarea>
            @error('notes')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_cross_day" value="1" id="is_cross_day" @checked(old('is_cross_day', $workShift->is_cross_day))>
                <label class="form-check-label" for="is_cross_day">Shift lintas hari</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $workShift->is_active ?? true))>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-teal" type="submit">Simpan</button>
        <a href="{{ route('admin.work-shifts.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
