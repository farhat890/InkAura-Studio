<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use App\Models\Artwork;
use App\Models\Category;
use App\Support\SchemaRepair;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtistDashboardController extends Controller
{
    private function checkArtist(): ArtistProfile
    {
        $user = auth()->user();
        abort_unless(
            $user && in_array($user->role, ['artist', 'owner_artist', 'admin'], true),
            403,
            'Artist account required.'
        );

        $isOwnerOrAdmin = in_array($user->role, ['owner_artist', 'admin'], true);

        return ArtistProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => $isOwnerOrAdmin ? 'Official handmade calligraphy studio of InkAura Founder.' : 'Independent calligraphy artist at InkAura Studio.',
                'approval_status' => $isOwnerOrAdmin ? 'approved' : 'pending',
                'commission_rate' => $isOwnerOrAdmin ? 0.00 : 15.00,
            ]
        );
    }

    public function index()
    {
        $artist = $this->checkArtist();
        $artworks = Artwork::where('artist_id', $artist->id)
            ->with('category')
            ->latest()
            ->paginate(12);

        return view('artist.dashboard', compact('artist', 'artworks'));
    }

    public function createArtwork()
    {
        $artist = $this->checkArtist();
        if (!$artist->isApproved()) {
            return redirect()->route('artist.dashboard')
                ->with('error', 'Your artist profile is pending admin approval before uploading artworks.');
        }

        SchemaRepair::ensureDefaultCategories();
        $categories = Category::orderBy('name')->get();
        return view('artist.artworks.create', compact('categories'));
    }

    public function storeArtwork(Request $request)
    {
        $artist = $this->checkArtist();
        if (!$artist->isApproved()) {
            return redirect()->route('artist.dashboard')
                ->with('error', 'Wait for admin approval before submitting artworks.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:2000',
            'language' => 'required|in:arabic,urdu,english,mixed',
            'script' => 'nullable|string|max:100',
            'style' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|string|max:100',
            'material' => 'nullable|string|max:100',
            'ink_color' => 'nullable|string|max:50',
            'background_color' => 'nullable|string|max:50',
            'image' => 'required|image|max:5120',
        ]);

        $imagePath = $request->file('image')->store('artworks/artists', 'public');

        Artwork::create([
            'artist_id' => $artist->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'language' => $validated['language'],
            'script' => $validated['script'] ?? null,
            'style' => $validated['style'] ?? null,
            'price' => $validated['price'],
            'size' => $validated['size'] ?? null,
            'material' => $validated['material'] ?? null,
            'ink_color' => $validated['ink_color'] ?? null,
            'background_color' => $validated['background_color'] ?? null,
            'image_url' => $imagePath,
            'status' => in_array(auth()->user()->role, ['owner_artist', 'admin'], true) ? 'approved' : 'pending',
        ]);

        return redirect()->route('artist.dashboard')
            ->with('success', in_array(auth()->user()->role, ['owner_artist', 'admin'], true) ? 'Artwork published live!' : 'Artwork submitted for admin approval!');
    }

    public function editArtwork($id)
    {
        $artist = $this->checkArtist();
        $artwork = Artwork::where('artist_id', $artist->id)->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.studio.edit', compact('artwork', 'categories'));
    }

    public function updateArtwork(Request $request, $id)
    {
        $artist = $this->checkArtist();
        $artwork = Artwork::where('artist_id', $artist->id)->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:2000',
            'language' => 'required|in:arabic,urdu,english,mixed',
            'script' => 'nullable|string|max:100',
            'style' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|string|max:100',
            'material' => 'nullable|string|max:100',
            'ink_color' => 'nullable|string|max:50',
            'background_color' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:5120',
        ]);

        $data = collect($validated)->except('image')->all();
        if ($request->hasFile('image')) {
            $old = $artwork->image_url;
            $data['image_url'] = $request->file('image')->store('artworks/artists', 'public');
            if ($old) Storage::disk('public')->delete($old);
        }

        $artwork->update($data);
        return redirect()->route('artist.dashboard')->with('success', 'Artwork updated!');
    }

    public function deleteArtwork($id)
    {
        $artist = $this->checkArtist();
        $artwork = Artwork::where('artist_id', $artist->id)->findOrFail($id);
        if ($artwork->image_url) Storage::disk('public')->delete($artwork->image_url);
        $artwork->delete();

        return redirect()->route('artist.dashboard')->with('success', 'Artwork deleted.');
    }
}
