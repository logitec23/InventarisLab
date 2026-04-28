<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'barang', 'admin']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('id_peminjaman', 'like', '%' . $request->search . '%')
                  ->orWhere('nim', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'like', '%' . $request->search . '%'));
            });
        }

        $peminjaman = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    
    public function create()
    {
        $users  = User::where('status_aktif', 'aktif')->orderBy('nama')->get();
        $barang = Barang::where('jumlah', '>', 0)->orderBy('nama_barang')->get();
        return view('admin.peminjaman.create', compact('users', 'barang'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'             => 'required|exists:user,nim',
            'id_barang'       => 'required|exists:barang,id_barang',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'catatan'         => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($validated['id_barang']);

        if (!$barang->tersedia()) {
            return back()->with('error', 'Barang tidak tersedia atau stok habis.')->withInput();
        }

        DB::transaction(function () use ($validated, $barang) {
            $peminjaman = Peminjaman::create([
                'id_peminjaman'   => Peminjaman::generateId(),
                'nim'             => $validated['nim'],
                'id_barang'       => $validated['id_barang'],
                'id_admin'        => Auth::guard('admin')->id(),
                'tanggal_pinjam'  => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'denda'           => 0,
                'status'          => 'Diverifikasi',
                'catatan'         => $validated['catatan'] ?? null,
            ]);

            $barang->decrement('jumlah');

            LogAktivitas::catat(
                Auth::guard('admin')->id(), 'admin',
                'tambah_peminjaman', 'peminjaman', $peminjaman->id_peminjaman,
                null, $peminjaman->toArray()
            );
        });

        return redirect()->route('admin.peminjaman.index')
                         ->with('success', 'Peminjaman berhasil dicatat.');
    }

    
    public function show(string $id)
    {
        $peminjaman = Peminjaman::with(['user', 'barang', 'admin', 'pengembalian'])->findOrFail($id);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    
    public function edit(string $id)
    {
        $peminjaman = Peminjaman::with(['user', 'barang'])->findOrFail($id);
        $barang     = Barang::orderBy('nama_barang')->get();
        return view('admin.peminjaman.edit', compact('peminjaman', 'barang'));
    }

    
    public function update(Request $request, string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $validated = $request->validate([
            'id_barang'       => 'required|exists:barang,id_barang',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'catatan'         => 'nullable|string',
        ]);

        $dataLama = $peminjaman->toArray();
        $peminjaman->update($validated);

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'edit_peminjaman', 'peminjaman', $id,
            $dataLama, $peminjaman->fresh()->toArray()
        );

        return redirect()->route('admin.peminjaman.index')
                         ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    
    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'Diverifikasi') {
            return back()->with('error', 'Peminjaman aktif tidak dapat dihapus langsung.');
        }

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'hapus_peminjaman', 'peminjaman', $id,
            $peminjaman->toArray(), null
        );

        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
                         ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    
    public function verifikasi(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'Menunggu') {
            return back()->with('error', 'Hanya peminjaman berstatus Menunggu yang bisa diverifikasi.');
        }

        $barang = Barang::findOrFail($peminjaman->id_barang);

        if (!$barang->tersedia()) {
            return back()->with('error', 'Stok barang tidak mencukupi.');
        }

        DB::transaction(function () use ($peminjaman, $barang) {
            $peminjaman->update([
                'status'   => 'Diverifikasi',
                'id_admin' => Auth::guard('admin')->id(),
            ]);
            $barang->decrement('jumlah');

            LogAktivitas::catat(
                Auth::guard('admin')->id(), 'admin',
                'verifikasi_peminjaman', 'peminjaman', $peminjaman->id_peminjaman
            );
        });

        return back()->with('success', 'Peminjaman berhasil diverifikasi.');
    }

    
    public function tolak(Request $request, string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'Menunggu') {
            return back()->with('error', 'Hanya peminjaman berstatus Menunggu yang bisa ditolak.');
        }

        $peminjaman->update([
            'status'   => 'Ditolak',
            'id_admin' => Auth::guard('admin')->id(),
            'catatan'  => $request->input('alasan_tolak'),
        ]);

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'tolak_peminjaman', 'peminjaman', $id
        );

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }
}