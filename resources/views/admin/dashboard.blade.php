@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <h4 class="fw-bold">Dashboard Admin</h4>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted">Total Barang</span>
                        <h3 class="mb-0">{{ $stats['total_barang'] }}</h3>
                    </div>
                    <div class="avatar rounded-circle bg-label-primary p-2">
                        <i class="ti ti-package ti-md"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted">Total Pengguna</span>
                        <h3 class="mb-0">{{ $stats['total_user'] }}</h3>
                    </div>
                    <div class="avatar rounded-circle bg-label-info p-2">
                        <i class="ti ti-users ti-md"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted">Menunggu Verifikasi</span>
                        <h3 class="mb-0">{{ $stats['peminjaman_menunggu'] }}</h3>
                    </div>
                    <div class="avatar rounded-circle bg-label-warning p-2">
                        <i class="ti ti-clock ti-md"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted">Peminjaman Aktif</span>
                        <h3 class="mb-0">{{ $stats['peminjaman_aktif'] }}</h3>
                    </div>
                    <div class="avatar rounded-circle bg-label-success p-2">
                        <i class="ti ti-bookmark ti-md"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Peminjaman Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID Peminjaman</th>
                                <th>Peminjam</th>
                                <th>Barang</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanTerbaru as $pinjam)
                            <tr>
                                <td>{{ $pinjam->id_peminjaman }}</td>
                                <td>{{ $pinjam->user->nama }}</td>
                                <td>{{ $pinjam->barang->nama_barang }}</td>
                                <td>{{ $pinjam->tanggal_pinjam }}</td>
                                <td>{{ $pinjam->tanggal_kembali }}</td>
                                <td>
                                    <span class="badge bg-{{ $pinjam->status == 'Menunggu' ? 'warning' : ($pinjam->status == 'Diverifikasi' ? 'success' : 'secondary') }}">
                                        {{ $pinjam->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection