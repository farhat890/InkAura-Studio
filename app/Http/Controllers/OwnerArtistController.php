<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use App\Models\Artwork;
use App\Models\Category;
use App\Support\SchemaRepair;
use App\Models\InkAuraCustomOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OwnerArtistController extends Controller
{
    private function checkOwner(): ArtistProfile
    {
        $user = auth()->user();
        abort_unless(
            $user && (
                in_array($user->role, ['owner_artist', 'admin'], true)
                || strtolower((string) $user->email) === 'farhatshabir86@gmail.com'
            ),
            403,
            'Owner Artist access only.'
        );

        return ArtistProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => 'Official handmade calligraphy studio of InkAura Founder.',
                'approval_status' => 'approved',
                'commission_rate' => 0,
            ]
        );
    }

    public function dashboard()
    {
        $studio = $this->checkOwner();

        $artworksCount = Artwork::where('artist_id', $studio->id)->count();
        $approvedCount = Artwork::where('artist_id', $studio->id)->where('status', 'approved')->count();
        $customOrders = InkAuraCustomOrder::with('user')->latest()->take(15)->get();

        return view('owner.dashboard', compact('studio', 'artworksCount', 'approvedCount', 'customOrders'));
    }

    public function artworks()
    {
        $studio = $this->checkOwner();
        $artworks = Artwork::where('artist_id', $studio->id)
            ->with('category')
            ->latest()
            ->paginate(15);

        return view('admin.studio.index', compact('artworks'));
    }

    public function createArtwork()
    {
        $this->checkOwner();
        SchemaRepair::ensureDefaultCategories();
        $categories = Category::orderBy('name')->get();
        return view('admin.studio.create', compact('categories'));
    }

    public function storeArtwork(Request $request)
    {
        $studio = $this->checkOwner();

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'language' => 'required|in:arabic,urdu,english,mixed',
            'script' => 'nullable|string|max:100',
            'style' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|max:5120',
            'material' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'ink_color' => 'nullable|string|max:50',
            'background_color' => 'nullable|string|max:50',
        ]);

        $imagePath = $request->file('image')->store('artworks/studio', 'public');

        try {
            Artwork::create([
                'artist_id' => $studio->id,
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'language' => $validated['language'],
                'script' => $validated['script'] ?? null,
                'style' => $validated['style'] ?? null,
                'price' => $validated['price'],
                'image_url' => $imagePath,
                'material' => $validated['material'] ?? null,
                'size' => $validated['size'] ?? null,
                'ink_color' => $validated['ink_color'] ?? null,
                'background_color' => $validated['background_color'] ?? null,
                'status' => 'approved',
                'is_featured' => false,
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($imagePath);
            throw $e;
        }

        return redirect()->route('owner.studio.index')->with('success', 'Your handmade calligraphy piece has been published!');
    }

    public function editArtwork($id)
    {
        $studio = $this->checkOwner();
        $artwork = Artwork::where('artist_id', $studio->id)->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.studio.edit', compact('artwork', 'categories'));
    }

    public function updateArtwork(Request $request, $id)
    {
        $studio = $this->checkOwner();
        $artwork = Artwork::where('artist_id', $studio->id)->findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'language' => 'required|in:arabic,urdu,english,mixed',
            'script' => 'nullable|string|max:100',
            'style' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:5120',
            'material' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'ink_color' => 'nullable|string|max:50',
            'background_color' => 'nullable|string|max:50',
        ]);

        $data = collect($validated)->except('image')->all();
        $data['status'] = 'approved';

        if ($request->hasFile('image')) {
            $oldImage = $artwork->image_url;
            $data['image_url'] = $request->file('image')->store('artworks/studio', 'public');
            if ($oldImage) Storage::disk('public')->delete($oldImage);
        }

        $artwork->update($data);
        return redirect()->route('owner.studio.index')->with('success', 'Calligraphy piece updated!');
    }

    public function deleteArtwork($id)
    {
        $studio = $this->checkOwner();
        $artwork = Artwork::where('artist_id', $studio->id)->findOrFail($id);

        if ($artwork->orderItems()->exists()) {
            return back()->with('error', 'This artwork has existing orders and cannot be deleted.');
        }

        $imagePath = $artwork->image_url;
        $artwork->delete();
        if ($imagePath) Storage::disk('public')->delete($imagePath);

        return redirect()->route('owner.studio.index')->with('success', 'Calligraphy piece deleted.');
    }

    public function updateCustomOrderStatus(Request $request, $id)
    {
        $this->checkOwner();
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $order = InkAuraCustomOrder::findOrFail($id);
        $order->update(['status' => $validated['status']]);

        return back()->with('success', "Custom order #{$order->id} updated to {$validated['status']}.");
    }
}
