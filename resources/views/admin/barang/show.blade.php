@extends('layouts.app')
@section('title', 'Detail Barang')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Barang: {{ $barang->nama_barang }}</h5>
        <div>
            <a href="{{ route('admin.barang.edit', $barang->id_barang) }}" class="btn btn-warning btn-sm">Edit</a>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center">
                @if($barang->foto)
                    <img src="{{ asset('storage/'.$barang->foto) }}" class="img-fluid rounded" style="max-height: 250px;">
                @else
                    <i class="ti ti-photo ti-3x text-muted"></i>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr><th style="width:200px">ID Barang</th><td>{{ $barang->id_barang }}</td></tr>
                    <tr><th>Nama Barang</th><td>{{ $barang->nama_barang }}</td></tr>
                    <tr><th>Jenis</th><td>{{ $barang->jenis }}</td></tr>
                    <tr><th>Kategori</th><td>{{ $barang->kategori->nama_kategori ?? '-' }}</td></tr>
                    <tr><th>Jumlah Stok</th><td>{{ $barang->jumlah }} / {{ $barang->jumlah_awal }}</td></tr>
                    <tr><th>Kondisi</th><td><span class="badge bg-{{ $barang->kondisi == 'Baik' ? 'success' : ($barang->kondisi == 'Rusak Ringan' ? 'warning' : 'danger') }}">{{ $barang->kondisi }}</span></td></tr>
                    <tr><th>Denda per Hari</th><td>Rp {{ number_format($barang->denda,0,',','.') }}</td></tr>
                    <tr><th>Lokasi</th><td>{{ $barang->lokasi ?? '-' }}</td></tr>
                    <tr><th>Deskripsi</th><td>{{ $barang->deskripsi ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection