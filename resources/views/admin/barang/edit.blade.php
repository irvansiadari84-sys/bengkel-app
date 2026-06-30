@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-edit me-2"></i>Edit Barang</h2>
        <p class="text-muted mb-0">Edit data barang yang sudah ada</p>
    </div>
    <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.barang.update', $barang->id) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kode Barang <span class="text-danger">*</span></label>
                    <input type="text" name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror" 
                           value="{{ old('kode_barang', $barang->kode_barang) }}" readonly style="background-color: #e9ecef;">
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Kode barang tidak dapat diubah</small>
                    @error('kode_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" 
                           value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                    @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                    <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}" {{ old('id_kategori', $barang->id_kategori) == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Supplier <span class="text-danger">*</span></label>
                    <select name="id_supplier" class="form-select @error('id_supplier') is-invalid @enderror" required>
                        <option value="">Pilih Supplier</option>
                        @foreach($supplier as $sup)
                        <option value="{{ $sup->id }}" {{ old('id_supplier', $barang->id_supplier) == $sup->id ? 'selected' : '' }}>
                            {{ $sup->nama_supplier }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_supplier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Satuan <span class="text-danger">*</span></label>
                    <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror" 
                           value="{{ old('satuan', $barang->satuan) }}" required>
                    @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Harga Beli <span class="text-danger">*</span></label>
                    <input type="number" name="harga_beli" class="form-control @error('harga_beli') is-invalid @enderror" 
                           value="{{ old('harga_beli', $barang->harga_beli) }}" min="0" required>
                    @error('harga_beli') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Harga Jual <span class="text-danger">*</span></label>
                    <input type="number" name="harga_jual" class="form-control @error('harga_jual') is-invalid @enderror" 
                           value="{{ old('harga_jual', $barang->harga_jual) }}" min="0" required>
                    @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Stok Minimum <span class="text-danger">*</span></label>
                    <input type="number" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror" 
                           value="{{ old('stok_minimum', $barang->stok_minimum) }}" min="0" required>
                    @error('stok_minimum') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-bold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection