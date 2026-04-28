@extends('layouts.app')
@section('title', 'Profile Admin')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Profile Admin</h5>
        <a href="{{ route('admin.profil.edit') }}" class="btn btn-warning btn-sm">Edit Profile</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr><th style="width:150px">ID Admin</th><td>{{ $admin->id_admin }}</td></tr>
                    <tr><th>Nama</th><td>{{ $admin->nama }}</div></td>
                    <tr><th>No WA</th><td>{{ $admin->no_wa ?? '-' }}</div></td>
                    <tr><th>Email</th><td>{{ $admin->email ?? '-' }}</div></td>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection