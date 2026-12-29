<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Artwork::approved()->with('artist.user', 'category');

        // Filter by language (supports array checkboxes or single string)
        $languages = array_filter((array) $request->input('language', []));
        if (!empty($languages)) {
            $query->whereIn('language', $languages);
        }

        // Filter by category (supports ID or slug/name keywords)
        $categoriesInput = array_filter((array) $request->input('category', []));
        if (!empty($categoriesInput)) {
            $numericIds = array_filter($categoriesInput, 'is_numeric');
            $slugTerms = array_diff($categoriesInput, $numericIds);
            $query->where(function ($q) use ($numericIds, $slugTerms) {
                if (!empty($numericIds)) {
                    $q->orWhereIn('category_id', $numericIds);
                }
                if (!empty($slugTerms)) {
                    $q->orWhereHas('category', function ($cq) use ($slugTerms) {
                        foreach ($slugTerms as $term) {
                            $cq->orWhere('name', 'like', '%' . $term . '%');
                        }
                    });
                }
            });
        }

        // Filter by size
        $sizes = array_filter((array) $request->input('size', []));
        if (!empty($sizes)) {
            $query->where(function ($q) use ($sizes) {
                foreach ($sizes as $sz) {
                    $q->orWhere('size', 'like', '%' . $sz . '%');
                }
            });
        }

        // Filter by material
        $materials = array_filter((array) $request->input('material', []));
        if (!empty($materials)) {
            $query->where(function ($q) use ($materials) {
                foreach ($materials as $mat) {
                    $q->orWhere('material', 'like', '%' . $mat . '%');
                }
            });
        }

        // Filter by artist type (official studio / owner vs other artists)
        $artistFilter = $request->input('artist', 'all');
        if ($artistFilter === 'official') {
            $query->whereHas('artist.user', function ($uq) {
                $uq->whereIn('role', ['owner_artist', 'admin']);
            });
        } elseif ($artistFilter === 'others') {
            $query->whereHas('artist.user', function ($uq) {
                $uq->where('role', 'artist');
            });
        }

        // Filter by price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->latest();
        }

        $artworks = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();

        return view('shop.index', compact('artworks', 'categories'));
    }
}
