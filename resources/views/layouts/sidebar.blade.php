<div class="sidebar-header">
    <i class="fas fa-boxes fa-2x"></i>
    <h4>Bengkel Maruli Motor</h4>
    <small>Sistem Persediaan Barang</small>
</div>

@php
    $stokMenipisCount = App\Models\Barang::whereRaw('stok <= stok_minimum')->where('stok', '>', 0)->count();
    $stokHabisCount = App\Models\Barang::where('stok', 0)->count();
@endphp

{{-- NOTIFIKASI STOK MENIPIS DI SIDEBAR --}}
@if($stokMenipisCount > 0 || $stokHabisCount > 0)
<div class="mx-3 mb-2">
    <div class="alert alert-warning py-2 px-3 mb-0" style="border-radius: 10px; font-size: 12px;">
        <i class="fas fa-exclamation-triangle me-1"></i>
        <strong>Stok</strong>
        @if($stokMenipisCount > 0)
            <span class="badge bg-warning text-dark ms-1">{{ $stokMenipisCount }} Menipis</span>
        @endif
        @if($stokHabisCount > 0)
            <span class="badge bg-danger ms-1">{{ $stokHabisCount }} Habis</span>
        @endif
    </div>
</div>
@endif

@if(Auth::user()->role == 'admin')
<ul class="nav flex-column mt-2">
    <li><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}" href="{{ route('admin.barang.index') }}"><i class="fas fa-box"></i> Data Barang</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}"><i class="fas fa-tags"></i> Kategori Barang</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}" href="{{ route('admin.supplier.index') }}"><i class="fas fa-truck"></i> Supplier</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.barang-masuk.*') ? 'active' : '' }}" href="{{ route('admin.barang-masuk.index') }}"><i class="fas fa-arrow-down"></i> Barang Masuk</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.barang-keluar.*') ? 'active' : '' }}" href="{{ route('admin.barang-keluar.index') }}"><i class="fas fa-arrow-up"></i> Barang Keluar</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.stock-opname.*') ? 'active' : '' }}" href="{{ route('admin.stock-opname.index') }}"><i class="fas fa-clipboard-list"></i> Stock Opname</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.stok-barang.*') ? 'active' : '' }}" href="{{ route('admin.stok-barang.index') }}"><i class="fas fa-database"></i> Data Stok Barang</a></li>
    <li class="mt-3"><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="nav-link w-100 text-start"><i class="fas fa-sign-out-alt"></i> Logout</button></form></li>
</ul>
@else
<ul class="nav flex-column mt-2">
    <li><a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.kelola-admin.*') ? 'active' : '' }}" href="{{ route('owner.kelola-admin.index') }}"><i class="fas fa-user-shield"></i> Kelola Admin</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.barang.*') ? 'active' : '' }}" href="{{ route('owner.barang.index') }}"><i class="fas fa-box"></i> Data Barang</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.kategori.*') ? 'active' : '' }}" href="{{ route('owner.kategori.index') }}"><i class="fas fa-tags"></i> Kategori Barang</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.supplier.*') ? 'active' : '' }}" href="{{ route('owner.supplier.index') }}"><i class="fas fa-truck"></i> Supplier</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.stok-barang.*') ? 'active' : '' }}" href="{{ route('owner.stok-barang.index') }}"><i class="fas fa-database"></i> Data Stok Barang</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.barang-masuk.*') ? 'active' : '' }}" href="{{ route('owner.barang-masuk.index') }}"><i class="fas fa-arrow-down"></i> Barang Masuk</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.barang-keluar.*') ? 'active' : '' }}" href="{{ route('owner.barang-keluar.index') }}"><i class="fas fa-arrow-up"></i> Barang Keluar</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.stock-opname.*') ? 'active' : '' }}" href="{{ route('owner.stock-opname.index') }}"><i class="fas fa-clipboard-list"></i> Stock Opname</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}" href="{{ route('owner.laporan.stok-barang') }}"><i class="fas fa-chart-line"></i> Laporan</a></li>
    <li><a class="nav-link {{ request()->routeIs('owner.riwayat-aktivitas') ? 'active' : '' }}" href="{{ route('owner.riwayat-aktivitas') }}"><i class="fas fa-history"></i> Riwayat Aktivitas</a></li>
    <li class="mt-3"><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="nav-link w-100 text-start"><i class="fas fa-sign-out-alt"></i> Logout</button></form></li>
</ul>
@endif