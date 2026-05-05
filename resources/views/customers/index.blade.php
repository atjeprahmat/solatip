@extends('layouts.admin')

@section('title', 'Pelanggan')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Pelanggan</h1>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-teal">Tambah Pelanggan</a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0" data-datatable>
            <thead><tr><th>Nama</th><th>Telepon</th><th>Poin</th><th>Status</th><th class="text-end" data-sortable="false">Aksi</th></tr></thead>
            <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td><strong>{{ $customer->name }}</strong><div class="small text-muted">{{ $customer->email ?: '-' }}</div></td>
                    <td>{{ $customer->phone ?: '-' }}</td>
                    <td>{{ $customer->points }}</td>
                    <td><span class="badge {{ $customer->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.customers.edit', $customer) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pelanggan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Pelanggan belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
