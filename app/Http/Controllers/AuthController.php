<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        if (Auth::guard('web')->check()) {
            return redirect()->route('user.dashboard');
        }
        return view('auth.login');
    }

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Login admin gagal');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        $admin = Admin::where('id_admin', $username)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();
            Log::info('Admin login', ['id_admin' => $admin->id_admin, 'nama' => $admin->nama]);
            
            return redirect()->route('admin.dashboard');
        }

        
        $user = User::where('nim', $username)->first();
        if ($user && Hash::check($password, $user->password)) {
            // Cek status aktif user
            if ($user->status_aktif === 'nonaktif') {
                return back()->withErrors(['username' => 'Akun Anda dinonaktifkan. Silakan hubungi admin.'])
                             ->onlyInput('username');
            }
            
            Auth::guard('web')->login($user);
            $request->session()->regenerate();
            
            
            Log::info('User login', ['nim' => $user->nim, 'nama' => $user->nama]);
            
            return redirect()->route('user.dashboard');
        }

        
        Log::warning('Login failed', ['username' => $username, 'ip' => $request->ip()]);
        
        return back()->withErrors([
            'username' => 'ID Admin/NIM atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('web')->logout();

        $request->session()->flush();
        $request->session()->regenerate();

        return redirect()->route('login');
    }
}