@extends('layouts.app')
@section('title', 'Detail Pengguna')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Pengguna: {{ $user->nama }}</h5>
        <div><a href="{{ route('admin.user.index') }}" class="btn btn-secondary btn-sm">Kembali</a></div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr><th style="width:150px">NIM</th><td>{{ $user->nim }}</td></tr>
                    <tr><th>Nama</th><td>{{ $user->nama }}</td></tr>
                    <tr><th>No WA</th><td>{{ $user->no_wa ?? '-' }}</td></tr>
                    <tr><th>Email</th><td>{{ $user->email ?? '-' }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $user->status_aktif == 'aktif' ? 'success' : 'danger' }}">{{ $user->status_aktif }}</span></td></tr>
                    <tr><th>Alamat</th><td>{{ $user->alamat ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
        <hr>
        <h6>Riwayat Peminjaman (10 terakhir)</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>ID Peminjaman</th><th>Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($user->peminjaman as $pinjam)
                    <tr>
                        <td>{{ $pinjam->id_peminjaman }}</td>
                        <td>{{ $pinjam->barang->nama_barang }}</td>
                        <td>{{ $pinjam->tanggal_pinjam }}</td>
                        <td>{{ $pinjam->tanggal_kembali }}</td>
                        <td><span class="badge bg-secondary">{{ $pinjam->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">Belum ada peminjaman</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection