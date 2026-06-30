@extends('layouts.app')

@section('title', 'Stock Opname')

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
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-clipboard-list me-2"></i>Stock Opname</h2>
        <p class="text-muted mb-0">Kelola data stock opname untuk mencocokkan stok fisik dengan sistem</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-primary p-2 align-self-center">
            <i class="fas fa-boxes me-1"></i> Total: {{ $stockOpname->total() ?? 0 }} Opname
        </span>
        <a href="{{ route('admin.stock-opname.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Lakukan Opname
        </a>
    </div>
</div>

{{-- STATISTIK CARD --}}
<div class="row mb-4">
    <div class="col-md-3 mb-2">
        <div class="card bg-primary text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>TOTAL OPNAME</small>
                        <h3 class="mb-0">{{ $stockOpname->total() ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-clipboard-list fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    @php
        $totalSelisih = $stockOpname->sum('selisih');
    @endphp
    <div class="col-md-3 mb-2">
        <div class="card {{ $totalSelisih > 0 ? 'bg-success' : ($totalSelisih < 0 ? 'bg-danger' : 'bg-secondary') }} text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>TOTAL SELISIH</small>
                        <h3 class="mb-0">{{ $totalSelisih > 0 ? '+' : '' }}{{ $totalSelisih }}</h3>
                    </div>
                    <i class="fas fa-calculator fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- FORM PENCARIAN & FILTER --}}
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-2">
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                        <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}" placeholder="Dari">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                        <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}" placeholder="Sampai">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari kode/nama barang..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.stock-opname.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TABEL STOCK OPNAME --}}
<div class="card shadow">
    <div class="card-body">
        @if(request('dari_tanggal') || request('sampai_tanggal'))
        <div class="alert alert-info py-2">
            <i class="fas fa-info-circle me-2"></i>
            Periode: <strong>{{ request('dari_tanggal') ? \Carbon\Carbon::parse(request('dari_tanggal'))->format('d/m/Y') : 'Awal' }}</strong> 
            s.d <strong>{{ request('sampai_tanggal') ? \Carbon\Carbon::parse(request('sampai_tanggal'))->format('d/m/Y') : 'Sekarang' }}</strong>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="40">No</th>
                        <th>Tanggal Opname</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Stok Sistem</th>
                        <th>Stok Fisik</th>
                        <th>Selisih</th>
                        <th>Keterangan</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockOpname as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <span class="fw-semibold">{{ \Carbon\Carbon::parse($item->tanggal_opname)->format('d/m/Y') }}</span>
                        </td>
                        <td><code>{{ $item->barang->kode_barang ?? '-' }}</code></td>
                        <td>
                            <span class="fw-semibold">{{ $item->barang->nama_barang ?? '-' }}</span>
                            <br>
                            <small class="text-muted">{{ $item->barang->satuan ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $item->stok_sistem }}</span>
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $item->stok_fisik }}</span>
                        </td>
                        <td>
                            @if($item->selisih > 0)
                                <span class="badge bg-success">
                                    <i class="fas fa-arrow-up me-1"></i> +{{ $item->selisih }}
                                </span>
                            @elseif($item->selisih < 0)
                                <span class="badge bg-danger">
                                    <i class="fas fa-arrow-down me-1"></i> {{ $item->selisih }}
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-minus me-1"></i> 0
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($item->keterangan)
                                <span class="text-muted small">{{ $item->keterangan }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">
                                <i class="fas fa-user me-1"></i> {{ $item->user->username ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data stock opname</p>
                            <small class="text-muted">Klik tombol "Lakukan Opname" untuk memulai</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
            <div>
                <small class="text-muted" style="font-size: 11px;">
                    Menampilkan {{ $stockOpname->firstItem() ?? 0 }} - {{ $stockOpname->lastItem() ?? 0 }} 
                    dari total {{ $stockOpname->total() ?? 0 }} data
                </small>
            </div>
            <div>
                {{ $stockOpname->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection