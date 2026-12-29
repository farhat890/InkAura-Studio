<?php
namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile settings.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (array_key_exists('username', $validated)) {
            $user->username = $validated['username'];
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar;

            $user->avatar = $request->file('avatar')
                ->store('avatars', 'public');

            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    /**
     * Update appearance preference.
     */
    public function updateAppearance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'theme' => ['required', 'in:dark,light'],
        ]);

        $request->user()->update([
            'theme' => $validated['theme'],
        ]);

        return Redirect::route('profile.edit')
            ->with('status', 'appearance-updated');
    }

    /**
     * Send a six-digit OTP to the registered email.
     */
    public function sendDeleteOtp(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->clearDeleteOtpSession($request);

        $otp = (string) random_int(100000, 999999);

        try {
            Mail::raw(
                "Your InkAura Studio account deletion OTP is: {$otp}\n\n"
                . "This code expires in 10 minutes. Do not share it with anyone.",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('InkAura Studio - Account Deletion OTP');
                }
            );
        } catch (\Throwable $e) {
            report($e);

            return Redirect::route('profile.edit')
                ->withErrors([
                    'deleteOtp' => 'Unable to send OTP email. Please check your mail settings and try again.',
                ], 'userDeletion');
        }

        $request->session()->put('delete_otp_hash', Hash::make($otp));

        $request->session()->put(
            'delete_otp_user_id',
            (string) $user->getAuthIdentifier()
        );

        $request->session()->put(
            'delete_otp_expires_at',
            now()->addMinutes(10)->timestamp
        );

        $request->session()->put('delete_otp_attempts', 0);

        return Redirect::route('profile.edit')
            ->with(
                'delete_otp_sent',
                'OTP has been sent to your registered email address.'
            );
    }

    /**
     * Verify account deletion OTP.
     */
    public function verifyDeleteOtp(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'otp' => ['required', 'digits:6'],
        ]);

        $user = $request->user();
        $session = $request->session();

        $hash = $session->get('delete_otp_hash');
        $otpUserId = $session->get('delete_otp_user_id');
        $expiresAt = $session->get('delete_otp_expires_at');
        $attempts = (int) $session->get('delete_otp_attempts', 0);

        if (
            !$hash ||
            $otpUserId === null ||
            (string) $otpUserId !== (string) $user->getAuthIdentifier() ||
            !$expiresAt ||
            now()->timestamp > (int) $expiresAt
        ) {
            $this->clearDeleteOtpSession($request);

            return Redirect::route('profile.edit')
                ->withErrors([
                    'deleteOtp' => 'OTP expired or not requested. Please request a new OTP.',
                ], 'userDeletion');
        }

        if ($attempts >= 5) {
            $this->clearDeleteOtpSession($request);

            return Redirect::route('profile.edit')
                ->withErrors([
                    'deleteOtp' => 'Too many attempts. Please request a new OTP.',
                ], 'userDeletion');
        }

        if (!Hash::check($request->input('otp'), $hash)) {
            $attempts++;

            if ($attempts >= 5) {
                $this->clearDeleteOtpSession($request);

                return Redirect::route('profile.edit')
                    ->withErrors([
                        'deleteOtp' => 'Too many incorrect attempts. Please request a new OTP.',
                    ], 'userDeletion');
            }

            $session->put('delete_otp_attempts', $attempts);

            return Redirect::route('profile.edit')
                ->withErrors([
                    'otp' => 'Incorrect OTP. Please try again.',
                ], 'userDeletion');
        }

        $session->forget([
            'delete_otp_hash',
            'delete_otp_user_id',
            'delete_otp_expires_at',
            'delete_otp_attempts',
        ]);

        $session->put(
            'delete_otp_verified_user_id',
            (string) $user->getAuthIdentifier()
        );

        $session->put(
            'delete_otp_verified_at',
            now()->timestamp
        );

        return Redirect::route('profile.edit')
            ->with(
                'delete_otp_verified',
                'Email verified. Enter your current password to confirm account deletion.'
            );
    }

    /**
     * Delete account only after OTP and password verification.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        $session = $request->session();

        $verifiedUserId = $session->get('delete_otp_verified_user_id');
        $verifiedAt = $session->get('delete_otp_verified_at');

        if (
            $verifiedUserId === null ||
            (string) $verifiedUserId !== (string) $user->getAuthIdentifier() ||
            $verifiedAt === null ||
            now()->timestamp > ((int) $verifiedAt + 600)
        ) {
            $session->forget([
                'delete_otp_verified_user_id',
                'delete_otp_verified_at',
            ]);

            return Redirect::route('profile.edit')
                ->withErrors([
                    'deleteOtp' => 'Please verify your email OTP before deleting your account.',
                ], 'userDeletion');
        }

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $this->clearDeleteOtpSession($request);

        Auth::logout();

        $user->delete();

        $session->invalidate();
        $session->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Clear all account deletion OTP session data.
     */
    private function clearDeleteOtpSession(Request $request): void
    {
        $request->session()->forget([
            'delete_otp_hash',
            'delete_otp_user_id',
            'delete_otp_expires_at',
            'delete_otp_attempts',
            'delete_otp_verified_user_id',
            'delete_otp_verified_at',
        ]);
    }
}
