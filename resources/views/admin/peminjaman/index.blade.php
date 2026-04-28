@extends('layouts.app')
@section('title', 'Daftar Peminjaman')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Peminjaman</h5>
        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary btn-sm">Tambah Peminjaman</a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Cari ID/NIM/Nama" value="{{ request('search') }}"></div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status')=='Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Diverifikasi" {{ request('status')=='Diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                        <option value="Ditolak" {{ request('status')=='Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="Telah Dikembalikan" {{ request('status')=='Telah Dikembalikan' ? 'selected' : '' }}>Telah Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>ID Peminjaman</th><th>Peminjam</th><th>Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($peminjaman as $pinjam)
                    <tr>
                        <td>{{ $pinjam->id_peminjaman }}</td>
                        <td>{{ $pinjam->user->nama }}<br><small class="text-muted">{{ $pinjam->nim }}</small></td>
                        <td>{{ $pinjam->barang->nama_barang }}</td>
                        <td>{{ $pinjam->tanggal_pinjam }}</td>
                        <td>{{ $pinjam->tanggal_kembali }}</td>
                        <td>
                            @if($pinjam->status == 'Menunggu')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif($pinjam->status == 'Diverifikasi')
                                <span class="badge bg-success">Diverifikasi</span>
                                @if($pinjam->tanggal_kembali < now())<span class="badge bg-danger ms-1">Terlambat</span>@endif
                            @elseif($pinjam->status == 'Ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-secondary">Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.peminjaman.show', $pinjam->id_peminjaman) }}" class="btn btn-sm btn-info">Detail</a>
                            @if($pinjam->status == 'Menunggu')
                                <form action="{{ route('admin.peminjaman.verifikasi', $pinjam->id_peminjaman) }}" method="POST" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Verifikasi peminjaman ini?')">Verif</button></form>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#tolakModal{{ $pinjam->id_peminjaman }}">Tolak</button>
                            @endif
                            @if($pinjam->status == 'Diverifikasi')
                                <a href="{{ route('admin.pengembalian.proses', $pinjam->id_peminjaman) }}" class="btn btn-sm btn-primary">Proses Kembali</a>
                            @endif
                        </td>
                    </tr>
                    <div class="modal fade" id="tolakModal{{ $pinjam->id_peminjaman }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.peminjaman.tolak', $pinjam->id_peminjaman) }}" method="POST">
                                    @csrf
                                    <div class="modal-header"><h5 class="modal-title">Tolak Peminjaman</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body"><textarea name="alasan_tolak" class="form-control" rows="3" placeholder="Alasan penolakan..." required></textarea></div>
                                    <div class="modal-footer"><button type="submit" class="btn btn-danger">Tolak</button></div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection