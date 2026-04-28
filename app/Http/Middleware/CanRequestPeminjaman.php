<?php

namespace App\Http\Middleware;

use App\Models\Peminjaman;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CanRequestPeminjaman
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('web')->user();
        
        
        $activeLoans = Peminjaman::where('nim', $user->nim)
            ->whereIn('status', ['Menunggu', 'Diverifikasi'])
            ->count();
        
        if ($activeLoans >= 3) {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'batas maksimal peminjaman aktif (3 item). Silakan kembalikan barang terlebih dahulu.');
        }
        
        $hasUnpaidFine = Peminjaman::where('nim', $user->nim)
            ->where('status', 'Telah Dikembalikan')
            ->where('denda', '>', 0)
            ->exists();
        
        if ($hasUnpaidFine) {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'Anda masih memiliki denda yang belum dibayar. Harap lunasi denda terlebih dahulu.');
        }
        
        return $next($request);
    }
}