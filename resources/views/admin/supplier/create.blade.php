@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-plus me-2"></i>Tambah Supplier</h2>
        <p class="text-muted mb-0">Tambahkan data supplier baru</p>
    </div>
    <a href="{{ route('admin.supplier.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.supplier.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kode Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="kode_supplier" class="form-control" 
                           value="{{ $kodeOtomatis ?? '' }}" 
                           readonly style="background-color: #e9ecef;">
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Kode supplier akan digenerate otomatis</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="nama_supplier" class="form-control" placeholder="Nama supplier" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-bold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap supplier"></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Telepon</label>
                    <input type="text" name="telepon" class="form-control" placeholder="Nomor telepon">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email supplier">
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.supplier.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection