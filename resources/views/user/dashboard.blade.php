@extends('layouts.app')
@section('title', 'Dashboard User')
@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <h4 class="fw-bold">Selamat Datang, {{ $user->nama }}!</h4>
    </div>
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Peminjaman Aktif</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanAktif as $pinjam)
                            <tr>
                                <td>{{ $pinjam->barang->nama_barang }}</td>
                                <td>{{ $pinjam->tanggal_pinjam }}</td>
                                <td>{{ $pinjam->tanggal_kembali }}</td>
                                <td><span class="badge bg-{{ $pinjam->status == 'Menunggu' ? 'warning' : 'success' }}">{{ $pinjam->status }}</span></td>
                                <td><a href="{{ route('user.peminjaman.show', $pinjam->id_peminjaman) }}" class="btn btn-sm btn-info">Detail</a></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center">Tidak ada peminjaman aktif</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Peminjaman</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead><tr><th>Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($riwayat as $pinjam)
                            <tr>
                                <td>{{ $pinjam->barang->nama_barang }}</td>
                                <td>{{ $pinjam->tanggal_pinjam }}</td>
                                <td>{{ $pinjam->tanggal_kembali }}</td>
                                <td><span class="badge bg-secondary">Dikembalikan</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center">Belum ada riwayat peminjaman</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection