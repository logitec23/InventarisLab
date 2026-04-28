<?php

namespace App\Http\Middleware;

use App\Models\Peminjaman;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CanCancelPeminjaman
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $id = $request->route('id');
        $user = Auth::guard('web')->user();
        
        $peminjaman = Peminjaman::find($id);
        
        if (!$peminjaman) {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'Data peminjaman tidak ditemukan.');
        }
        
        if ($peminjaman->nim !== $user->nim) {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'Anda tidak memiliki akses ke data peminjaman ini.');
        }
        
        if ($peminjaman->status !== 'Menunggu') {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'Hanya peminjaman dengan status Menunggu yang dapat dibatalkan.');
        }
        
        return $next($request);
    }
}