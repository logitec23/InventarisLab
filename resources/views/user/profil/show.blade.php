@extends('layouts.app')
@section('title', 'Profile Saya')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Profile Saya</h5>
        <a href="{{ route('user.profil.edit') }}" class="btn btn-warning btn-sm">Edit Profile</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr><th style="width:150px">NIM</th><td>{{ $user->nim }}</div></td>
                    <tr><th>Nama</th><td>{{ $user->nama }}</div></td>
                    <tr><th>No WA</th><td>{{ $user->no_wa ?? '-' }}</div></td>
                    <tr><th>Email</th><td>{{ $user->email ?? '-' }}</div></td>
                    <tr><th>Alamat</th><td>{{ $user->alamat ?? '-' }}</div></td>
                    <tr><th>Status</th><td><span class="badge bg-{{ $user->status_aktif == 'aktif' ? 'success' : 'danger' }}">{{ $user->status_aktif }}</span></div></td>
                </table>
            </div>
            <div class="col-md-6 text-center">
                @if($user->foto_profil)
                    <img src="{{ asset('storage/'.$user->foto_profil) }}" class="img-fluid rounded-circle" style="max-width: 150px;">
                @else
                    <div class="avatar avatar-xl bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:150px;height:150px;font-size:48px;">
                        {{ substr($user->nama, 0, 1) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection