<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckGuruAccess
{
    /**
     * Handle an incoming request.
     * Restrict create/edit/update/destroy actions for users without guru_id
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Admin selalu bisa akses semua
            if ($user->isAdmin()) {
                return $next($request);
            }
            
            // Cek apakah route adalah create/edit/update/destroy
            $routeName = $request->route()->getName();
            $restrictedActions = ['create', 'store', 'edit', 'update', 'destroy'];
            
            foreach ($restrictedActions as $action) {
                if (str_contains($routeName, $action)) {
                    // Jika user tidak memiliki guru_id, tolak akses
                    if (!$user->guru_id) {
                        abort(403, 'Anda hanya dapat melihat data. Untuk menambah atau mengedit data, akun Anda harus terhubung dengan data guru. Silakan hubungi administrator untuk menghubungkan akun Anda dengan data guru di menu Manajemen User.');
                    }
                    break;
                }
            }
        }
        
        return $next($request);
    }
}
