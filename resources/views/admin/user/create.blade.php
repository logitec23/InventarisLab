@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Tambah Pengguna Baru</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">NIM <span class="text-danger">*</span></label><input type="text" name="nim" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Nama <span class="text-danger">*</span></label><input type="text" name="nama" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">No WA</label><input type="text" name="no_wa" class="form-control"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Password <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label><input type="password" name="password_confirmation" class="form-control" required></div>
                <div class="col-12 mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="3"></textarea></div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection