<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        if (!$user->otp_code || $user->otp_code !== $request->otp_code) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP salah.',
            ]);
        }

        if (!$user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode baru.',
            ]);
        }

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

        Mail::to($user->email)->send(new OtpMail($otp, $user->name));

        return back()->with('status', 'Kode OTP baru telah dikirim ke email kamu.');
    }
}