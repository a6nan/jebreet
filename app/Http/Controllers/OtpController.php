<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    public function show(Request $request)
    {
        if (!$request->session()->has('otp_email')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp', [
            'email' => $request->session()->get('otp_email'),
        ]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp_code' => ['required', 'digits:6'],
        ]);

        $email = $request->session()->get('otp_email');
        if (!$email) {
            return redirect()->route('login')->withErrors([
                'email' => 'Sesi verifikasi berakhir. Silakan login kembali.',
            ]);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('register');
        }

        if ($user->is_active === false) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda telah dinonaktifkan oleh admin.',
            ]);
        }

        $attemptKey = 'otp_verify_attempts:'.strtolower($email);

        if (!$user->otp_code || !hash_equals((string) $user->otp_code, (string) $request->otp_code)) {
            $attempts = (int) Cache::get($attemptKey, 0) + 1;
            if ($attempts >= 5) {
                $user->update(['otp_code' => null, 'otp_expires_at' => null]);
                Cache::forget($attemptKey);

                return back()->withErrors([
                    'otp_code' => 'Terlalu banyak percobaan OTP gagal. Silakan kirim ulang kode baru.',
                ]);
            }

            Cache::put($attemptKey, $attempts, now()->addMinutes(5));

            return back()->withErrors([
                'otp_code' => 'Kode OTP salah.',
            ]);
        }

        if (!$user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode baru.',
            ]);
        }

        Cache::forget($attemptKey);

        $user->update([
            'email_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        $request->session()->forget('otp_email');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function resend(Request $request)
    {
        $email = $request->session()->get('otp_email');
        if (!$email) {
            return redirect()->route('login');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('register');
        }

        $otp = (string) random_int(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);
        Cache::forget('otp_verify_attempts:'.strtolower($email));

        Mail::to($user->email)->send(new OtpMail($otp, $user->name));

        return back()->with('status', 'Kode OTP baru telah dikirim ke email kamu.');
    }
}