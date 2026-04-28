@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Peminjaman: {{ $peminjaman->id_peminjaman }}</h5>
        <div><a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary btn-sm">Kembali</a></div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Informasi Peminjaman</h6>
                <table class="table table-bordered">
                    <tr><th style="width:180px">ID Peminjaman</th><td>{{ $peminjaman->id_peminjaman }}</td></tr>
                    <tr><th>NIM Peminjam</th><td>{{ $peminjaman->nim }}</td></tr>
                    <tr><th>Nama Peminjam</th><td>{{ $peminjaman->user->nama }}</td></tr>
                    <tr><th>Barang</th><td>{{ $peminjaman->barang->nama_barang }}</td></tr>
                    <tr><th>Tanggal Pinjam</th><td>{{ $peminjaman->tanggal_pinjam }}</td></tr>
                    <tr><th>Tanggal Kembali</th><td>{{ $peminjaman->tanggal_kembali }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $peminjaman->status == 'Menunggu' ? 'warning' : ($peminjaman->status == 'Diverifikasi' ? 'success' : 'secondary') }}">{{ $peminjaman->status }}</span></td></tr>
                    <tr><th>Denda</th><td>Rp {{ number_format($peminjaman->denda,0,',','.') }}</td></tr>
                    <tr><th>Catatan</th><td>{{ $peminjaman->catatan ?? '-' }}</td></tr>
                </table>
            </div>
            @if($peminjaman->pengembalian)
            <div class="col-md-6">
                <h6>Informasi Pengembalian</h6>
                <table class="table table-bordered">
                    <tr><th style="width:180px">ID Pengembalian</th><td>{{ $peminjaman->pengembalian->id_pengembalian }}</td></tr>
                    <tr><th>Tgl Dikembalikan</th><td>{{ $peminjaman->pengembalian->tanggal_dikembalikan }}</td></tr>
                    <tr><th>Kondisi Saat Kembali</th><td>{{ $peminjaman->pengembalian->kondisi_saat_kembali }}</td></tr>
                    <tr><th>Denda Dibayar</th><td>Rp {{ number_format($peminjaman->pengembalian->denda,0,',','.') }}</td></tr>
                    <tr><th>Keterangan</th><td>{{ $peminjaman->pengembalian->keterangan ?? '-' }}</td></tr>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection