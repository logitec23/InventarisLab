@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Tambah Barang Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.barang.form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection