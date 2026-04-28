@extends('layouts.app')
@section('title', 'Daftar Pengguna')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Pengguna</h5>
        <a href="{{ route('admin.user.create') }}" class="btn btn-primary btn-sm">Tambah Pengguna</a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Cari NIM/Nama" value="{{ request('search') }}"></div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status')=='aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status')=='nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>NIM</th><th>Nama</th><th>No WA</th><th>Email</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->nim }}</td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->no_wa ?? '-' }}</td>
                        <td>{{ $user->email ?? '-' }}</td>
                        <td><span class="badge bg-{{ $user->status_aktif == 'aktif' ? 'success' : 'danger' }}">{{ $user->status_aktif }}</span></td>
                        <td>
                            <a href="{{ route('admin.user.show', $user->nim) }}" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{ route('admin.user.edit', $user->nim) }}" class="btn btn-sm btn-warning">Edit</a>
                            <button onclick="confirmDelete('{{ $user->nim }}', 'delete-form')" class="btn btn-sm btn-danger">Hapus</button>
                            <form id="delete-form-{{ $user->nim }}" action="{{ route('admin.user.destroy', $user->nim) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</div>
@endsection