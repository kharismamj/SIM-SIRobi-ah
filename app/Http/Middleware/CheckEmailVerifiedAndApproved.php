<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckEmailVerifiedAndApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Administrator tidak perlu verifikasi email
            if (!$user->isAdmin()) {
                // Cek apakah email sudah diverifikasi (hanya untuk non-administrator)
                if (!$user->email_verified_at) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return redirect()->route('verify-email')->with('email', $user->email);
                }
            }
            
            // Cek apakah sudah disetujui oleh administrator (kecuali administrator sendiri)
            if (!$user->isAdmin() && !$user->is_approved) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('pending-approval');
            }
        }
        
        return $next($request);
    }
}
