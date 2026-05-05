<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        @if(\App\Support\StoreSettings::logoUrl())
            <img src="{{ \App\Support\StoreSettings::logoUrl() }}" alt="{{ \App\Support\StoreSettings::name() }}" class="store-logo-small mb-2">
        @endif
        <strong>{{ \App\Support\StoreSettings::name() }}</strong>
        <span>Admin Panel</span>
    </div>
    <div class="sidebar-title">Menu Utama</div>
    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 sidebar-icon"></i>Dashboard</a>
    <a class="sidebar-link {{ request()->routeIs('cashier.dashboard') ? 'active' : '' }}" href="{{ route('cashier.dashboard') }}"><i class="bi bi-person-workspace sidebar-icon"></i>Dashboard Kasir</a>
    <a class="sidebar-link {{ request()->routeIs('cashier.pos.*') ? 'active' : '' }}" href="{{ route('cashier.pos.index') }}"><i class="bi bi-receipt sidebar-icon"></i>Kasir POS</a>
    @if(auth()->user()->isAdmin())
        <div class="sidebar-title mt-3">Master Data</div>
        <a class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags sidebar-icon"></i>Kategori</a>
        <a class="sidebar-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}" href="{{ route('admin.suppliers.index') }}"><i class="bi bi-truck sidebar-icon"></i>Supplier</a>
        <a class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}"><i class="bi bi-people sidebar-icon"></i>Pelanggan</a>
        <a class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam sidebar-icon"></i>Produk</a>
        <a class="sidebar-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}" href="{{ route('admin.inventory.index') }}"><i class="bi bi-clipboard-data sidebar-icon"></i>Inventaris</a>
        <div class="sidebar-title mt-3">Laporan</div>
        <a class="sidebar-link {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}" href="{{ route('admin.reports.sales') }}"><i class="bi bi-graph-up-arrow sidebar-icon"></i>Penjualan</a>
        <a class="sidebar-link {{ request()->routeIs('admin.reports.products') ? 'active' : '' }}" href="{{ route('admin.reports.products') }}"><i class="bi bi-bar-chart sidebar-icon"></i>Per Produk</a>
        <a class="sidebar-link {{ request()->routeIs('admin.reports.stock') ? 'active' : '' }}" href="{{ route('admin.reports.stock') }}"><i class="bi bi-boxes sidebar-icon"></i>Stok</a>
        <div class="sidebar-title mt-3">Pegawai & Kasir</div>
        <a class="sidebar-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}" href="{{ route('admin.employees.index') }}"><i class="bi bi-person-badge sidebar-icon"></i>Pegawai</a>
        <a class="sidebar-link {{ request()->routeIs('admin.work-shifts.*') ? 'active' : '' }}" href="{{ route('admin.work-shifts.index') }}"><i class="bi bi-calendar2-week sidebar-icon"></i>Shift Pegawai</a>
        <div class="sidebar-title mt-3">Sistem</div>
        <a class="sidebar-link {{ request()->routeIs('admin.settings.store.*') ? 'active' : '' }}" href="{{ route('admin.settings.store.edit') }}"><i class="bi bi-gear sidebar-icon"></i>Pengaturan Toko</a>
        <a class="sidebar-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}" href="{{ route('admin.activity-logs.index') }}"><i class="bi bi-clock-history sidebar-icon"></i>Activity Log</a>
    @endif
</aside>
<div class="sidebar-backdrop" data-sidebar-close></div>
