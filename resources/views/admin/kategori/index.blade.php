@extends('layouts.app')
@section('title', 'Kelola Kategori')
@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tambah Kategori Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Kategori</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead><tr><th>Nama Kategori</th><th>Jumlah Barang</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse($kategori as $kat)
                            <tr>
                                <td>{{ $kat->nama_kategori }}</td>
                                <td>{{ $kat->barang_count }} barang</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $kat->id }}">Edit</button>
                                    <button onclick="confirmDelete('{{ $kat->id }}', 'delete-form')" class="btn btn-sm btn-danger">Hapus</button>
                                    <form id="delete-form-{{ $kat->id }}" action="{{ route('admin.kategori.destroy', $kat->id) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                                </td>
                            </tr>
                            <div class="modal fade" id="editModal{{ $kat->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kategori.update', $kat->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-header"><h5 class="modal-title">Edit Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <input type="text" name="nama_kategori" class="form-control" value="{{ $kat->nama_kategori }}" required>
                                                <textarea name="deskripsi" class="form-control mt-2" rows="3">{{ $kat->deskripsi }}</textarea>
                                            </div>
                                            <div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="3" class="text-center">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection