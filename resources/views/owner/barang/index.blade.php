@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-box me-2"></i>Data Barang</h2>
        <p class="text-muted mb-0">Daftar master data barang yang terdaftar di bengkel</p>
    </div>
    <div>
        <span class="badge bg-primary p-2">
            <i class="fas fa-list me-1"></i> Total: {{ $barang->total() ?? 0 }} Barang
        </span>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- PENCARIAN --}}
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama barang..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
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
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="{{ route('owner.barang.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- TABEL DATA BARANG --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle table-sm">
                <thead class="table-light">
                    <tr>
                        <th width="40">No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><code>{{ $item->kode_barang }}</code></td>
                        <td><span class="fw-semibold">{{ $item->nama_barang }}</span></td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>{{ $item->satuan }}</td>
                        <td>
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
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-box-open fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data barang</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $barang->firstItem() ?? 0 }} - {{ $barang->lastItem() ?? 0 }} 
                    dari total {{ $barang->total() ?? 0 }} data
                </small>
            </div>
            <div>
                {{ $barang->links() }}
            </div>
        </div>
    </div>
</div>
@endsection