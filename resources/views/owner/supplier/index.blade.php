@extends('layouts.app')

@section('title', 'Monitoring Supplier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-truck me-2"></i>Monitoring Supplier</h2>
        <p class="text-muted mb-0">Pantau semua supplier yang bekerja sama dengan bengkel</p>
    </div>
    <div>
        <span class="badge bg-primary p-2">
            <i class="fas fa-building me-1"></i> Total: {{ $supplier->total() ?? 0 }} Supplier
        </span>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- FORM PENCARIAN --}}
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari kode, nama, atau telepon supplier..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="{{ route('owner.supplier.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
                <div class="col-md-6 text-end">
                    <span class="badge bg-secondary p-2">
                        <i class="fas fa-box me-1"></i> Total Barang: {{ $supplier->sum(function($sup) { return $sup->barang->count(); }) ?? 0 }}
                    </span>
                </div>
            </div>
        </form>

        {{-- SUPPLIER CARD GRID --}}
        <div class="row">
            @forelse($supplier as $item)
            <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            {{-- ICON & NAMA --}}
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center me-3" 
                                     style="width: 55px; height: 55px; flex-shrink: 0;">
                                    <i class="fas fa-building fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0">{{ $item->nama_supplier }}</h5>
                                    <small class="text-muted">
                                        <code>{{ $item->kode_supplier }}</code>
                                    </small>
                                </div>
                            </div>
                            {{-- JUMLAH BARANG --}}
                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                <i class="fas fa-box me-1"></i> {{ $item->barang->count() }} Barang
                            </span>
                        </div>

                        <hr>

                        {{-- DETAIL SUPPLIER --}}
                        <div class="row g-2 mt-2">
                            @if($item->alamat)
                            <div class="col-12">
                                <small class="text-muted d-flex align-items-start">
                                    <i class="fas fa-map-pin me-2 text-primary" style="width: 16px;"></i>
                                    <span>{{ $item->alamat }}</span>
                                </small>
                            </div>
                            @endif
                            @if($item->telepon)
                            <div class="col-6">
                                <small class="text-muted d-flex align-items-center">
                                    <i class="fas fa-phone me-2 text-success" style="width: 16px;"></i>
                                    <span>{{ $item->telepon }}</span>
                                </small>
                            </div>
                            @endif
                            @if($item->email)
                            <div class="col-6">
                                <small class="text-muted d-flex align-items-center">
                                    <i class="fas fa-envelope me-2 text-info" style="width: 16px;"></i>
                                    <span>{{ $item->email }}</span>
                                </small>
                            </div>
                            @endif
                            @if($item->nama_pic)
                            <div class="col-12">
                                <small class="text-muted d-flex align-items-center">
                                    <i class="fas fa-user-tie me-2 text-warning" style="width: 16px;"></i>
                                    <span>PIC: <strong>{{ $item->nama_pic }}</strong></span>
                                </small>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        {{-- DAFTAR BARANG SINGKAT --}}
                        @if($item->barang->count() > 0)
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($item->barang->take(3) as $barang)
                                    <span class="badge bg-light text-dark border">
                                        {{ $barang->nama_barang }}
                                    </span>
                                @endforeach
                                @if($item->barang->count() > 3)
                                    <span class="badge bg-secondary">
                                        +{{ $item->barang->count() - 3 }} lagi
                                    </span>
                                @endif
                            </div>
                        @else
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Belum ada barang dari supplier ini</small>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-4">
                    <i class="fas fa-truck fa-3x d-block text-muted mb-2"></i>
                    <p class="text-muted mb-0">Belum ada data supplier</p>
                    <small class="text-muted">Silakan tambahkan supplier melalui menu Admin</small>
                </div>
            </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $supplier->firstItem() ?? 0 }} - {{ $supplier->lastItem() ?? 0 }} 
                    dari total {{ $supplier->total() ?? 0 }} data
                </small>
            </div>
            <div>
                {{ $supplier->links() }}
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
</style>
@endsection