<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('id_barang', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $barang    = $query->orderBy('nama_barang')->paginate(15)->withQueryString();
        $kategori  = KategoriBarang::orderBy('nama_kategori')->get();

        return view('admin.barang.index', compact('barang', 'kategori'));
    }

    public function create()
    {
        $kategori = KategoriBarang::orderBy('nama_kategori')->get();
        return view('admin.barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang'  => 'required|string|max:255',
            'jumlah'       => 'required|integer|min:0',
            'jenis'        => 'required|string|max:100',
            'id_kategori'  => 'nullable|exists:kategori_barangs,id',
            'kondisi'      => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'deskripsi'    => 'nullable|string',
            'denda'        => 'required|integer|min:0',
            'lokasi'       => 'nullable|string|max:255',
            'foto'         => 'nullable|image|max:2048',
        ]);

        $validated['id_barang']    = Barang::generateId();
        $validated['jumlah_awal']  = $validated['jumlah'];

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang = Barang::create($validated);

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'tambah_barang', 'barang', $barang->id_barang,
            null, $barang->toArray()
        );

        return redirect()->route('admin.barang.index')
                         ->with('success', "Barang {$barang->nama_barang} berhasil ditambahkan.");
    }

    public function show(string $id)
    {
        $barang = Barang::with(['kategori', 'peminjamanAktif.user'])->findOrFail($id);
        return view('admin.barang.show', compact('barang'));
    }

    public function edit(string $id)
    {
        $barang   = Barang::findOrFail($id);
        $kategori = KategoriBarang::orderBy('nama_kategori')->get();
        return view('admin.barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang'  => 'required|string|max:255',
            'jumlah'       => 'required|integer|min:0',
            'jenis'        => 'required|string|max:100',
            'id_kategori'  => 'nullable|exists:kategori_barangs,id',
            'kondisi'      => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'deskripsi'    => 'nullable|string',
            'denda'        => 'required|integer|min:0',
            'lokasi'       => 'nullable|string|max:255',
            'foto'         => 'nullable|image|max:2048',
        ]);

        $dataLama = $barang->toArray();

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($validated);

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'edit_barang', 'barang', $barang->id_barang,
            $dataLama, $barang->fresh()->toArray()
        );

        return redirect()->route('admin.barang.index')
                         ->with('success', "Barang {$barang->nama_barang} berhasil diperbarui.");
    }

    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->peminjamanAktif()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih dipinjam.');
        }

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'hapus_barang', 'barang', $barang->id_barang,
            $barang->toArray(), null
        );

        $barang->delete();

        return redirect()->route('admin.barang.index')
                         ->with('success', 'Barang berhasil dihapus.');
    }
}