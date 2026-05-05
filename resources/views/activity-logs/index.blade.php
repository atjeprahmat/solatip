@extends('layouts.admin')

@section('title', 'Activity Log')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Activity Log</h1>
        <div class="text-muted">Audit aktivitas penting pengguna SOLATIP.</div>
    </div>
</div>

<form class="panel mb-3">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Module</label>
            <select name="module" class="form-select">
                <option value="">Semua module</option>
                @foreach($modules as $module)
                    <option value="{{ $module }}" @selected(request('module') === $module)>{{ $module }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Action</label>
            <select name="action" class="form-select">
                <option value="">Semua action</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">User</label>
            <select name="user_id" class="form-select">
                <option value="">Semua user</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-teal" type="submit">Filter</button>
            <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0" data-datatable>
            <thead>
            <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Module</th>
                <th>Action</th>
                <th>Subject</th>
                <th>IP</th>
                <th>Detail</th>
            </tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>
                        {{ $log->user?->name ?: 'System' }}
                        @if($log->user?->email)
                            <div class="small text-muted">{{ $log->user->email }}</div>
                        @endif
                    </td>
                    <td><span class="badge text-bg-secondary">{{ $log->module }}</span></td>
                    <td><span class="badge text-bg-info">{{ $log->action }}</span></td>
                    <td>
                        {{ class_basename((string) $log->subject_type) ?: '-' }}
                        @if($log->subject_id)
                            <div class="small text-muted">ID: {{ $log->subject_id }}</div>
                        @endif
                    </td>
                    <td>{{ $log->ip_address ?: '-' }}</td>
                    <td>
                        @if($log->properties)
                            <details>
                                <summary>Lihat</summary>
                                <pre class="activity-json">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </details>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-muted">Belum ada activity log.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
