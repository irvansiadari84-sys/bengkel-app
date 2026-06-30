@extends('layouts.app')

@section('title', 'Data Stok Barang')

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
    .progress-bar-custom {
        height: 8px;
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-database me-2"></i>Data Stok Barang</h2>
        <p class="text-muted mb-0">Pantau kondisi stok barang secara real-time</p>
    </div>
    <div>
        <span class="badge bg-primary p-2">
            <i class="fas fa-boxes me-1"></i> Total: {{ $stokBarang->total() ?? 0 }} Barang
        </span>
        @php
            $stokMenipis = $stokBarang->filter(function($item) {
                return $item->stok <= $item->stok_minimum && $item->stok > 0;
            })->count();
            $stokHabis = $stokBarang->filter(function($item) {
                return $item->stok <= 0;
            })->count();
        @endphp
        @if($stokMenipis > 0)
            <span class="badge bg-warning text-dark ms-1">
                ⚠️ Menipis: {{ $stokMenipis }}
            </span>
        @endif
        @if($stokHabis > 0)
            <span class="badge bg-danger ms-1">
                ❌ Habis: {{ $stokHabis }}
            </span>
        @endif
    </div>
</div>

{{-- STATISTIK CARD --}}
<div class="row mb-4">
    <div class="col-md-3 mb-2">
        <div class="card bg-success text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>TOTAL STOK</small>
                        <h3 class="mb-0">{{ $stokBarang->sum('stok') }}</h3>
                    </div>
                    <i class="fas fa-boxes fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card bg-success text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>STOK AMAN</small>
                        <h3 class="mb-0">{{ $stokBarang->filter(fn($item) => $item->stok > $item->stok_minimum)->count() }}</h3>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card bg-warning text-dark">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>STOK MENIPIS</small>
                        <h3 class="mb-0">{{ $stokMenipis }}</h3>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card bg-danger text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>STOK HABIS</small>
                        <h3 class="mb-0">{{ $stokHabis }}</h3>
                    </div>
                    <i class="fas fa-times-circle fa-2x opacity-50"></i>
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
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari kode/nama barang..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori ?? [] as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status_stok" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aman" {{ request('status_stok') == 'aman' ? 'selected' : '' }}>✅ Aman</option>
                        <option value="menipis" {{ request('status_stok') == 'menipis' ? 'selected' : '' }}>⚠️ Menipis</option>
                        <option value="habis" {{ request('status_stok') == 'habis' ? 'selected' : '' }}>❌ Habis</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.stok-barang.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TABEL STOK BARANG --}}
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="40">No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Stok</th>
                        <th>Stok Min</th>
                        <th>Progress</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokBarang as $item)
                    @php
                        $persen = $item->stok_minimum > 0 ? min(($item->stok / $item->stok_minimum) * 100, 100) : 0;
                        $warna = $item->stok <= 0 ? 'bg-danger' : ($persen <= 50 ? 'bg-danger' : ($persen <= 75 ? 'bg-warning' : 'bg-success'));
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><code>{{ $item->kode_barang }}</code></td>
                        <td>
                            <span class="fw-semibold">{{ $item->nama_barang }}</span>
                            <br>
                            <small class="text-muted">{{ $item->satuan }}</small>
                        </td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                        <td class="fw-bold {{ $item->stok <= $item->stok_minimum ? 'text-danger' : 'text-success' }}">
                            {{ $item->stok }}
                        </td>
                        <td>{{ $item->stok_minimum }}</td>
                        <td style="min-width: 120px;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 8px; background: #e9ecef; border-radius: 10px;">
                                    <div class="progress-bar {{ $warna }}" style="width: {{ $persen }}%; border-radius: 10px;"></div>
                                </div>
                                <small class="text-muted" style="font-size: 10px; min-width: 35px;">{{ round($persen) }}%</small>
                            </div>
                        </td>
                        <td>
                            @if($item->stok <= 0)
                                <span class="badge bg-danger">❌ Habis</span>
                            @elseif($item->stok <= $item->stok_minimum)
                                <span class="badge bg-warning text-dark">⚠️ Menipis</span>
                            @else
                                <span class="badge bg-success">✅ Aman</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-database fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data stok barang</p>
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
                    Menampilkan {{ $stokBarang->firstItem() ?? 0 }} - {{ $stokBarang->lastItem() ?? 0 }} 
                    dari total {{ $stokBarang->total() ?? 0 }} data
                </small>
            </div>
            <div>
                {{ $stokBarang->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection