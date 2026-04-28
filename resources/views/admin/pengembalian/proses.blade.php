@extends('layouts.app')
@section('title', 'Proses Pengembalian')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Proses Pengembalian Barang</h5></div>
    <div class="card-body">
        <div class="alert alert-info">
            <strong>Informasi Peminjaman:</strong><br>
            Peminjam: {{ $peminjaman->user->nama }} ({{ $peminjaman->nim }})<br>
            Barang: {{ $peminjaman->barang->nama_barang }}<br>
            Tanggal Pinjam: {{ $peminjaman->tanggal_pinjam }}<br>
            Tanggal Kembali: {{ $peminjaman->tanggal_kembali }}<br>
            @if($denda > 0)<span class="text-danger">Denda: Rp {{ number_format($denda,0,',','.') }}</span>@endif
        </div>
        <form action="{{ route('admin.pengembalian.simpan', $peminjaman->id_peminjaman) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kondisi Saat Dikembalikan <span class="text-danger">*</span></label>
                    <select name="kondisi_saat_kembali" class="form-select" required>
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan..."></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Proses Pengembalian</button>
            <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection