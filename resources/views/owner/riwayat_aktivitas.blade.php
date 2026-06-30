@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')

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
        <h2><i class="fas fa-history me-2"></i>Riwayat Aktivitas</h2>
        <p class="text-muted mb-0">Pantau semua aktivitas yang dilakukan oleh admin</p>
    </div>
    <div>
        <span class="badge bg-primary p-2">
            <i class="fas fa-clock me-1"></i> Total: {{ $aktivitas->total() ?? 0 }} Aktivitas
        </span>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- FORM FILTER --}}
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                        <input type="date" name="dari_tanggal" class="form-control form-control-sm" value="{{ request('dari_tanggal') }}" placeholder="Dari">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                        <input type="date" name="sampai_tanggal" class="form-control form-control-sm" value="{{ request('sampai_tanggal') }}" placeholder="Sampai">
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('owner.riwayat-aktivitas') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- TABEL AKTIVITAS --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle table-sm">
                <thead class="table-light">
                    <tr>
                        <th width="40">No</th>
                        <th width="180">User</th>
                        <th>Aktivitas</th>
                        <th width="180">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aktivitas as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-{{ $item->user->role == 'admin' ? 'primary' : 'warning' }} bg-opacity-10 d-flex align-items-center justify-content-center me-2" 
                                     style="width: 30px; height: 30px;">
                                    <i class="fas fa-user text-{{ $item->user->role == 'admin' ? 'primary' : 'warning' }} fa-sm"></i>
                                </div>
                                <div>
                                    <span class="fw-semibold small">{{ $item->user->nama ?? $item->user->username ?? '-' }}</span>
                                    <br>
                                    <small>
                                        @if($item->user->role == 'admin')
                                            <span class="badge bg-info" style="font-size: 9px;">Admin</span>
                                        @else
                                            <span class="badge bg-warning text-dark" style="font-size: 9px;">Owner</span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="d-block small">{{ $item->aktivitas }}</span>
                            @if(str_contains($item->aktivitas, 'Login') || str_contains($item->aktivitas, 'Logout'))
                                <span class="badge bg-secondary" style="font-size: 9px;">Sistem</span>
                            @elseif(str_contains($item->aktivitas, 'Menambah') || str_contains($item->aktivitas, 'Tambah'))
                                <span class="badge bg-success" style="font-size: 9px;">Create</span>
                            @elseif(str_contains($item->aktivitas, 'Mengubah') || str_contains($item->aktivitas, 'Update'))
                                <span class="badge bg-warning text-dark" style="font-size: 9px;">Update</span>
                            @elseif(str_contains($item->aktivitas, 'Menghapus') || str_contains($item->aktivitas, 'Hapus'))
                                <span class="badge bg-danger" style="font-size: 9px;">Delete</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold small">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</span>
                            <br>
                            <small class="text-muted" style="font-size: 10px;">{{ \Carbon\Carbon::parse($item->tanggal)->format('H:i:s') }}</small>
                            <br>
                            <small class="text-muted" style="font-size: 9px;">{{ \Carbon\Carbon::parse($item->tanggal)->diffForHumans() }}</small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <i class="fas fa-history fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada aktivitas</p>
                            <small class="text-muted">Aktivitas akan tercatat saat admin melakukan tindakan</small>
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
                    Menampilkan {{ $aktivitas->firstItem() ?? 0 }} - {{ $aktivitas->lastItem() ?? 0 }} 
                    dari total {{ $aktivitas->total() ?? 0 }} aktivitas
                </small>
            </div>
            <div>
                {{ $aktivitas->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection