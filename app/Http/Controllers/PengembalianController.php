<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.barang', 'adminPenerima']);

        if ($request->filled('search')) {
            $query->where('id_pengembalian', 'like', '%' . $request->search . '%')
                  ->orWhereHas('peminjaman.user', fn($q) => $q->where('nama', 'like', '%' . $request->search . '%'));
        }

        $pengembalian = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    
    public function proses(string $idPeminjaman)
    {
        $peminjaman = Peminjaman::with(['user', 'barang'])->findOrFail($idPeminjaman);

        if ($peminjaman->status !== 'Diverifikasi') {
            return redirect()->route('admin.pengembalian.index')
                             ->with('error', 'Hanya peminjaman aktif yang bisa dikembalikan.');
        }

        
        $denda = $peminjaman->hitungDenda();

        return view('admin.pengembalian.proses', compact('peminjaman', 'denda'));
    }

    
    public function simpan(Request $request, string $idPeminjaman)
    {
        $peminjaman = Peminjaman::with('barang')->findOrFail($idPeminjaman);

        if ($peminjaman->status !== 'Diverifikasi') {
            return back()->with('error', 'Peminjaman tidak valid untuk dikembalikan.');
        }

        $request->validate([
            'kondisi_saat_kembali' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'keterangan'           => 'nullable|string',
        ]);

        DB::transaction(function () use ($peminjaman, $request) {
            $tanggalDikembalikan = now()->toDateString();
            $denda               = $peminjaman->hitungDenda();

            
            $pengembalian = Pengembalian::create([
                'id_pengembalian'      => Pengembalian::generateId(),
                'id_peminjaman'        => $peminjaman->id_peminjaman,
                'tanggal_dikembalikan' => $tanggalDikembalikan,
                'denda'                => $denda,
                'kondisi_saat_kembali' => $request->kondisi_saat_kembali,
                'id_admin_penerima'    => Auth::guard('admin')->id(),
                'keterangan'           => $request->keterangan,
            ]);

            
            $peminjaman->update([
                'status'                      => 'Telah Dikembalikan',
                'denda'                       => $denda,
                'tanggal_dikembalikan_aktual' => $tanggalDikembalikan,
            ]);

            
            $barang = Barang::findOrFail($peminjaman->id_barang);
            $barang->increment('jumlah');

            
            $kondisiUrutan = ['Baik' => 1, 'Rusak Ringan' => 2, 'Rusak Berat' => 3];
            $kondisiKembali = $request->kondisi_saat_kembali;
            if (($kondisiUrutan[$kondisiKembali] ?? 0) > ($kondisiUrutan[$barang->kondisi] ?? 0)) {
                $barang->update(['kondisi' => $kondisiKembali]);
            }

            LogAktivitas::catat(
                Auth::guard('admin')->id(), 'admin',
                'proses_pengembalian', 'pengembalian', $pengembalian->id_pengembalian,
                null, $pengembalian->toArray()
            );
        });

        return redirect()->route('admin.pengembalian.index')
                         ->with('success', 'Pengembalian barang berhasil dicatat.');
    }

    
    public function show(string $id)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.barang', 'adminPenerima'])
                                    ->findOrFail($id);
        return view('admin.pengembalian.show', compact('pengembalian'));
    }
}