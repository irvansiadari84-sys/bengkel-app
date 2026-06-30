@extends('layouts.app')

@section('title', 'Laporan Stok Barang')

@push('styles')
<style>
    .table-sm th, .table-sm td {
        padding: 0.4rem 0.5rem;
        font-size: 0.85rem;
        vertical-align: middle;
    }
    .badge-sm {
        font-size: 9px;
        padding: 2px 6px;
    }
    tfoot td {
        font-weight: bold;
        background-color: #f8f9fa;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
    <div>
        <h2><i class="fas fa-print me-2"></i>Laporan Stok Barang</h2>
        <p class="text-muted mb-0">Rekap stok barang dengan periode tertentu (Masuk & Keluar)</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-success btn-sm">
            <i class="fas fa-print"></i> Cetak
        </button>
        <a href="{{ route('owner.laporan.stok-barang', ['export' => 'pdf'] + request()->all()) }}" class="btn btn-danger btn-sm" target="_blank">
            <i class="fas fa-file-pdf"></i> PDF
        </a>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- FORM FILTER PERIODE --}}
        <form method="GET" class="mb-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Dari Tanggal</label>
                    <input type="date" name="dari_tanggal" class="form-control form-control-sm" 
                           value="{{ request('dari_tanggal', date('Y-m-01')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Sampai Tanggal</label>
                    <input type="date" name="sampai_tanggal" class="form-control form-control-sm" 
                           value="{{ request('sampai_tanggal', date('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori ?? [] as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('owner.laporan.stok-barang') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- INFO PERIODE --}}
        <div class="alert alert-info py-1 px-3 small">
            <i class="fas fa-calendar-alt me-2"></i>
            Periode: <strong>{{ \Carbon\Carbon::parse($dariTanggal)->format('d/m/Y') }}</strong> 
            s.d <strong>{{ \Carbon\Carbon::parse($sampaiTanggal)->format('d/m/Y') }}</strong>
            <span class="badge bg-info ms-2">Rekap Stok</span>
        </div>

        {{-- TABEL REKAP STOK --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle table-sm">
                <thead class="table-light">
                    <tr>
                        <th width="35" class="text-center">No</th>
                        <th>Kode</th>
                        <th>Data Barang</th>
                        <th>Kategori</th>
                        <th class="text-center" width="80">Stok Awal</th>
                        <th class="text-center text-success" width="80">
                            <i class="fas fa-arrow-down"></i> Masuk
                        </th>
                        <th class="text-center text-danger" width="80">
                            <i class="fas fa-arrow-up"></i> Keluar
                        </th>
                        <th class="text-center text-primary" width="80">Stok Akhir</th>
                        <th class="text-center" width="80">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><code>{{ $item->kode_barang }}</code></td>
                        <td>
                            <span class="fw-semibold">{{ $item->nama_barang }}</span>
                            <br>
                            <small class="text-muted">{{ $item->satuan }}</small>
                        </td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td class="text-center fw-semibold">{{ $item->stok_awal }}</td>
                        <td class="text-center text-success fw-semibold">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                                +{{ $item->total_masuk }}
                            </span>
                        </td>
                        <td class="text-center text-danger fw-semibold">
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">
                                -{{ $item->total_keluar }}
                            </span>
                        </td>
                        <td class="text-center fw-bold {{ $item->stok <= $item->stok_minimum ? 'text-danger' : 'text-success' }}">
                            {{ $item->stok }}
                        </td>
                        <td class="text-center">
                            @if($item->stok <= 0)
                                <span class="badge bg-danger" style="font-size: 10px;">Habis</span>
                            @elseif($item->stok <= $item->stok_minimum)
                                <span class="badge bg-warning text-dark" style="font-size: 10px;">Menipis</span>
                            @else
                                <span class="badge bg-success" style="font-size: 10px;">Aman</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-box-open fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data barang</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end fw-bold">TOTAL</td>
                        <td class="text-center fw-bold">{{ $barang->sum('stok_awal') }}</td>
                        <td class="text-center text-success fw-bold">{{ $barang->sum('total_masuk') }}</td>
                        <td class="text-center text-danger fw-bold">{{ $barang->sum('total_keluar') }}</td>
                        <td class="text-center text-primary fw-bold">{{ $barang->sum('stok') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- TOTAL --}}
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
            <div>
                <small class="text-muted" style="font-size: 11px;">
                    Total: <span class="fw-bold">{{ $barang->count() }}</span> barang
                </small>
            </div>
            <div>
                <span class="badge bg-success me-1">
                    <i class="fas fa-arrow-down"></i> Masuk: {{ $barang->sum('total_masuk') }}
                </span>
                <span class="badge bg-danger me-1">
                    <i class="fas fa-arrow-up"></i> Keluar: {{ $barang->sum('total_keluar') }}
                </span>
                <span class="badge bg-primary">
                    <i class="fas fa-boxes"></i> Stok: {{ $barang->sum('stok') }}
                </span>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .sidebar, .top-navbar, .btn, .navbar, form {
            display: none !important;
        }
        .main-content {
            margin-left: 0 !important;
            padding: 20px !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .badge {
            border: 1px solid #000 !important;
        }
        .alert {
            border: 1px solid #000 !important;
            background: #f8f9fa !important;
        }
        .table-sm th, .table-sm td {
            padding: 0.3rem 0.4rem !important;
            font-size: 0.75rem !important;
        }
        tfoot {
            border-top: 2px solid #000 !important;
        }
        tfoot td {
            background: #f8f9fa !important;
        }
    }
</style>
@endsection