<?php

namespace App\Http\Controllers;

use App\Models\Artwork;

class ProductController extends Controller
{
    public function show($id)
    {
        $artwork = Artwork::with([
            'artist.user',
            'category',
            'images',
            'reviews'
        ])
        ->where('status', 'approved')
        ->findOrFail($id);

        $relatedArtworks = Artwork::where('status', 'approved')
            ->where('id', '!=', $artwork->id)
            ->where('category_id', $artwork->category_id)
            ->latest()
            ->take(4)
            ->get();

        return view('product.show', compact(
            'artwork',
            'relatedArtworks'
        ));
    }
}
