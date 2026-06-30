@extends('layouts.app')

@section('title', 'Laporan Barang Masuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-print me-2"></i>Laporan Barang Masuk</h2>
    <div>
        <button onclick="window.print()" class="btn btn-success me-2">
            <i class="fas fa-print"></i> Cetak
        </button>
        <a href="{{ route('owner.laporan.barang-masuk', ['export' => 'pdf'] + request()->all()) }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf"></i> PDF
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        {{-- FORM FILTER TANGGAL --}}
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}">
                </div>
                <div class="col-md-2" style="padding-top: 28px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                    <a href="{{ route('owner.laporan.barang-masuk') }}" class="btn btn-secondary"><i class="fas fa-sync"></i> Reset</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Masuk</th>
                        <th>Kode Barang</th>
                        <th>Data Barang</th>
                        <th>Jumlah</th>
                        <th>Supplier</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangMasuk as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d/m/Y') }}</td>
                        <td>{{ $item->barang->kode_barang ?? '-' }}</td>
                        <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->barang->supplier->nama_supplier ?? '-' }}</td>
                        <td>{{ $item->user->username ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data barang masuk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <strong>Total Barang Masuk: </strong>
            <span class="badge bg-primary">{{ $barangMasuk->sum('jumlah') }}</span> item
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
    }
</style>
@endsection