<?php

namespace App\Http\Controllers;

use App\Models\Artwork;

class ArtworkController extends Controller
{
    public function index()
    {
        $artworks = Artwork::approved()->latest()->paginate(12);
        return view('shop.index', compact('artworks'));
    }
}
