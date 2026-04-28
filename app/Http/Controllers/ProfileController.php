<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    
    public function userShow()
    {
        $user = Auth::guard('web')->user();
        return view('user.profil.show', compact('user'));
    }

    
    public function userEdit()
    {
        $user = Auth::guard('web')->user();
        return view('user.profil.edit', compact('user'));
    }

    
    public function userUpdate(Request $request)
    {
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'no_wa'       => 'nullable|string|max:20',
            'alamat'      => 'nullable|string',
            'email'       => 'nullable|email|unique:user,email,' . $user->nim . ',nim',
            'password'    => 'nullable|string|min:6|confirmed',
            'foto_profil' => 'nullable|image|max:1024',
        ]);

        $dataLama = collect($user->toArray())->except('password')->toArray();

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $validated['foto_profil'] = $request->file('foto_profil')->store('profil', 'public');
        }

        if (filled($validated['password'] ?? null)) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        LogAktivitas::catat(
            $user->nim, 'user',
            'update_profil', 'user', $user->nim,
            $dataLama, collect($user->fresh()->toArray())->except('password')->toArray()
        );

        return redirect()->route('user.profil.show')
                         ->with('success', 'Profil berhasil diperbarui.');
    }

    
    public function adminShow()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profil.show', compact('admin'));
    }

    
    public function adminEdit()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profil.edit', compact('admin'));
    }

    
    public function adminUpdate(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'no_wa'    => 'nullable|string|max:20',
            'email'    => 'nullable|email|unique:admin,email,' . $admin->id_admin . ',id_admin',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (filled($validated['password'] ?? null)) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        return redirect()->route('admin.profil.show')
                         ->with('success', 'Profil admin berhasil diperbarui.');
    }
}