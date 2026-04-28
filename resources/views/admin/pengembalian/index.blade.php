@extends('layouts.app')
@section('title', 'Daftar Pengembalian')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Daftar Pengembalian</h5></div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-6"><input type="text" name="search" class="form-control" placeholder="Cari ID Pengembalian/Nama Peminjam" value="{{ request('search') }}"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>ID Pengembalian</th><th>ID Peminjaman</th><th>Peminjam</th><th>Barang</th><th>Tgl Dikembalikan</th><th>Denda</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($pengembalian as $item)
                    <tr>
                        <td>{{ $item->id_pengembalian }}</td>
                        <td>{{ $item->id_peminjaman }}</td>
                        <td>{{ $item->peminjaman->user->nama }}</td>
                        <td>{{ $item->peminjaman->barang->nama_barang }}</td>
                        <td>{{ $item->tanggal_dikembalikan }}</td>
                        <td>Rp {{ number_format($item->denda,0,',','.') }}</td>
                        <td><a href="{{ route('admin.pengembalian.show', $item->id_pengembalian) }}" class="btn btn-sm btn-info">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pengembalian->links() }}
    </div>
</div>
@endsection