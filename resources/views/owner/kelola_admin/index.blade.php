@extends('layouts.app')

@section('title', 'Kelola Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2><i class="fas fa-user-shield me-2"></i>Kelola Admin</h2>
        <p class="text-muted mb-0">Kelola akun admin yang memiliki akses ke sistem</p>
    </div>
    <a href="{{ route('owner.kelola-admin.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Admin
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- FORM PENCARIAN --}}
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama atau username admin..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="{{ route('owner.kelola-admin.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
                <div class="col-md-6 text-end">
                    <span class="badge bg-primary p-2">
                        <i class="fas fa-users me-1"></i> Total: {{ $admins->total() ?? 0 }} Admin
                    </span>
                </div>
            </div>
        </form>

        {{-- TABEL ADMIN --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; font-size: 14px; font-weight: bold;">
                                    {{ strtoupper(substr($item->nama ?? $item->username, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ $item->nama ?? '-' }}</span>
                            </div>
                        </td>
                        <td><code>{{ $item->username }}</code></td>
                        <td>
                            @if($item->role == 'admin')
                                <span class="badge bg-info">
                                    <i class="fas fa-user-cog me-1"></i> Admin
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-user-tie me-1"></i> Owner
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($item->role != 'owner')
                                <a href="{{ route('owner.kelola-admin.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit Admin">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('owner.kelola-admin.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus admin {{ $item->nama ?? $item->username }}?')" title="Hapus Admin">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small"><i class="fas fa-lock me-1"></i> Tidak bisa diubah</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-users-slash fa-3x d-block text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada data admin</p>
                            <small class="text-muted">Klik tombol "Tambah Admin" untuk menambahkan</small>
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
                    Menampilkan {{ $admins->firstItem() ?? 0 }} - {{ $admins->lastItem() ?? 0 }} 
                    dari total {{ $admins->total() ?? 0 }} data
                </small>
            </div>
            <div>
                {{ $admins->links() }}
            </div>
        </div>
    </div>
</div>
@endsection