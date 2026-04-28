<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $stats = [
            'total_barang'          => Barang::count(),
            'total_user'            => User::count(),
            'peminjaman_menunggu'   => Peminjaman::where('status', 'Menunggu')->count(),
            'peminjaman_aktif'      => Peminjaman::where('status', 'Diverifikasi')->count(),
            'peminjaman_terlambat'  => Peminjaman::where('status', 'Diverifikasi')
                                            ->whereDate('tanggal_kembali', '<', now())
                                            ->count(),
            'total_dikembalikan'    => Peminjaman::where('status', 'Telah Dikembalikan')->count(),
        ];

        $peminjamanTerbaru = Peminjaman::with(['user', 'barang'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'peminjamanTerbaru'));
    }

    public function userDashboard()
    {
        $user = Auth::guard('web')->user();

        $peminjamanAktif = Peminjaman::with('barang')
            ->where('nim', $user->nim)
            ->whereIn('status', ['Menunggu', 'Diverifikasi'])
            ->orderBy('tanggal_kembali')
            ->get();

        $riwayat = Peminjaman::with('barang')
            ->where('nim', $user->nim)
            ->where('status', 'Telah Dikembalikan')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('user.dashboard', compact('user', 'peminjamanAktif', 'riwayat'));
    }
}