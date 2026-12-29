<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\GmailMailerHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $otpCode = (string) random_int(100000, 999999);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'verification_code' => $otpCode,
            'code_expires_at' => now()->addMinutes(15),
        ]);

        if (!in_array(config('mail.default'), ['log', 'array'], true)) {
            try {
                GmailMailerHelper::sendWithFallback(function () use ($user, $otpCode) {
                    Mail::raw("Your InkAura Studio verification code is: {$otpCode}. This code expires in 15 minutes.", function ($message) use ($user) {
                        $message->to($user->email)
                                ->subject('InkAura Studio - Email Verification OTP');
                    });
                });
            } catch (\Throwable $e) {
                Log::warning('Registration OTP email delivery failed: ' . $e->getMessage());
            }
        }

        session(['otp_email' => $user->email]);
        Auth::login($user);

        return redirect()->route('verification.notice')->with('status', 'verification-code-sent');
    }
}
