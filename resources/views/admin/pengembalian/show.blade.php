@extends('layouts.app')
@section('title', 'Detail Pengembalian')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Pengembalian</h5>
        <div><a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary btn-sm">Kembali</a></div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Informasi Pengembalian</h6>
                <table class="table table-bordered">
                    <tr><th style="width:180px">ID Pengembalian</th><td>{{ $pengembalian->id_pengembalian }}</td></tr>
                    <tr><th>ID Peminjaman</th><td>{{ $pengembalian->id_peminjaman }}</td></tr>
                    <tr><th>Nama Peminjam</th><td>{{ $pengembalian->peminjaman->user->nama }}</td></tr>
                    <tr><th>Barang</th><td>{{ $pengembalian->peminjaman->barang->nama_barang }}</td></tr>
                    <tr><th>Tanggal Dikembalikan</th><td>{{ $pengembalian->tanggal_dikembalikan }}</td></tr>
                    <tr><th>Kondisi Saat Kembali</th><td>{{ $pengembalian->kondisi_saat_kembali }}</div></td>
                    </tr>
                    <tr><th>Denda</th><td>Rp {{ number_format($pengembalian->denda,0,',','.') }}</td></tr>
                    <tr><th>Admin Penerima</th><td>{{ $pengembalian->adminPenerima->nama ?? '-' }}</div></td>
                    </tr>
                    <tr><th>Keterangan</th><td>{{ $pengembalian->keterangan ?? '-' }}</div></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection