<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ArtistProfile;
use App\Support\SchemaRepair;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();
        if ($user) {
            $email = strtolower((string) $user->email);

            if ($email === 'romfarcalliart@gmail.com') {
                SchemaRepair::ensureUserRoleColumn();
                if ($user->role !== 'admin' || !$user->email_verified_at) {
                    $user->role = 'admin';
                    $user->email_verified_at = $user->email_verified_at ?? now();
                    $user->save();
                }
                return redirect()->route('admin.dashboard');
            }

            if ($email === 'farhatshabir86@gmail.com') {
                SchemaRepair::ensureUserRoleColumn();
                if (!in_array($user->role, ['admin', 'owner_artist'], true) || !$user->email_verified_at) {
                    $user->role = 'admin';
                    $user->email_verified_at = $user->email_verified_at ?? now();
                    $user->save();
                }
                ArtistProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'bio' => 'Official handmade calligraphy studio of InkAura Founder.',
                        'approval_status' => 'approved',
                        'commission_rate' => 0,
                    ]
                );
                return redirect()->route('owner.dashboard');
            }

            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard', absolute: false));
            }
            if ($user->role === 'owner_artist') {
                return redirect()->intended(route('owner.dashboard', absolute: false));
            }
            if ($user->role === 'artist') {
                return redirect()->intended(route('artist.dashboard', absolute: false));
            }
        }

        return redirect()->intended(route('home', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function switchAccount(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Signed out cleanly. You can now sign in with another account.');
    }
}
