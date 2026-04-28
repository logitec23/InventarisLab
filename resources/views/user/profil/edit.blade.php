@extends('layouts.app')
@section('title', 'Edit Profile')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Edit Profile</h5></div>
    <div class="card-body">
        <form action="{{ route('user.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" value="{{ $user->nama }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">No WA</label><input type="text" name="no_wa" class="form-control" value="{{ $user->no_wa }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ $user->email }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Password (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                <div class="col-12 mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="3">{{ $user->alamat }}</textarea></div>
                <div class="col-12 mb-3">
                    <label class="form-label">Foto Profil</label>
                    <input type="file" name="foto_profil" class="form-control" accept="image/*">
                    <small class="text-muted">Maks. 1MB, format JPG/PNG</small>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
            <a href="{{ route('user.profil.show') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection