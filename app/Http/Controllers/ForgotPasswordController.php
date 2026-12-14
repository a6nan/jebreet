<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar di sistem.',
            ])->onlyInput('email');
        }

        $otp = (string) random_int(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);
        Cache::forget('otp_reset_attempts:'.strtolower($user->email));

        Mail::to($user->email)->send(new OtpMail($otp, $user->name));
        $request->session()->put('reset_email', $user->email);

        return redirect()->route('password.reset.form')
            ->with('status', 'Kode OTP reset password telah dikirim ke '.$user->email);
    }

    public function showResetForm(Request $request)
    {
        if (! $request->session()->has('reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password', [
            'email' => $request->session()->get('reset_email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp_code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $email = $request->session()->get('reset_email');
        if (! $email) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Sesi reset password berakhir. Silakan ulangi.',
            ]);
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('password.request');
        }

        $attemptKey = 'otp_reset_attempts:'.strtolower($email);

        if (! $user->otp_code || ! hash_equals((string) $user->otp_code, (string) $request->otp_code)) {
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

        if (! $user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang.',
            ]);
        }

        Cache::forget($attemptKey);

        $user->update([
            'password' => Hash::make($request->password),
            'email_verified_at' => $user->email_verified_at ?? now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        $request->session()->forget('reset_email');

        return redirect()->route('login')
            ->with('status', 'Password berhasil diubah. Silakan login dengan password baru.');
    }

    public function resendOtp(Request $request)
    {
        $email = $request->session()->get('reset_email');
        if (! $email) {
            return redirect()->route('password.request');
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('password.request');
        }

        $otp = (string) random_int(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);
        Cache::forget('otp_reset_attempts:'.strtolower($email));

        Mail::to($user->email)->send(new OtpMail($otp, $user->name));

        return back()->with('status', 'Kode OTP baru telah dikirim ulang ke email kamu.');
    }
}
