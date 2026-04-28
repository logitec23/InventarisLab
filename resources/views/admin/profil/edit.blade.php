@extends('layouts.app')
@section('title', 'Edit Profile Admin')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Edit Profile Admin</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.profil.update') }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" value="{{ $admin->nama }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">No WA</label><input type="text" name="no_wa" class="form-control" value="{{ $admin->no_wa }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ $admin->email }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Password (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
            <a href="{{ route('admin.profil.show') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection