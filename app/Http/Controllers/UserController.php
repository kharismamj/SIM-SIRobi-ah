<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->isAdmin()) {
                abort(403, 'Akses ditolak. Hanya Administrator yang dapat mengakses halaman ini.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = User::with('guru');

        // Filter berdasarkan nama
        if ($request->filled('nama')) {
            $query->where('name', 'like', '%' . $request->nama . '%');
        }

        // Filter berdasarkan email
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        
        // Filter berdasarkan status approval
        if ($request->filled('status')) {
            if ($request->status == 'pending') {
                $query->where('is_approved', false)->whereNotNull('email_verified_at');
            } elseif ($request->status == 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->status == 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        $users = $query->latest()->get();
        $gurus = Guru::where('status', 'Aktif')->get();

        return view('user.index', compact('users', 'gurus'));
    }

    public function create()
    {
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('user.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:Administrator,Kepala Madrasah,Guru,Wali Kelas,Kesiswaan,Kurikulum,Sarpras,Bendahara,Tenaga Kependidikan',
            'guru_id' => 'nullable|exists:guru,id',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'guru_id' => $request->guru_id,
            'email_verified_at' => now(), // Admin membuat user langsung verified
            'is_approved' => true, // Admin membuat user langsung approved
        ];

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        User::create($data);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function show($id)
    {
        $user = User::with('guru')->findOrFail($id);
        return view('user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('user.edit', compact('user', 'gurus'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:Administrator,Kepala Madrasah,Guru,Wali Kelas,Kesiswaan,Kurikulum,Sarpras,Bendahara,Tenaga Kependidikan',
            'guru_id' => 'nullable|exists:guru,id',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'guru_id' => $request->guru_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Jangan izinkan menghapus user yang sedang login
        if ($user->id === Auth::id()) {
            return redirect()->route('user.index')
                ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Approve user
     */
    public function approve($id)
    {
        $user = User::findOrFail($id);
        
        // Jangan izinkan approve user yang sedang login
        if ($user->id === Auth::id()) {
            return redirect()->route('user.index')
                ->with('error', 'Tidak dapat menyetujui akun sendiri.');
        }
        
        $user->is_approved = true;
        $user->save();
        
        return redirect()->route('user.index')
            ->with('success', 'User berhasil disetujui.');
    }

    /**
     * Reject user
     */
    public function reject($id)
    {
        $user = User::findOrFail($id);
        
        // Jangan izinkan reject user yang sedang login
        if ($user->id === Auth::id()) {
            return redirect()->route('user.index')
                ->with('error', 'Tidak dapat menolak akun sendiri.');
        }
        
        $user->is_approved = false;
        $user->save();
        
        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditolak.');
    }
}
