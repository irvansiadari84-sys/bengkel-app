@extends('layouts.app')

@section('title', 'Supplier')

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
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    .supplier-icon {
        transition: all 0.3s ease;
    }
    .hover-card:hover .supplier-icon {
        transform: scale(1.1);
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-truck me-2"></i>Data Supplier</h2>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-primary p-2 align-self-center">
            <i class="fas fa-list me-1"></i> Total: {{ $supplier->total() ?? 0 }} Supplier
        </span>
        <a href="{{ route('admin.supplier.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Supplier
        </a>
    </div>
</div>

{{-- FORM PENCARIAN --}}
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-2">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari kode, nama, atau telepon supplier..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.supplier.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
                <div class="col-md-3 text-end">
                    <span class="badge bg-success p-2">
                        <i class="fas fa-check-circle me-1"></i> Aktif: {{ $supplier->filter(fn($s) => $s->barang->count() > 0)->count() }}
                    </span>
                    <span class="badge bg-secondary p-2 ms-1">
                        <i class="fas fa-times-circle me-1"></i> Tidak Aktif: {{ $supplier->filter(fn($s) => $s->barang->count() == 0)->count() }}
                    </span>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- SUPPLIER CARD GRID --}}
<div class="row">
    @forelse($supplier as $item)
    @php
        $jumlahBarang = $item->barang->count();
        $isActive = $jumlahBarang > 0;
        $warnaIcon = match($item->nama_supplier) {
            'PT Astra Otoparts Tbk' => 'primary',
            'CV Federal Motor' => 'success',
            'UD Sumber Jaya Motor' => 'warning',
            default => 'info'
        };
        $listBarang = $item->barang->take(3)->pluck('nama_barang')->implode(', ');
        $totalBarang = $item->barang->count();
    @endphp
    <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
        <div class="card h-100 shadow-sm border-0 hover-card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-{{ $warnaIcon }} bg-opacity-10 d-flex align-items-center justify-content-center me-3 supplier-icon" 
                             style="width: 55px; height: 55px; flex-shrink: 0;">
                            <i class="fas fa-building fa-2x text-{{ $warnaIcon }}"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">{{ $item->nama_supplier }}</h5>
                            <small class="text-muted">
                                <code>{{ $item->kode_supplier }}</code>
                            </small>
                        </div>
                    </div>
                    {{-- BADGE STATUS --}}
                    @if($isActive)
                        <span class="badge bg-success rounded-pill px-3 py-2">
                            <i class="fas fa-check-circle me-1"></i> Aktif
                        </span>
                    @else
                        <span class="badge bg-secondary rounded-pill px-3 py-2">
                            <i class="fas fa-times-circle me-1"></i> Tidak Aktif
                        </span>
                    @endif
                </div>

                <hr>

                <div class="row g-2 mt-1">
                    @if($item->alamat)
                    <div class="col-12">
                        <small class="text-muted d-flex align-items-start">
                            <i class="fas fa-map-pin me-2 text-primary" style="width: 16px; margin-top: 2px;"></i>
                            <span>{{ $item->alamat }}</span>
                        </small>
                    </div>
                    @endif
                    @if($item->telepon)
                    <div class="col-6">
                        <small class="text-muted d-flex align-items-center">
                            <i class="fas fa-phone me-2 text-success" style="width: 16px;"></i>
                            <span>{{ $item->telepon }}</span>
                        </small>
                    </div>
                    @endif
                    @if($item->email)
                    <div class="col-6">
                        <small class="text-muted d-flex align-items-center">
                            <i class="fas fa-envelope me-2 text-info" style="width: 16px;"></i>
                            <span>{{ Str::limit($item->email, 20) }}</span>
                        </small>
                    </div>
                    @endif
                </div>

                {{-- INFO JUMLAH BARANG DETAIL --}}
                <div class="mt-2">
                    @if($totalBarang > 0)
                        <small class="text-muted">
                            <i class="fas fa-box text-primary me-1"></i>
                            <strong>{{ $totalBarang }}</strong> Barang 
                            @if($listBarang)
                                <span class="text-muted">({{ $listBarang }})</span>
                                @if($totalBarang > 3)
                                    <span class="badge bg-secondary" style="font-size: 9px;">+{{ $totalBarang - 3 }} lagi</span>
                                @endif
                            @endif
                        </small>
                    @else
                        <small class="text-muted">
                            <i class="fas fa-box text-secondary me-1"></i>
                            Belum ada barang dari supplier ini
                        </small>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3 d-flex justify-content-end gap-2">
                <button class="btn btn-sm btn-warning btn-edit" 
                        data-id="{{ $item->id }}"
                        data-kode="{{ $item->kode_supplier }}"
                        data-nama="{{ $item->nama_supplier }}"
                        data-alamat="{{ $item->alamat }}"
                        data-telepon="{{ $item->telepon }}"
                        data-email="{{ $item->email }}"
                        title="Edit Supplier">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <form action="{{ route('admin.supplier.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" 
                        onclick="return confirm('Yakin hapus supplier {{ $item->nama_supplier }}?')" 
                        title="Hapus Supplier">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="fas fa-truck fa-4x d-block text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data supplier</p>
            <small class="text-muted">Klik tombol "Tambah Supplier" untuk menambahkan</small>
        </div>
    </div>
    @endforelse
</div>

{{-- PAGINATION --}}
<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
    <div>
        <small class="text-muted" style="font-size: 11px;">
            Menampilkan {{ $supplier->firstItem() ?? 0 }} - {{ $supplier->lastItem() ?? 0 }} 
            dari total {{ $supplier->total() ?? 0 }} data
        </small>
    </div>
    <div>
        {{ $supplier->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- MODAL EDIT SUPPLIER --}}
<div class="modal fade" id="modalEditSupplier" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="formEditSupplier">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kode Supplier</label>
                            <input type="text" name="kode_supplier" id="edit_kode" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Supplier</label>
                            <input type="text" name="nama_supplier" id="edit_nama" class="form-control" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">Alamat</label>
                            <textarea name="alamat" id="edit_alamat" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Telepon</label>
                            <input type="text" name="telepon" id="edit_telepon" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_kode').value = this.dataset.kode || '';
            document.getElementById('edit_nama').value = this.dataset.nama || '';
            document.getElementById('edit_alamat').value = this.dataset.alamat || '';
            document.getElementById('edit_telepon').value = this.dataset.telepon || '';
            document.getElementById('edit_email').value = this.dataset.email || '';
            document.getElementById('formEditSupplier').action = "/admin/supplier/" + this.dataset.id;
            new bootstrap.Modal(document.getElementById('modalEditSupplier')).show();
        });
    });
</script>
@endpush
@endsection