<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\GmailMailerHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Generate and send a fresh 6-digit OTP verification code.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('home', absolute: false));
        }

        $otpCode = (string) random_int(100000, 999999);
        $user->verification_code = $otpCode;
        $user->code_expires_at = now()->addMinutes(15);
        $user->save();

        $mailSent = false;
        if (!in_array(config('mail.default'), ['log', 'array'], true)) {
            try {
                GmailMailerHelper::sendWithFallback(function () use ($user, $otpCode) {
                    Mail::raw("Your InkAura Studio verification code is: {$otpCode}. This code expires in 15 minutes.", function ($message) use ($user) {
                        $message->to($user->email)
                                ->subject('InkAura Studio - Email Verification OTP');
                    });
                });
                $mailSent = true;
            } catch (\Throwable $e) {
                Log::warning('OTP email delivery failed: ' . $e->getMessage());
            }
        }

        return back()->with('status', $mailSent ? 'verification-code-sent' : 'verification-local-code');
    }
}
