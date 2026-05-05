@php
    $hasLogin = old('has_login', $employee->user ? '1' : '0') == '1';
    $loginActive = old('login_is_active', $employee->user?->is_active ?? true);
    $hiredAtValue = $employee->hired_at instanceof \Carbon\CarbonInterface ? $employee->hired_at->format('Y-m-d') : $employee->hired_at;
@endphp

<form method="POST" action="{{ $action }}" class="panel">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Kode Pegawai</label>
            <input name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" class="form-control" required>
            @error('employee_code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-8">
            <label class="form-label">Nama Pegawai</label>
            <input name="name" value="{{ old('name', $employee->name) }}" class="form-control" required>
            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Jabatan</label>
            <select name="position" class="form-select" required>
                @foreach(['staff' => 'Staff', 'kasir' => 'Kasir', 'staff gudang' => 'Staff Gudang', 'admin' => 'Admin'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('position', $employee->position) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('position')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Status Pegawai</label>
            <select name="status" class="form-select" required>
                <option value="aktif" @selected(old('status', $employee->status) === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $employee->status) === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="hired_at" value="{{ old('hired_at', $hiredAtValue) }}" class="form-control">
            @error('hired_at')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Telepon</label>
            <input name="phone" value="{{ old('phone', $employee->phone) }}" class="form-control">
            @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-8">
            <label class="form-label">Email Pegawai</label>
            <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="form-control">
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <textarea name="address" rows="3" class="form-control">{{ old('address', $employee->address) }}</textarea>
            @error('address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-12">
            <label class="form-label">Catatan</label>
            <textarea name="notes" rows="2" class="form-control">{{ old('notes', $employee->notes) }}</textarea>
            @error('notes')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-1">Akun Login Kasir</h2>
            <div class="text-muted small">Aktifkan untuk pegawai yang perlu masuk ke dashboard kasir dan POS.</div>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="has_login" value="1" id="has_login" @checked($hasLogin)>
            <label class="form-check-label" for="has_login">Punya login</label>
        </div>
        @error('has_login')<div class="text-danger small w-100">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Email Login</label>
            <input type="email" name="login_email" value="{{ old('login_email', $employee->user?->email) }}" class="form-control">
            @error('login_email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Status User Login</label>
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="login_is_active" value="1" id="login_is_active" @checked($loginActive)>
                <label class="form-check-label" for="login_is_active">Aktif</label>
            </div>
            @error('login_is_active')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Password Login</label>
            <input type="password" name="login_password" class="form-control" autocomplete="new-password">
            <div class="form-text">{{ $method === 'POST' ? 'Minimal 8 karakter.' : 'Kosongkan jika tidak ingin mengubah password.' }}</div>
            @error('login_password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="login_password_confirmation" class="form-control" autocomplete="new-password">
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-teal" type="submit">Simpan</button>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
