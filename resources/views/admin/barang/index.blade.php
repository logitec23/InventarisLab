@extends('layouts.app')
@section('title', 'Daftar Barang')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Barang</h5>
        <a href="{{ route('admin.barang.create') }}" class="btn btn-primary btn-sm">
            <i class="ti ti-plus me-1"></i>Tambah Barang
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama/ID barang" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="Alat" {{ request('jenis')=='Alat' ? 'selected' : '' }}>Alat</option>
                        <option value="Bahan" {{ request('jenis')=='Bahan' ? 'selected' : '' }}>Bahan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="kondisi" class="form-select">
                        <option value="">Semua Kondisi</option>
                        <option value="Baik" {{ request('kondisi')=='Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak Ringan" {{ request('kondisi')=='Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat" {{ request('kondisi')=='Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th><th>Foto</th><th>Nama Barang</th><th>Jenis</th><th>Stok</th><th>Kondisi</th><th>Denda</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $item)
                    <tr>
                        <td>{{ $item->id_barang }}</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/'.$item->foto) }}" width="40" height="40" style="object-fit: cover;">
                            @else
                                <i class="ti ti-photo ti-md text-muted"></i>
                            @endif
                        </td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td><span class="badge bg-{{ $item->kondisi == 'Baik' ? 'success' : ($item->kondisi == 'Rusak Ringan' ? 'warning' : 'danger') }}">{{ $item->kondisi }}</span></td>
                        <td>Rp {{ number_format($item->denda,0,',','.') }}</td>
                        <td>
                            <a href="{{ route('admin.barang.show', $item->id_barang) }}" class="btn btn-sm btn-info"><i class="ti ti-eye"></i></a>
                            <a href="{{ route('admin.barang.edit', $item->id_barang) }}" class="btn btn-sm btn-warning"><i class="ti ti-edit"></i></a>
                            <button onclick="confirmDelete('{{ $item->id_barang }}', 'delete-form')" class="btn btn-sm btn-danger"><i class="ti ti-trash"></i></button>
                            <form id="delete-form-{{ $item->id_barang }}" action="{{ route('admin.barang.destroy', $item->id_barang) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $barang->links() }}
    </div>
</div>
@endsection