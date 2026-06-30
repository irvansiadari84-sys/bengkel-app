@extends('layouts.app')

@section('title', 'Kategori Barang')

@push('styles')
<style>
    .pagination {
        margin-bottom: 0;
        --bs-pagination-padding-x: 0.5rem;
        --bs-pagination-padding-y: 0.25rem;
        --bs-pagination-font-size: 0.8rem;
    }
    .pagination .page-link {
        padding: 0.25rem 0.6rem;
        font-size: 0.8rem;
    }
    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-tags me-2"></i>Kategori Barang</h2>
        <p class="text-muted mb-0">Daftar kategori barang yang tersedia di bengkel</p>
    </div>
    <div>
        <span class="badge bg-primary p-2">
            <i class="fas fa-list me-1"></i> Total: {{ $kategori->total() ?? 0 }} Kategori
        </span>
        <span class="badge bg-secondary p-2 ms-1">
            <i class="fas fa-box me-1"></i> Total Barang: {{ $totalBarang ?? 0 }}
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
                        <input type="text" name="search" class="form-control" placeholder="Cari nama kategori..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="{{ route('owner.kategori.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
                <div class="col-md-6 text-end">
                    <span class="badge bg-success p-2">
                        <i class="fas fa-check-circle me-1"></i> Aktif: {{ $kategori->count() }}
                    </span>
                </div>
            </div>
        </form>

        {{-- KATEGORI CARD GRID --}}
        <div class="row">
            @forelse($kategori as $item)
            @php
                $jumlahBarang = $item->barang->count();
                $warna = $jumlahBarang > 0 ? 'primary' : 'secondary';
            @endphp
            <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body text-center">
                        {{-- ICON KATEGORI --}}
                        <div class="rounded-circle bg-{{ $warna }} bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 65px; height: 65px;">
                            <i class="fas fa-folder-open fa-2x text-{{ $warna }}"></i>
                        </div>
                        
                        {{-- NAMA KATEGORI --}}
                        <h5 class="fw-bold mb-2">{{ $item->nama_kategori }}</h5>
                        
                        {{-- JUMLAH BARANG --}}
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            @if($jumlahBarang > 0)
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <i class="fas fa-box me-1"></i> 
                                    {{ $jumlahBarang }} Barang
                                </span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-2">
                                    <i class="fas fa-box me-1"></i> 
                                    Kosong
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-center pb-3">
                        @if($jumlahBarang > 0)
                            @php
                                $suppliers = $item->barang->pluck('supplier')->filter()->unique('id')->take(2);
                            @endphp
                            @if($suppliers->count() > 0)
                                <small class="text-muted">
                                    <i class="fas fa-truck me-1"></i>
                                    {{ $suppliers->pluck('nama_supplier')->implode(', ') }}
                                    @php
                                        $totalSuppliers = $item->barang->pluck('supplier')->filter()->unique('id')->count();
                                    @endphp
                                    @if($totalSuppliers > 2)
                                        +{{ $totalSuppliers - 2 }} lagi
                                    @endif
                                </small>
                            @else
                                <small class="text-muted">Belum ada supplier</small>
                            @endif
                        @else
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Belum ada barang</small>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-4">
                    <i class="fas fa-folder-open fa-3x d-block text-muted mb-2"></i>
                    <p class="text-muted mb-0">Belum ada data kategori</p>
                    <small class="text-muted">Silakan tambahkan kategori melalui menu Admin</small>
                </div>
            </div>
            @endforelse
        </div>

        {{-- PAGINATION RAPI --}}
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
            <div>
                <small class="text-muted" style="font-size: 11px;">
                    Menampilkan {{ $kategori->firstItem() ?? 0 }} - {{ $kategori->lastItem() ?? 0 }} 
                    dari total {{ $kategori->total() ?? 0 }} data
                </small>
            </div>
            <div>
                {{ $kategori->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection