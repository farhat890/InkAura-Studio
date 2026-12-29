<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt and ensure an active 6-digit OTP exists.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('home', absolute: false));
        }

        if (empty($user->verification_code) || ($user->code_expires_at && now()->greaterThan($user->code_expires_at))) {
            $user->verification_code = (string) random_int(100000, 999999);
            $user->code_expires_at = now()->addMinutes(15);
            $user->save();
        }

        return view('auth.verify-email');
    }
}
