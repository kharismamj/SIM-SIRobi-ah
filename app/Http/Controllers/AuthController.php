<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use App\Mail\VerifyEmail;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            // Administrator tidak perlu verifikasi email dan auto-approved
            if ($user->isAdmin()) {
                // Auto-verify dan auto-approve administrator jika belum
                if (!$user->email_verified_at) {
                    $user->email_verified_at = now();
                }
                if (!$user->is_approved) {
                    $user->is_approved = true;
                }
                $user->save();
            } else {
                // Cek apakah email sudah diverifikasi (hanya untuk non-administrator)
                if (!$user->email_verified_at) {
                    Auth::logout();
                    return redirect()->route('verify-email')->with('email', $user->email);
                }
                
                // Cek apakah sudah disetujui oleh administrator (hanya untuk non-administrator)
                if (!$user->is_approved) {
                    Auth::logout();
                    return redirect()->route('pending-approval');
                }
            }
            
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->except('password'));
    }

    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->email)->first();

            if (!$user) {
                // Create new user (belum verified dan belum approved)
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                    'password' => null, // No password for Google users
                    'email_verified_at' => null,
                    'is_approved' => false,
                ]);
                
                // Jika user adalah administrator, auto-verify dan auto-approve
                if ($user->isAdmin()) {
                    $user->email_verified_at = now();
                    $user->is_approved = true;
                    $user->save();
                } else {
                    // Generate verification token untuk non-administrator
                    $token = Str::random(64);
                    
                    // Delete old tokens
                    DB::table('email_verification_tokens')->where('email', $user->email)->delete();
                    
                    // Insert new token
                    DB::table('email_verification_tokens')->insert([
                        'email' => $user->email,
                        'token' => Hash::make($token),
                        'created_at' => now(),
                    ]);
                    
                    // Send verification email
                    try {
                        Mail::to($user->email)->send(new VerifyEmail($user, $token));
                    } catch (\Exception $e) {
                        \Log::error('Failed to send verification email: ' . $e->getMessage());
                    }
                    
                    // Redirect ke halaman verifikasi email
                    return redirect()->route('verify-email')
                        ->with('email', $user->email)
                        ->with('success', 'Akun Anda telah dibuat. Silakan verifikasi email Anda terlebih dahulu.');
                }
            } else {
                // Update existing user
                $user->update([
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                ]);
                
                // Jika user adalah administrator, auto-verify dan auto-approve
                if ($user->isAdmin()) {
                    if (!$user->email_verified_at) {
                        $user->email_verified_at = now();
                    }
                    if (!$user->is_approved) {
                        $user->is_approved = true;
                    }
                    $user->save();
                } else {
                    // Jika email belum diverifikasi (non-administrator), kirim ulang email verifikasi dan redirect
                    if (!$user->email_verified_at) {
                        $token = Str::random(64);
                        DB::table('email_verification_tokens')->where('email', $user->email)->delete();
                        DB::table('email_verification_tokens')->insert([
                            'email' => $user->email,
                            'token' => Hash::make($token),
                            'created_at' => now(),
                        ]);
                        
                        try {
                            Mail::to($user->email)->send(new VerifyEmail($user, $token));
                        } catch (\Exception $e) {
                            \Log::error('Failed to send verification email: ' . $e->getMessage());
                        }
                        
                        return redirect()->route('verify-email')
                            ->with('email', $user->email)
                            ->with('info', 'Email verifikasi telah dikirim ulang ke email Anda.');
                    }
                    
                    // Jika belum disetujui, redirect ke pending
                    if (!$user->is_approved) {
                        return redirect()->route('pending-approval');
                    }
                }
            }

            Auth::login($user, true);

            return redirect()->intended('/dashboard');
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Google OAuth Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'client_id' => config('services.google.client_id'),
                'redirect' => config('services.google.redirect')
            ]);
            
            $errorMessage = 'Gagal login dengan Google. ';
            
            // Berikan pesan error yang lebih spesifik
            if (str_contains($e->getMessage(), 'invalid_client')) {
                $errorMessage .= 'Client ID atau Client Secret tidak valid. Pastikan credentials di .env sudah benar dan sesuai dengan Google Cloud Console.';
            } elseif (str_contains($e->getMessage(), 'redirect_uri_mismatch')) {
                $errorMessage .= 'Redirect URI tidak cocok. Pastikan redirect URI di Google Cloud Console sama dengan di .env.';
            } else {
                $errorMessage .= $e->getMessage();
            }
            
            return redirect()->route('login')->withErrors([
                'email' => $errorMessage,
            ]);
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.'])->withInput();
        }

        // Generate reset token
        $token = Str::random(64);
        
        // Delete old tokens
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        
        // Insert new token
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        // Send email
        try {
            Mail::to($user->email)->send(new ResetPasswordMail($user, $token));
            
            return back()->with('success', 'Link reset password telah dikirim ke email Anda. Silakan cek inbox atau spam folder.');
        } catch (\Exception $e) {
            \Log::error('Failed to send reset password email: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Gagal mengirim email. Silakan coba lagi nanti.'])->withInput();
        }
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm(Request $request, $token)
    {
        $email = $request->query('email');
        return view('auth.reset-password', ['token' => $token, 'email' => $email]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        // Check if token exists and is valid (within 60 minutes)
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$passwordReset) {
            return back()->withErrors(['email' => 'Token reset password tidak valid atau sudah kedaluwarsa.'])->withInput();
        }

        // Check if token matches
        if (!Hash::check($request->token, $passwordReset->token)) {
            return back()->withErrors(['email' => 'Token reset password tidak valid.'])->withInput();
        }

        // Check if token is expired (60 minutes)
        if (now()->diffInMinutes($passwordReset->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Token reset password sudah kedaluwarsa. Silakan request ulang.'])->withInput();
        }

        // Update password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    /**
     * Show pending approval page
     */
    public function pendingApproval()
    {
        return view('auth.pending-approval');
    }

    /**
     * Verify email
     */
    public function verifyEmail(Request $request, $token)
    {
        $email = $request->query('email');
        
        if (!$email) {
            return redirect()->route('login')->withErrors(['email' => 'Email tidak ditemukan.']);
        }
        
        // Check if token exists and is valid
        $verification = DB::table('email_verification_tokens')
            ->where('email', $email)
            ->first();
        
        if (!$verification) {
            return redirect()->route('login')->withErrors(['email' => 'Token verifikasi tidak valid atau sudah kedaluwarsa.']);
        }
        
        // Check if token matches
        if (!Hash::check($token, $verification->token)) {
            return redirect()->route('login')->withErrors(['email' => 'Token verifikasi tidak valid.']);
        }
        
        // Check if token is expired (24 hours)
        if (now()->diffInHours($verification->created_at) > 24) {
            DB::table('email_verification_tokens')->where('email', $email)->delete();
            return redirect()->route('login')->withErrors(['email' => 'Token verifikasi sudah kedaluwarsa. Silakan daftar ulang.']);
        }
        
            // Update user email_verified_at
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->email_verified_at = now();
                $user->save();
                
                // Delete token
                DB::table('email_verification_tokens')->where('email', $email)->delete();
                
                // Jika sudah disetujui, redirect ke login
                if ($user->is_approved) {
                    return redirect()->route('login')
                        ->with('success', 'Email Anda telah diverifikasi! Silakan login untuk mengakses sistem.');
                }
                
                // Jika belum disetujui, redirect ke pending approval
                return redirect()->route('pending-approval')
                    ->with('success', 'Email Anda telah diverifikasi! Akun Anda sedang menunggu persetujuan administrator.');
            }
        
        return redirect()->route('login')->withErrors(['email' => 'User tidak ditemukan.']);
    }

    /**
     * Show verify email page
     */
    public function showVerifyEmail()
    {
        return view('auth.verify-email');
    }

    /**
     * Resend verification email
     */
    public function resendVerification(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        // Jika sudah terverifikasi, redirect ke login
        if ($user->email_verified_at) {
            return redirect()->route('login')
                ->with('success', 'Email Anda sudah terverifikasi. Silakan login.');
        }

        // Generate verification token
        $token = Str::random(64);
        
        // Delete old tokens
        DB::table('email_verification_tokens')->where('email', $user->email)->delete();
        
        // Insert new token
        DB::table('email_verification_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);
        
        // Send verification email
        try {
            Mail::to($user->email)->send(new VerifyEmail($user, $token));
            
            return back()->with('success', 'Email verifikasi telah dikirim ulang ke ' . $user->email . '. Silakan cek inbox atau folder spam Anda.')
                        ->with('email', $user->email);
        } catch (\Exception $e) {
            \Log::error('Failed to send verification email: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Gagal mengirim email verifikasi. Silakan coba lagi nanti atau hubungi administrator.']);
        }
    }
}










