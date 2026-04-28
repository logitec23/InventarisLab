@extends('layouts.app')
@section('title', 'Riwayat Peminjaman Saya')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Riwayat Peminjaman Saya</h5>
        <a href="{{ route('user.peminjaman.create') }}" class="btn btn-primary btn-sm">Ajukan Peminjaman Baru</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr><th>ID Peminjaman</th><th>Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th>
                </thead>
                <tbody>
                    @forelse($peminjaman as $pinjam)
                    <tr>
                        <td>{{ $pinjam->id_peminjaman }}</td>
                        <td>{{ $pinjam->barang->nama_barang }}</td>
                        <td>{{ $pinjam->tanggal_pinjam }}</td>
                        <td>{{ $pinjam->tanggal_kembali }}</td>
                        <td>
                            @if($pinjam->status == 'Menunggu')
                                <span class="badge bg-warning">Menunggu Verifikasi</span>
                            @elseif($pinjam->status == 'Diverifikasi')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($pinjam->status == 'Ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-secondary">Telah Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('user.peminjaman.show', $pinjam->id_peminjaman) }}" class="btn btn-sm btn-info">Detail</a>
                            @if($pinjam->status == 'Menunggu')
                                <button onclick="confirmDelete('{{ $pinjam->id_peminjaman }}', 'batal-form')" class="btn btn-sm btn-danger">Batalkan</button>
                                <form id="batal-form-{{ $pinjam->id_peminjaman }}" action="{{ route('user.peminjaman.batal', $pinjam->id_peminjaman) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Belum ada peminjaman</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection