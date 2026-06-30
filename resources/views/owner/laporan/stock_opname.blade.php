@extends('layouts.app')

@section('title', 'Laporan Stock Opname')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-print me-2"></i>Laporan Stock Opname</h2>
    <button onclick="window.print()" class="btn btn-success"><i class="fas fa-print"></i> Cetak</button>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-3"><input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}"></div>
                <div class="col-md-3"><input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}"></div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                    <a href="{{ route('owner.laporan.stock-opname') }}" class="btn btn-secondary"><i class="fas fa-sync"></i> Reset</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead><tr><th>No</th><th>Tanggal</th><th>Kode Barang</th><th>Data Barang</th><th>Stok Sistem</th><th>Stok Fisik</th><th>Selisih</th></tr></thead>
                <tbody>
                    @forelse($stockOpname as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_opname)->format('d/m/Y') }}</td>
                        <td>{{ $item->barang->kode_barang ?? '-' }}</td>
                        <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                        <td>{{ $item->stok_sistem }}</td>
                        <td>{{ $item->stok_fisik }}</td>
                        <td class="{{ $item->selisih > 0 ? 'text-success' : ($item->selisih < 0 ? 'text-danger' : '') }}">
                            {{ $item->selisih > 0 ? '+' : '' }}{{ $item->selisih }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>@media print{.sidebar,.top-navbar,.btn,.navbar{display:none!important}.main-content{margin-left:0!important;padding:20px!important}}</style>
@endsection