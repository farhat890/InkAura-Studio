<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artwork;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ArtworkController extends Controller
{
    public function index(Request $request)
    {
        $query = Artwork::active();

        // Filters
        if ($request->has('category')) {
            $query->where('categories', $request->category);
        }

        if ($request->has('language')) {
            $query->where('language', $request->language);
        }

        if ($request->has('style')) {
            $query->where('calligraphy_style', $request->style);
        }

        if ($request->has('artist')) {
            $query->where('artist_id', $request->artist);
        }

        if ($request->has('featured')) {
            $query->featured();
        }

        if ($request->has('min_price')) {
            $query->where('pricing.base_price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('pricing.base_price', '<=', $request->max_price);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('pricing.base_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('pricing.base_price', 'desc');
                break;
            case 'popular':
                $query->orderBy('view_count', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        // Pagination
        $perPage = min($request->get('per_page', 12), 50);
        $artworks = $query->paginate($perPage);

        return response()->json($artworks);
    }

    public function featured()
    {
        $artworks = Artwork::active()->featured()
            ->orderBy('created_at', 'desc')
            ->limit(12)
            ->get();

        return response()->json($artworks);
    }

    public function show($slug)
    {
        $artwork = Artwork::where('seo_slug', $slug)
            ->orWhere('uuid', $slug)
            ->first();

        if (!$artwork) {
            return response()->json(['message' => 'Artwork not found'], 404);
        }

        $artwork->incrementViewCount();

        return response()->json($artwork);
    }

    public function store(Request $request)
    {
        $artist = $request->user();

        if (!$artist->canSell()) {
            return response()->json(['message' => 'Not authorized to sell'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:200',
            'description' => 'required|string|max:2000',
            'language' => 'required|in:arabic,urdu,english,mixed',
            'calligraphy_style' => 'required|in:nastaliq,diwani,thuluth,kufi,ruqaa,modern,custom',
            'pricing' => 'required|array',
            'pricing.base_price' => 'required|numeric|min:0',
            'pricing.type' => 'required|in:fixed,auction,custom_order',
            'images' => 'required|array|min:1',
            'tags' => 'nullable|array',
            'categories' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $artwork = Artwork::create([
            'uuid' => Str::uuid(),
            'artist_id' => $artist->_id,
            'artist_uuid' => $artist->uuid,
            'title' => $request->title,
            'description' => $request->description,
            'language' => $request->language,
            'calligraphy_style' => $request->calligraphy_style,
            'pricing' => $request->pricing,
            'images' => $request->images,
            'tags' => $request->tags ?? [],
            'categories' => $request->categories ?? [],
            'seo_slug' => Str::slug($request->title . '-' . Str::random(6)),
            'status' => 'draft',
        ]);

        return response()->json($artwork, 201);
    }

    public function update(Request $request, $id)
    {
        $artwork = Artwork::where('uuid', $id)->first();

        if (!$artwork) {
            return response()->json(['message' => 'Artwork not found'], 404);
        }

        if ($artwork->artist_id !== $request->user()->_id) {
            return response()->json(['message' => 'Not authorized'], 403);
        }

        $artwork->update($request->only([
            'title', 'description', 'language', 'calligraphy_style',
            'pricing', 'images', 'tags', 'categories', 'physical_specs',
            'inventory', 'ar_preview', 'meta_title', 'meta_description'
        ]));

        return response()->json($artwork);
    }

    public function destroy(Request $request, $id)
    {
        $artwork = Artwork::where('uuid', $id)->first();

        if (!$artwork) {
            return response()->json(['message' => 'Artwork not found'], 404);
        }

        if ($artwork->artist_id !== $request->user()->_id) {
            return response()->json(['message' => 'Not authorized'], 403);
        }

        $artwork->delete();

        return response()->json(['message' => 'Artwork deleted']);
    }

    public function artistIndex(Request $request)
    {
        $artist = $request->user();

        $artworks = Artwork::where('artist_id', $artist->_id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($artworks);
    }

    public function uploadImages(Request $request, $id)
    {
        $artwork = Artwork::where('uuid', $id)->first();

        if (!$artwork) {
            return response()->json(['message' => 'Artwork not found'], 404);
        }

        if ($artwork->artist_id !== $request->user()->_id) {
            return response()->json(['message' => 'Not authorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $uploadedImages = [];
        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('artworks/' . $artwork->uuid, 'public');
            $uploadedImages[] = [
                'url' => asset('storage/' . $path),
                'alt' => $request->input("alt.{$index}", ''),
                'is_primary' => $index === 0,
                'order' => $index,
                'type' => 'main',
            ];
        }

        $existingImages = $artwork->images ?? [];
        $artwork->update(['images' => array_merge($existingImages, $uploadedImages)]);

        return response()->json($artwork);
    }

    public function updateStatus(Request $request, $id)
    {
        $artwork = Artwork::where('uuid', $id)->first();

        if (!$artwork) {
            return response()->json(['message' => 'Artwork not found'], 404);
        }

        if ($artwork->artist_id !== $request->user()->_id) {
            return response()->json(['message' => 'Not authorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:draft,pending_review,active,archived',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $artwork->update([
            'status' => $request->status,
            'published_at' => $request->status === 'active' ? now() : $artwork->published_at,
        ]);

        return response()->json($artwork);
    }
}