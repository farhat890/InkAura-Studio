<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ArtistProfile;
use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ArtistController extends Controller
{
    // Show all approved artists
    public function index()
    {
        $artists = ArtistProfile::where(
            'approval_status', 'approved'
        )
        ->with('user')
        ->withCount([
            'artworks as approved_artworks_count' => function ($query) {
                $query->where('status', 'approved');
            }
        ])
        ->orderByDesc('rating')
        ->paginate(12);

        return view('artists.index', compact('artists'));
    }

    // Show individual artist store
    public function show($id)
    {
        $artist = ArtistProfile::with('user')
            ->where('approval_status', 'approved')
            ->findOrFail($id);

        $artworks = Artwork::where('artist_id', $artist->id)
            ->where('status', 'approved')
            ->latest()
            ->paginate(12);

        return view('artists.show', compact('artist', 'artworks'));
    }

    // Show artist registration form
    public function register()
    {
        return view('artist.register');
    }

    // Save new artist registration
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'bio' => 'required|string|max:1000',
            'portfolio_url' => 'nullable|url',
            'categories' => 'required|array|min:1',
        ]);

        $user = DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'artist',
            ]);

            ArtistProfile::create([
                'user_id' => $user->id,
                'bio' => $validated['bio'],
                'portfolio_url' => $validated['portfolio_url'] ?? null,
                'approval_status' => 'pending',
                'commission_rate' => 15.00,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('artist.dashboard')
            ->with(
                'success',
                'Your artist application has been submitted. Please wait for admin approval.'
            );
    }
}
