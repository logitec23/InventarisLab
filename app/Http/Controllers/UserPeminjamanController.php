<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPeminjamanController extends Controller
{
    
    public function index()
    {
        $user       = Auth::guard('web')->user();
        $peminjaman = Peminjaman::with('barang')
            ->where('nim', $user->nim)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.peminjaman.index', compact('peminjaman'));
    }

    
    public function create(Request $request)
    {
        $barang = Barang::where('jumlah', '>', 0)
                        ->where('kondisi', '!=', 'Rusak Berat')
                        ->orderBy('nama_barang')
                        ->get();

                        
        $selectedBarang = $request->query('id_barang');

        return view('user.peminjaman.create', compact('barang', 'selectedBarang'));
    }

    
    public function store(Request $request)
    {
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'id_barang'       => 'required|exists:barangs,id_barang',
            'tanggal_pinjam'  => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'catatan'         => 'nullable|string|max:500',
        ]);

        $barang = Barang::findOrFail($validated['id_barang']);

        if (!$barang->tersedia()) {
            return back()->with('error', 'Barang yang dipilih tidak tersedia.')->withInput();
        }

        
        $sudahPinjam = Peminjaman::where('nim', $user->nim)
            ->where('id_barang', $validated['id_barang'])
            ->whereIn('status', ['Menunggu', 'Diverifikasi'])
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Anda masih memiliki peminjaman aktif untuk barang ini.')->withInput();
        }

        $peminjaman = Peminjaman::create([
            'id_peminjaman'   => Peminjaman::generateId(),
            'nim'             => $user->nim,
            'id_barang'       => $validated['id_barang'],
            'id_admin'        => null,
            'tanggal_pinjam'  => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'denda'           => 0,
            'status'          => 'Menunggu',
            'catatan'         => $validated['catatan'] ?? null,
        ]);

        LogAktivitas::catat(
            $user->nim, 'user',
            'ajukan_peminjaman', 'peminjaman', $peminjaman->id_peminjaman,
            null, $peminjaman->toArray()
        );

        return redirect()->route('user.peminjaman.index')
                         ->with('success', 'Permintaan peminjaman berhasil diajukan. Menunggu verifikasi admin.');
    }

    
    public function show(string $id)
    {
        $user       = Auth::guard('web')->user();
        $peminjaman = Peminjaman::with(['barang', 'admin', 'pengembalian'])
            ->where('nim', $user->nim)
            ->findOrFail($id);

        return view('user.peminjaman.show', compact('peminjaman'));
    }

    
    public function batal(string $id)
    {
        $user       = Auth::guard('web')->user();
        $peminjaman = Peminjaman::where('nim', $user->nim)->findOrFail($id);

        if ($peminjaman->status !== 'Menunggu') {
            return back()->with('error', 'Hanya permintaan berstatus Menunggu yang bisa dibatalkan.');
        }

        LogAktivitas::catat(
            $user->nim, 'user',
            'batal_peminjaman', 'peminjaman', $id,
            $peminjaman->toArray(), null
        );

        $peminjaman->delete();

        return redirect()->route('user.peminjaman.index')
                         ->with('success', 'Permintaan peminjaman berhasil dibatalkan.');
    }
}