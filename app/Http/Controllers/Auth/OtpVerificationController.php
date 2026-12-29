<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OtpVerificationController extends Controller
{
    public function show(): View
    {
        return view('auth.verify-email');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();

        if (!$user) {
            $email = session('otp_email');
            if ($email) {
                $user = User::where('email', $email)->first();
            }
        }

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Session expired. Please sign in again.']);
        }

        if ($user->code_expires_at && now()->greaterThan($user->code_expires_at)) {
            return back()->withErrors(['otp' => 'Verification code has expired. Please click Resend OTP Code.']);
        }

        if (trim((string) $user->verification_code) !== trim((string) $request->otp)) {
            return back()->withErrors(['otp' => 'Invalid verification code. Please check and try again.']);
        }

        $user->email_verified_at = now();
        $user->verification_code = null;
        $user->code_expires_at = null;
        $user->save();

        session()->forget('otp_email');
        if (!Auth::check()) {
            Auth::login($user);
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if ($user->role === 'owner_artist') {
            return redirect()->route('owner.dashboard');
        }
        if ($user->role === 'artist') {
            return redirect()->route('artist.dashboard');
        }

        return redirect()->intended(route('home', absolute: false));
    }
}
