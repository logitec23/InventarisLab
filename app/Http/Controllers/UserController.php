<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    public function index(Request $request)
    {
        $query = User::withCount(['peminjaman', 'peminjamanAktif']);

        if ($request->filled('search')) {
            $query->where('nim', 'like', '%' . $request->search . '%')
                  ->orWhere('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status_aktif', $request->status);
        }

        $users = $query->orderBy('nama')->paginate(15)->withQueryString();
        return view('admin.user.index', compact('users'));
    }

    
    public function create()
    {
        return view('admin.user.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'     => 'required|string|max:20|unique:user,nim',
            'nama'    => 'required|string|max:255',
            'no_wa'   => 'nullable|string|max:20',
            'password'=> 'required|string|min:6|confirmed',
            'alamat'  => 'nullable|string',
            'email'   => 'nullable|email|unique:user,email',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'tambah_user', 'user', $user->nim,
            null, collect($user->toArray())->except('password')->toArray()
        );

        return redirect()->route('admin.user.index')
                         ->with('success', "User {$user->nama} berhasil ditambahkan.");
    }

    
    public function show(string $nim)
    {
        $user = User::with([
            'peminjaman' => fn($q) => $q->with('barang')->orderBy('created_at', 'desc')->limit(10)
        ])->findOrFail($nim);

        return view('admin.user.show', compact('user'));
    }

    
    public function edit(string $nim)
    {
        $user = User::findOrFail($nim);
        return view('admin.user.edit', compact('user'));
    }

    
    public function update(Request $request, string $nim)
    {
        $user = User::findOrFail($nim);

        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'no_wa'       => 'nullable|string|max:20',
            'password'    => 'nullable|string|min:6|confirmed',
            'alamat'      => 'nullable|string',
            'email'       => 'nullable|email|unique:user,email,' . $nim . ',nim',
            'status_aktif'=> 'required|in:aktif,nonaktif',
        ]);

        $dataLama = collect($user->toArray())->except('password')->toArray();

        if (filled($validated['password'] ?? null)) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'edit_user', 'user', $nim,
            $dataLama, collect($user->fresh()->toArray())->except('password')->toArray()
        );

        return redirect()->route('admin.user.index')
                         ->with('success', "Data user {$user->nama} berhasil diperbarui.");
    }

    
    public function destroy(string $nim)
    {
        $user = User::findOrFail($nim);

        if ($user->peminjamanAktif()->exists()) {
            return back()->with('error', 'User tidak dapat dihapus karena masih memiliki peminjaman aktif.');
        }

        LogAktivitas::catat(
            Auth::guard('admin')->id(), 'admin',
            'hapus_user', 'user', $nim,
            collect($user->toArray())->except('password')->toArray(), null
        );

        $user->delete();

        return redirect()->route('admin.user.index')
                         ->with('success', 'User berhasil dihapus.');
    }
}