@extends('layouts.app')

@section('title', 'Monitoring Barang Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-arrow-up me-2"></i>Monitoring Barang Keluar</h2>
        <p class="text-muted mb-0">Pantau semua transaksi barang keluar dari bengkel</p>
    </div>
    <div>
        <span class="badge bg-primary p-2">
            <i class="fas fa-boxes me-1"></i> Total: {{ $barangKeluar->total() ?? 0 }} Transaksi
        </span>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <form method="GET" class="mb-3">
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
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                    <a href="{{ route('owner.barang-keluar.index') }}" class="btn btn-secondary"><i class="fas fa-sync"></i> Reset</a>
                </div>
            </div>
        </form>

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
                        <th>Tanggal Keluar</th>
                        <th>Kode Barang</th>
                        <th>Data Barang</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangKeluar as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <span class="fw-semibold">{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d/m/Y') }}</span>
                        </td>
                        <td><code>{{ $item->barang->kode_barang ?? '-' }}</code></td>
                        <td>
                            <span class="fw-semibold">{{ $item->barang->nama_barang ?? '-' }}</span>
                            <br>
                            <small class="text-muted">{{ $item->barang->satuan ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                <i class="fas fa-minus-circle me-1"></i> {{ $item->jumlah }}
                            </span>
                        </td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info">
                                <i class="fas fa-user me-1"></i> {{ $item->user->username ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data barang keluar</p>
                            <small class="text-muted">Silakan tambahkan transaksi barang keluar melalui menu Admin</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $barangKeluar->firstItem() ?? 0 }} - {{ $barangKeluar->lastItem() ?? 0 }} 
                    dari total {{ $barangKeluar->total() ?? 0 }} transaksi
                </small>
                <div class="mt-1">
                    <span class="badge bg-danger">
                        <i class="fas fa-arrow-up me-1"></i> Total Keluar: {{ $barangKeluar->sum('jumlah') }} item
                    </span>
                </div>
            </div>
            <div>
                {{ $barangKeluar->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection