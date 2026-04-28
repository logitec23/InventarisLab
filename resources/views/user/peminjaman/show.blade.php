@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Peminjaman</h5>
        <div><a href="{{ route('user.peminjaman.index') }}" class="btn btn-secondary btn-sm">Kembali</a></div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr><th style="width:180px">ID Peminjaman</th><td>{{ $peminjaman->id_peminjaman }}</div></td>
                    <tr><th>Barang</th><td>{{ $peminjaman->barang->nama_barang }}</div></td>
                    <tr><th>Tanggal Pinjam</th><td>{{ $peminjaman->tanggal_pinjam }}</div></td>
                    <tr><th>Tanggal Kembali</th><td>{{ $peminjaman->tanggal_kembali }}</div></td>
                    <tr><th>Status</th><td><span class="badge bg-{{ $peminjaman->status == 'Menunggu' ? 'warning' : ($peminjaman->status == 'Diverifikasi' ? 'success' : 'secondary') }}">{{ $peminjaman->status }}</span></div></td>
                    <tr><th>Denda</th><td>Rp {{ number_format($peminjaman->denda,0,',','.') }}</div></td>
                    <tr><th>Catatan</th><td>{{ $peminjaman->catatan ?? '-' }}</div></td>
                    <tr><th>Verifikator</th><td>{{ $peminjaman->admin->nama ?? '-' }}</div></td>
                </table>
            </div>
            @if($peminjaman->pengembalian)
            <div class="col-md-6">
                <h6>Informasi Pengembalian</h6>
                <table class="table table-bordered">
                    <tr><th style="width:180px">Tanggal Dikembalikan</th><td>{{ $peminjaman->pengembalian->tanggal_dikembalikan }}</td></tr>
                    <tr><th>Kondisi Saat Kembali</th><td>{{ $peminjaman->pengembalian->kondisi_saat_kembali }}</div></td>
                    <tr><th>Denda Dibayar</th><td>Rp {{ number_format($peminjaman->pengembalian->denda,0,',','.') }}</div></td>
                    <tr><th>Keterangan</th><td>{{ $peminjaman->pengembalian->keterangan ?? '-' }}</div></td>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection