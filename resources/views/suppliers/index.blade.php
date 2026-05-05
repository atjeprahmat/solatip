@extends('layouts.admin')

@section('title', 'Supplier')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Supplier</h1>
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-teal">Tambah Supplier</a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0" data-datatable>
            <thead><tr><th>Nama</th><th>Kontak</th><th>Telepon</th><th>Status</th><th class="text-end" data-sortable="false">Aksi</th></tr></thead>
            <tbody>
            @forelse($suppliers as $supplier)
                <tr>
                    <td><strong>{{ $supplier->name }}</strong><div class="small text-muted">{{ $supplier->email ?: '-' }}</div></td>
                    <td>{{ $supplier->contact_person ?: '-' }}</td>
                    <td>{{ $supplier->phone ?: '-' }}</td>
                    <td><span class="badge {{ $supplier->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $supplier->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.suppliers.edit', $supplier) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus supplier ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Supplier belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
