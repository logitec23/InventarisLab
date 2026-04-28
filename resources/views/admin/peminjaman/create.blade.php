@extends('layouts.app')
@section('title', 'Tambah Peminjaman')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Tambah Peminjaman Langsung (Langsung Diverifikasi)</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.peminjaman.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Peminjam <span class="text-danger">*</span></label>
                    <select name="nim" class="form-select select2" required>
                        <option value="">-- Pilih Peminjam --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->nim }}">{{ $user->nama }} ({{ $user->nim }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Barang <span class="text-danger">*</span></label>
                    <select name="id_barang" class="form-select select2" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $item)
                            <option value="{{ $item->id_barang }}">{{ $item->nama_barang }} (Stok: {{ $item->jumlah }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_kembali" class="form-control" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan tambahan..."></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>.select2-container--default .select2-selection--single { height: 38px; padding: 5px; }</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>$('.select2').select2({ theme: 'default' });</script>
@endpush
@endsection