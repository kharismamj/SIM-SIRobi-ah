<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $user->load('guru');
        return view('profil.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        $user->load('guru');
        return view('profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // Password validation only if new password is provided
        if ($request->filled('new_password')) {
            $rules['new_password'] = 'required|string|min:8|confirmed';
            if ($user->password) {
                $rules['current_password'] = 'required|string';
            }
        }

        $request->validate($rules);

        // Update basic info
        $user->name = $request->name;

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists (only if it's a local file, not Google avatar)
            if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
                Storage::disk('public')->delete($user->avatar);
            }
            // Store new avatar
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        // Update password if provided
        if ($request->filled('new_password')) {
            // If user has password, verify current password
            if ($user->password && $request->filled('current_password')) {
                if (!Hash::check($request->current_password, $user->password)) {
                    return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])->withInput();
                }
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('profil.show')
            ->with('success', 'Profil berhasil diupdate.');
    }
}
