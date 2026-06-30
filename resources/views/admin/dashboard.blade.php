@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h1>
        <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->nama ?? Auth::user()->username }}!</p>
    </div>
    <div class="text-muted">
        <i class="fas fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
    </div>
</div>

{{-- NOTIFIKASI STOK MENIPIS --}}
@php
    $barangMenipisAlert = App\Models\Barang::whereRaw('stok <= stok_minimum')->where('stok', '>', 0)->get();
    $barangHabisAlert = App\Models\Barang::where('stok', 0)->get();
@endphp

@if($barangMenipisAlert->count() > 0 || $barangHabisAlert->count() > 0)
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center">
        <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
        <div>
            <strong>⚠️ Perhatian Stok!</strong>
            @if($barangMenipisAlert->count() > 0)
                <span class="badge bg-warning text-dark ms-1">{{ $barangMenipisAlert->count() }} barang stok menipis</span>
            @endif
            @if($barangHabisAlert->count() > 0)
                <span class="badge bg-danger ms-1">{{ $barangHabisAlert->count() }} barang habis</span>
            @endif
            <br>
            <small class="text-muted">Segera lakukan pengadaan stok untuk barang yang menipis.</small>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- STATISTIK CARD --}}
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-primary text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase">Total Data Barang</div>
                        <div class="h2 mb-0 fw-bold">{{ $totalBarang ?? 0 }}</div>
                    </div>
                    <i class="fas fa-box fa-2x text-white-50"></i>
                </div>
                <div class="mt-2 small">
                    <span class="text-white-50"><i class="fas fa-boxes me-1"></i> {{ $totalBarang ?? 0 }} item</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-success text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase">Total Kategori Barang</div>
                        <div class="h2 mb-0 fw-bold">{{ $totalKategori ?? 0 }}</div>
                    </div>
                    <i class="fas fa-tags fa-2x text-white-50"></i>
                </div>
                <div class="mt-2 small">
                    <span class="text-white-50"><i class="fas fa-list me-1"></i> {{ $totalKategori ?? 0 }} kategori</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-info text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase">Total Supplier</div>
                        <div class="h2 mb-0 fw-bold">{{ $totalSupplier ?? 0 }}</div>
                    </div>
                    <i class="fas fa-truck fa-2x text-white-50"></i>
                </div>
                <div class="mt-2 small">
                    <span class="text-white-50"><i class="fas fa-check-circle me-1"></i> Supplier aktif</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card bg-warning text-white shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase">Stok Menipis</div>
                        <div class="h2 mb-0 fw-bold">{{ $stokMenipis ?? 0 }}</div>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x text-white-50"></i>
                </div>
                <div class="mt-2 small">
                    <span class="text-white-50"><i class="fas fa-clock me-1"></i> Segera diisi ulang</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- GRAFIK DAN STATISTIK --}}
<div class="row">
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-chart-bar me-2"></i>Grafik Stok Barang</h6>
                <span class="badge bg-primary">5 Barang Terbanyak</span>
            </div>
            <div class="card-body">
                <canvas id="stokChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-chart-simple me-2"></i>Statistik Cepat</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Stok Keseluruhan</span>
                        <span class="fw-bold">{{ $totalStok ?? 0 }} item</span>
                    </div>
                    <div class="progress mt-1" style="height: 6px;">
                        @php
                            $maxStok = max($totalStok ?? 1, 1);
                            $persen = min(($totalStok / $maxStok) * 100, 100);
                        @endphp
                        <div class="progress-bar bg-primary" style="width: {{ $persen }}%;"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Barang Masuk (Bulan Ini)</span>
                        <span class="fw-bold text-success">{{ $totalBarangMasuk ?? 0 }}</span>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Barang Keluar (Bulan Ini)</span>
                        <span class="fw-bold text-danger">{{ $totalBarangKeluar ?? 0 }}</span>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Barang Habis</span>
                        <span class="fw-bold text-danger">{{ $stokHabis ?? 0 }}</span>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Status Stok</span>
                    <span>
                        @if(($stokMenipis ?? 0) > 0)
                            <span class="badge bg-warning text-dark">⚠️ Menipis</span>
                        @else
                            <span class="badge bg-success">✅ Aman</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- BARANG STOK MENIPIS --}}
@if(($stokMenipis ?? 0) > 0)
<div class="row">
    <div class="col-12 mb-4">
        <div class="card shadow border-left-warning">
            <div class="card-header bg-warning text-dark py-3">
                <h6 class="m-0 fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Daftar Barang Stok Menipis</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Stok Saat Ini</th>
                                <th>Stok Minimum</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barangMenipis ?? [] as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><code>{{ $item->kode_barang }}</code></td>
                                <td>{{ $item->nama_barang }}</td>
                                <td class="text-danger fw-bold">{{ $item->stok }} {{ $item->satuan }}</td>
                                <td>{{ $item->stok_minimum }}</td>
                                <td>
                                    @if($item->stok <= 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menipis</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('stokChart').getContext('2d');
        
        const labels = {!! json_encode($grafikStok->pluck('nama_barang') ?? []) !!};
        const data = {!! json_encode($grafikStok->pluck('stok') ?? []) !!};
        const colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels.length ? labels : ['Belum ada data'],
                datasets: [{
                    label: 'Jumlah Stok',
                    data: data.length ? data : [0],
                    backgroundColor: colors.slice(0, data.length || 1),
                    borderColor: colors.slice(0, data.length || 1),
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    });
</script>
@endpush