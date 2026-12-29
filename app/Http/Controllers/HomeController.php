<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredArtworks = Artwork::approved()->featured()->latest()->take(6)->get();
        $recentArtworks = Artwork::approved()->latest()->take(8)->get();
        $categories = Category::where('is_active', true)->take(6)->get();
        
        return view('home', compact('featuredArtworks', 'recentArtworks', 'categories'));
    }
}