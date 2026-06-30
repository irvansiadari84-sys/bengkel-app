@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-box me-2"></i>Data Barang</h2>
        <p class="text-muted mb-0">Kelola master data barang yang tersedia di bengkel</p>
    </div>
    <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Barang
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- FORM PENCARIAN & FILTER --}}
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
                        @foreach($kategori as $kat)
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
                    <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
                <div class="col-md-3 text-end">
                    <span class="badge bg-primary p-2">
                        <i class="fas fa-list me-1"></i> Total: {{ $barang->total() ?? 0 }} Barang
                    </span>
                </div>
            </div>
        </form>

        {{-- TABEL BARANG --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle table-sm">
                <thead class="table-light">
                    <tr>
                        <th width="40">No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Stok Min</th>
                        <th width="100">Aksi</th>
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
                        <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                        <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td class="fw-bold {{ $item->stok <= $item->stok_minimum ? 'text-danger' : 'text-success' }}">
                            {{ $item->stok }}
                        </td>
                        <td>{{ $item->stok_minimum }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.barang.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.barang.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus barang {{ $item->nama_barang }}?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4">
                            <i class="fas fa-box-open fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data barang</p>
                            <small class="text-muted">Klik tombol "Tambah Barang" untuk menambahkan</small>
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