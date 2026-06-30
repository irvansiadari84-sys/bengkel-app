@extends('layouts.app')

@section('title', 'Barang Masuk')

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
        <h2><i class="fas fa-arrow-down me-2"></i>Barang Masuk</h2>
        <p class="text-muted mb-0">Kelola transaksi barang masuk ke bengkel</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-primary p-2 align-self-center">
            <i class="fas fa-boxes me-1"></i> Total: {{ $barangMasuk->total() ?? 0 }} Transaksi
        </span>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBarangMasuk">
            <i class="fas fa-plus"></i> Tambah Barang Masuk
        </button>
    </div>
</div>

{{-- STATISTIK CARD --}}
<div class="row mb-4">
    <div class="col-md-3 mb-2">
        <div class="card bg-success text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>TOTAL TRANSAKSI</small>
                        <h3 class="mb-0">{{ $barangMasuk->total() ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-arrow-down fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card bg-info text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>TOTAL BARANG MASUK</small>
                        <h3 class="mb-0">{{ $barangMasuk->sum('jumlah') }}</h3>
                    </div>
                    <i class="fas fa-box fa-2x opacity-50"></i>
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
                    <a href="{{ route('admin.barang-masuk.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TABEL BARANG MASUK --}}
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
                        <th>Tanggal Masuk</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Supplier</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangMasuk as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <span class="fw-semibold">{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d/m/Y') }}</span>
                        </td>
                        <td><code>{{ $item->barang->kode_barang ?? '-' }}</code></td>
                        <td>
                            <span class="fw-semibold">{{ $item->barang->nama_barang ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge bg-success rounded-pill px-3 py-2">
                                <i class="fas fa-plus-circle me-1"></i> {{ $item->jumlah }}
                            </span>
                        </td>
                        <td>{{ $item->barang->satuan ?? '-' }}</td>
                        <td>{{ $item->barang->supplier->nama_supplier ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info">
                                <i class="fas fa-user me-1"></i> {{ $item->user->username ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data barang masuk</p>
                            <small class="text-muted">Klik tombol "Tambah Barang Masuk" untuk menambahkan</small>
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
                    Menampilkan {{ $barangMasuk->firstItem() ?? 0 }} - {{ $barangMasuk->lastItem() ?? 0 }} 
                    dari total {{ $barangMasuk->total() ?? 0 }} transaksi
                </small>
            </div>
            <div>
                {{ $barangMasuk->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH BARANG MASUK --}}
<div class="modal fade" id="modalBarangMasuk" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.barang-masuk.store') }}" id="formBarangMasuk">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Tambah Barang Masuk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Data Barang <span class="text-danger">*</span></label>
                        <select name="id_barang" class="form-select" required>
                            <option value="">-- Data Barang --</option>
                            @foreach($barang as $b)
                            <option value="{{ $b->id }}">
                                {{ $b->kode_barang }} - {{ $b->nama_barang }} (Stok: {{ $b->stok }} {{ $b->satuan }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                        <small class="text-muted">Stok akan bertambah otomatis</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Pembelian dari supplier, Transfer gudang, dll"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('formBarangMasuk')?.addEventListener('submit', function(e) {
        const jumlah = document.querySelector('input[name="jumlah"]').value;
        if (jumlah < 1) {
            e.preventDefault();
            alert('Jumlah minimal 1');
        }
    });
</script>
@endpush
@endsection