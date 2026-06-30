@extends('layouts.app')

@section('title', 'Monitoring Stock Opname')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-clipboard-list me-2"></i>Monitoring Stock Opname</h2>
        <p class="text-muted mb-0">Pantau semua hasil stock opname yang telah dilakukan</p>
    </div>
    <div>
        <span class="badge bg-primary p-2">
            <i class="fas fa-boxes me-1"></i> Total: {{ $stockOpname->total() ?? 0 }} Opname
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
                    <a href="{{ route('owner.stock-opname.index') }}" class="btn btn-secondary"><i class="fas fa-sync"></i> Reset</a>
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
                        <th>Tanggal Opname</th>
                        <th>Kode Barang</th>
                        <th>Data Barang</th>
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
                            @php
                                $selisih = $item->selisih;
                            @endphp
                            @if($selisih > 0)
                                <span class="badge bg-success">
                                    <i class="fas fa-arrow-up me-1"></i> +{{ $selisih }}
                                </span>
                            @elseif($selisih < 0)
                                <span class="badge bg-danger">
                                    <i class="fas fa-arrow-down me-1"></i> {{ $selisih }}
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
                            <small class="text-muted">Silakan lakukan stock opname melalui menu Admin</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $stockOpname->firstItem() ?? 0 }} - {{ $stockOpname->lastItem() ?? 0 }} 
                    dari total {{ $stockOpname->total() ?? 0 }} data
                </small>
                @php
                    $totalSelisih = $stockOpname->sum('selisih');
                @endphp
                <div class="mt-1">
                    @if($totalSelisih > 0)
                        <span class="badge bg-success">
                            <i class="fas fa-arrow-up me-1"></i> Total Selisih: +{{ $totalSelisih }}
                        </span>
                    @elseif($totalSelisih < 0)
                        <span class="badge bg-danger">
                            <i class="fas fa-arrow-down me-1"></i> Total Selisih: {{ $totalSelisih }}
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            <i class="fas fa-minus me-1"></i> Total Selisih: 0
                        </span>
                    @endif
                </div>
            </div>
            <div>
                {{ $stockOpname->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection