@extends('layouts.app')

@section('title', 'Barang Keluar')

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
        <h2><i class="fas fa-arrow-up me-2"></i>Barang Keluar</h2>
        <p class="text-muted mb-0">Kelola transaksi barang keluar dari bengkel</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-primary p-2 align-self-center">
            <i class="fas fa-boxes me-1"></i> Total: {{ $barangKeluar->total() ?? 0 }} Transaksi
        </span>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBarangKeluar">
            <i class="fas fa-plus"></i> Tambah Barang Keluar
        </button>
    </div>
</div>

{{-- STATISTIK CARD --}}
<div class="row mb-4">
    <div class="col-md-3 mb-2">
        <div class="card bg-danger text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>TOTAL TRANSAKSI</small>
                        <h3 class="mb-0">{{ $barangKeluar->total() ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-arrow-up fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card bg-warning text-white">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>TOTAL BARANG KELUAR</small>
                        <h3 class="mb-0">{{ $barangKeluar->sum('jumlah') }}</h3>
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
                    <a href="{{ route('admin.barang-keluar.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TABEL BARANG KELUAR --}}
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
                        <th>Tanggal Keluar</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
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
                        </td>
                        <td>
                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                <i class="fas fa-minus-circle me-1"></i> {{ $item->jumlah }}
                            </span>
                        </td>
                        <td>{{ $item->barang->satuan ?? '-' }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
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
                            <p class="text-muted mb-0">Belum ada data barang keluar</p>
                            <small class="text-muted">Klik tombol "Tambah Barang Keluar" untuk menambahkan</small>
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
                    Menampilkan {{ $barangKeluar->firstItem() ?? 0 }} - {{ $barangKeluar->lastItem() ?? 0 }} 
                    dari total {{ $barangKeluar->total() ?? 0 }} transaksi
                </small>
            </div>
            <div>
                {{ $barangKeluar->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH BARANG KELUAR --}}
<div class="modal fade" id="modalBarangKeluar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.barang-keluar.store') }}" id="formBarangKeluar">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-minus-circle me-2"></i>Tambah Barang Keluar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Barang <span class="text-danger">*</span></label>
                        <select name="id_barang" id="pilih_barang_keluar" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                            <option value="{{ $b->id }}" data-stok="{{ $b->stok }}" data-satuan="{{ $b->satuan }}">
                                {{ $b->kode_barang }} - {{ $b->nama_barang }} (Stok: {{ $b->stok }} {{ $b->satuan }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Keluar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" id="jumlah_keluar" class="form-control" min="1" required>
                        <small class="text-muted">Stok akan berkurang otomatis</small>
                        <div id="peringatan_stok" class="small text-danger mt-1"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Penjualan, Servis, Pemakaian internal, dll"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const pilihBarang = document.getElementById('pilih_barang_keluar');
    const jumlahKeluar = document.getElementById('jumlah_keluar');
    const peringatan = document.getElementById('peringatan_stok');
    let stokTersedia = 0;

    pilihBarang.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        stokTersedia = parseInt(selected.dataset.stok) || 0;
        const satuan = selected.dataset.satuan || '';
        
        if (stokTersedia === 0) {
            peringatan.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Stok habis! Tidak bisa melakukan transaksi keluar.';
            jumlahKeluar.disabled = true;
        } else {
            peringatan.innerHTML = '<i class="fas fa-info-circle"></i> Stok tersedia: ' + stokTersedia + ' ' + satuan;
            jumlahKeluar.disabled = false;
            jumlahKeluar.max = stokTersedia;
        }
    });

    document.getElementById('formBarangKeluar')?.addEventListener('submit', function(e) {
        const jumlah = parseInt(jumlahKeluar.value);
        if (jumlah < 1) {
            e.preventDefault();
            alert('Jumlah minimal 1');
        } else if (jumlah > stokTersedia) {
            e.preventDefault();
            alert('Jumlah melebihi stok yang tersedia! Stok: ' + stokTersedia);
        }
    });
</script>
@endpush
@endsection