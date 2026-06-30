@extends('layouts.app')

@section('title', 'Stock Opname')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-clipboard-list me-2"></i>Form Stock Opname</h2>
        <p class="text-muted mb-0">Lakukan pengecekan stok fisik dan sesuaikan dengan sistem</p>
    </div>
    <a href="{{ route('admin.stock-opname.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.stock-opname.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Pilih Barang <span class="text-danger">*</span></label>
                    <select name="id_barang" id="pilih_barang" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $b)
                        <option value="{{ $b->id }}" data-stok="{{ $b->stok }}" data-satuan="{{ $b->satuan }}">
                            {{ $b->kode_barang }} - {{ $b->nama_barang }} (Stok Sistem: {{ $b->stok }} {{ $b->satuan }})
                        </option>
                        @endforeach
                    </select>
                    <div id="info_stok_sistem" class="mt-1"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tanggal Opname <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_opname" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Stok Fisik (Hasil Pengecekan) <span class="text-danger">*</span></label>
                    <input type="number" name="stok_fisik" id="stok_fisik" class="form-control" min="0" required>
                    <small class="text-muted">Masukkan jumlah stok hasil pengecekan fisik</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Selisih</label>
                    <div id="selisih_display" class="form-control" style="background-color: #e9ecef; height: 38px; display: flex; align-items: center; padding: 0 12px;">
                        <span id="selisih_text" class="fw-bold">0</span>
                    </div>
                    <small class="text-muted">Selisih = Stok Fisik - Stok Sistem</small>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-bold">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Ada barang rusak, hilang, atau tambahan"></textarea>
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.stock-opname.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Opname
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const pilihBarang = document.getElementById('pilih_barang');
    const stokFisik = document.getElementById('stok_fisik');
    const selisihText = document.getElementById('selisih_text');
    const infoStokSistem = document.getElementById('info_stok_sistem');
    let stokSistem = 0;

    pilihBarang.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        stokSistem = parseInt(selected.dataset.stok) || 0;
        const satuan = selected.dataset.satuan || '';
        
        infoStokSistem.innerHTML = '<span class="badge bg-info">Stok Sistem: ' + stokSistem + ' ' + satuan + '</span>';
        
        hitungSelisih();
    });

    stokFisik.addEventListener('input', function() {
        hitungSelisih();
    });

    function hitungSelisih() {
        const fisik = parseInt(stokFisik.value) || 0;
        const selisih = fisik - stokSistem;
        
        let color = 'text-secondary';
        if (selisih > 0) color = 'text-success';
        else if (selisih < 0) color = 'text-danger';
        
        selisihText.className = 'fw-bold ' + color;
        selisihText.textContent = (selisih > 0 ? '+' : '') + selisih;
    }
</script>
@endpush
@endsection