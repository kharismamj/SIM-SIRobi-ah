<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Check if current user can edit/create data
     * User can edit/create if they are admin or have guru_id
     */
    protected function checkCanEdit()
    {
        if (!Auth::check()) {
            abort(403, 'Anda harus login terlebih dahulu.');
        }

        $user = Auth::user();
        
        // Admin selalu bisa edit
        if ($user->isAdmin()) {
            return true;
        }

        // Jika user tidak memiliki guru_id, tolak akses
        if (!$user->guru_id) {
            abort(403, 'Anda hanya dapat melihat data. Untuk menambah atau mengedit data, akun Anda harus terhubung dengan data guru. Silakan hubungi administrator untuk menghubungkan akun Anda dengan data guru di menu Manajemen User.');
        }

        return true;
    }

    /**
     * Check if current user can access Wali Kelas menu
     * Only Administrator and Wali Kelas can access
     */
    protected function checkWaliKelasAccess()
    {
        if (!Auth::check()) {
            abort(403, 'Anda harus login terlebih dahulu.');
        }

        $user = Auth::user();
        
        // Only Administrator and Wali Kelas can access
        if ($user->isAdmin() || $user->role === 'Wali Kelas') {
            return true;
        }

        abort(403, 'Akses ditolak. Menu ini hanya dapat diakses oleh Administrator dan Wali Kelas.');
    }

    /**
     * Check if current user can manage Kurikulum
     * Only Administrator and Kurikulum can manage, Guru can only view
     */
    protected function checkKurikulumManage()
    {
        if (!Auth::check()) {
            abort(403, 'Anda harus login terlebih dahulu.');
        }

        $user = Auth::user();
        
        // Only Administrator and Kurikulum can manage
        if ($user->isAdmin() || $user->role === 'Kurikulum') {
            return true;
        }

        abort(403, 'Akses ditolak. Hanya Administrator dan Kurikulum yang dapat mengelola menu ini.');
    }

    /**
     * Check if current user can manage Sarpras
     * Only Administrator and Sarpras can manage, Guru can only view
     */
    protected function checkSarprasManage()
    {
        if (!Auth::check()) {
            abort(403, 'Anda harus login terlebih dahulu.');
        }

        $user = Auth::user();
        
        // Only Administrator and Sarpras can manage
        if ($user->isAdmin() || $user->role === 'Sarpras') {
            return true;
        }

        abort(403, 'Akses ditolak. Hanya Administrator dan Sarpras yang dapat mengelola menu ini.');
    }
}
